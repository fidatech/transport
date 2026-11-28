<?php

namespace App\Services\Transport;

use App\Exceptions\UserError;
use App\Models\Account;
use App\Models\Currency;
use App\Models\OpeningBalance;
use App\Models\Voucher;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Services\Rates;
use App\Services\Sequence;
use App\Support\Num;
use Illuminate\Support\Facades\DB;

/**
 * Money in and out with customers, agents and employees.
 *
 *   receipt  money comes in:  cash/bank/sarafi debit,  the party's account credit
 *   payment  money goes out:  the party's account debit, cash/bank/sarafi credit
 *
 * The money may be in one currency and written on the party's account in another (a customer
 * pays AFN against a USD account): both sides are worth the same in USD.
 */
class Money
{
    public static function voucher(string $kind, string $partyType, int $partyId, Account $money, mixed $amount, mixed $rate, Currency $partyCurrency, mixed $partyRate, string $date, ?int $containerId = null, ?string $person = null, ?string $description = null): Voucher
    {
        $amount = Num::money($amount);
        if (! Num::isPositive($amount)) {
            throw new UserError(__('The amount must be more than zero.'));
        }
        $party = Voucher::partyOf($partyType, $partyId);
        if (! $party) {
            throw new UserError(__('Choose who the money is from or for.'));
        }
        $branch = current_branch();
        if ((int) $money->branch_id !== (int) $branch->id) {
            throw new UserError(__('Choose a cash, bank or sarafi account of this branch.'));
        }

        return DB::transaction(function () use ($kind, $partyType, $party, $money, $amount, $rate, $partyCurrency, $partyRate, $date, $containerId, $person, $description, $branch) {
            $currency = $money->currency;
            $rate = Rates::pick($branch, $currency, $rate);
            $base = Rates::usd($amount, $rate);
            if ((int) $partyCurrency->id === (int) $currency->id) {
                $partyRate = $rate;
                $partyAmount = $amount;
            } else {
                $partyRate = Rates::pick($branch, $partyCurrency, $partyRate);
                $partyAmount = Num::money(Num::mul($base, $partyRate));
            }

            $voucher = Voucher::create([
                'branch_id' => $branch->id, 'number' => Sequence::next($kind === 'receipt' ? 'RV' : 'PV'), 'kind' => $kind, 'date' => $date,
                'party_type' => $partyType, 'party_id' => $party->id, 'money_account_id' => $money->id, 'currency_id' => $currency->id,
                'amount' => $amount, 'exchange_rate' => $rate, 'party_currency_id' => $partyCurrency->id, 'party_rate' => $partyRate, 'party_amount' => $partyAmount,
                'base_amount' => $base, 'container_id' => $containerId, 'person' => $person, 'description' => $description, 'created_by' => auth()->id(),
            ]);

            $partyAccount = Accounts::party($branch, $partyType, $party, $partyCurrency);
            $text = trim(__(Voucher::KINDS[$kind]).' '.$voucher->number.' · '.$party->name.($description ? ': '.$description : ''));
            $lines = $kind === 'receipt'
                ? [['account' => $money, 'debit' => $amount, 'base' => $base], ['account' => $partyAccount, 'credit' => $partyAmount, 'base' => $base]]
                : [['account' => $partyAccount, 'debit' => $partyAmount, 'base' => $base], ['account' => $money, 'credit' => $amount, 'base' => $base]];
            Ledger::post($branch, $kind, $date, $text, $lines, $voucher);
            audit('created', $voucher, $voucher->number.' '.$amount.' '.$currency->code);

            return $voucher;
        });
    }

    public static function cancelVoucher(Voucher $voucher, ?string $reason = null): void
    {
        if ($voucher->isCancelled()) {
            return;
        }
        DB::transaction(function () use ($voucher, $reason) {
            $voucher->update(['cancelled_at' => now()]);
            Ledger::voidSource($voucher, $reason);
        });
    }

    /** What a party owed or was owed before the system: against "Opening balances" (capital). */
    public static function opening(string $partyType, int $partyId, string $side, Currency $currency, mixed $amount, mixed $rate, string $date, ?string $description = null): OpeningBalance
    {
        $amount = Num::money($amount);
        if (! Num::isPositive($amount)) {
            throw new UserError(__('The amount must be more than zero.'));
        }
        $party = Voucher::partyOf($partyType, $partyId);
        if (! $party) {
            throw new UserError(__('Choose who the balance belongs to.'));
        }
        $branch = current_branch();

        return DB::transaction(function () use ($partyType, $party, $side, $currency, $amount, $rate, $date, $description, $branch) {
            $rate = Rates::pick($branch, $currency, $rate);
            $base = Rates::usd($amount, $rate);
            $opening = OpeningBalance::create([
                'branch_id' => $branch->id, 'number' => Sequence::next('OB'), 'date' => $date, 'party_type' => $partyType, 'party_id' => $party->id,
                'side' => $side, 'currency_id' => $currency->id, 'amount' => $amount, 'exchange_rate' => $rate, 'base_amount' => $base,
                'description' => $description, 'created_by' => auth()->id(),
            ]);
            $account = Accounts::party($branch, $partyType, $party, $currency);
            $equity = Accounts::open($branch, 'opening_balance', 'opening_balance', 'Opening balances');
            $lines = $side === 'owes_us'
                ? [['account' => $account, 'debit' => $amount, 'base' => $base], ['account' => $equity, 'credit' => $base]]
                : [['account' => $equity, 'debit' => $base], ['account' => $account, 'credit' => $amount, 'base' => $base]];
            Ledger::post($branch, 'opening', $date, trim(__('Opening balance').' · '.$party->name.($description ? ': '.$description : '')), $lines, $opening);

            return $opening;
        });
    }

    public static function cancelOpening(OpeningBalance $opening, ?string $reason = null): void
    {
        if ($opening->isCancelled()) {
            return;
        }
        DB::transaction(function () use ($opening, $reason) {
            $opening->update(['cancelled_at' => now()]);
            Ledger::voidSource($opening, $reason);
        });
    }

    /**
     * The balance of a party in each currency, and all of it in USD at each line's own rate.
     * Positive: he owes the company. Negative: the company owes him.
     *
     * @return array{rows: list<array{currency: string, balance: string, base: string}>, base: string}
     */
    public static function balance(string $partyType, int $partyId, ?int $branchId = null): array
    {
        $rows = [];
        $base = '0';
        foreach (Accounts::ofParty($partyType, $partyId) as $account) {
            if ($branchId && (int) $account->branch_id !== $branchId) {
                continue;
            }
            $own = Ledger::balance($account);
            $value = Ledger::baseBalance($account);
            if (Num::isZero($own) && Num::isZero($value)) {
                continue;
            }
            $code = $account->currency->code;
            $rows[$code] ??= ['currency' => $code, 'balance' => '0', 'base' => '0'];
            $rows[$code]['balance'] = Num::money(Num::add($rows[$code]['balance'], $own));
            $rows[$code]['base'] = Num::money(Num::add($rows[$code]['base'], $value));
            $base = Num::add($base, $value);
        }

        return ['rows' => array_values($rows), 'base' => Num::money($base)];
    }
}
