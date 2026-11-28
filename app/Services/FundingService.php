<?php

namespace App\Services;

use App\Exceptions\UserError;
use App\Models\Branch;
use App\Models\BranchFunding;
use App\Models\Currency;
use App\Support\Num;
use Illuminate\Support\Facades\DB;

/**
 * The money a dependent branch works with.
 *   loan  lent by the main branch: both books show it, and it comes back by cash or remittance
 *   own   the representative's own money: only the books of the branch show it
 */
class FundingService
{
    public static function record(Branch $branch, string $kind, string $direction, Currency $currency, mixed $amount, string $date, ?string $notes = null): BranchFunding
    {
        $amount = Num::money($amount);
        if (! Num::isPositive($amount)) {
            throw new UserError(__('The amount must be more than zero.'));
        }
        if ($branch->type !== Branch::DEPENDENT) {
            throw new UserError(__('Only a dependent branch is funded this way.'));
        }

        return DB::transaction(function () use ($branch, $kind, $direction, $currency, $amount, $date, $notes) {
            $up = $direction === 'increase';
            $funding = BranchFunding::create([
                'branch_id' => $branch->id, 'kind' => $kind, 'direction' => $direction, 'date' => $date,
                'currency_id' => $currency->id, 'amount' => $amount, 'notes' => $notes, 'created_by' => auth()->id(),
            ]);
            $words = __(BranchFunding::KINDS[$kind]).', '.__(BranchFunding::DIRECTIONS[$direction]).': '.$branch->name;
            $branchCash = Accounts::cash($branch, $currency);

            // the other branch may not be at work yet: its day opens at the last rates

            if ($kind === 'loan') {
                $main = Branch::main();
                $dueFrom = Accounts::dueFromBranch($main, $branch, $currency);
                $dueTo = Accounts::dueToMain($branch, $currency);
                $mainCash = Accounts::cash($main, $currency);

                if (! $up && Num::cmp($amount, Ledger::balance($dueFrom)) === 1) {
                    throw new UserError(__(':branch does not owe that much.', ['branch' => $branch->name]));
                }

                Ledger::post($main, 'funding', $date, $words, $up
                    ? [['account' => $dueFrom, 'debit' => $amount], ['account' => $mainCash, 'credit' => $amount]]
                    : [['account' => $mainCash, 'debit' => $amount], ['account' => $dueFrom, 'credit' => $amount]], $funding);
                Ledger::post($branch, 'funding', $date, $words, $up
                    ? [['account' => $branchCash, 'debit' => $amount], ['account' => $dueTo, 'credit' => $amount]]
                    : [['account' => $dueTo, 'debit' => $amount], ['account' => $branchCash, 'credit' => $amount]], $funding);
            } else {
                $funds = Accounts::representativeFunds($branch, $currency);
                if (! $up && Num::cmp($amount, Num::neg(Ledger::balance($funds))) === 1) {
                    throw new UserError(__('The representative does not have that much in the branch.'));
                }

                Ledger::post($branch, 'funding', $date, $words, $up
                    ? [['account' => $branchCash, 'debit' => $amount], ['account' => $funds, 'credit' => $amount]]
                    : [['account' => $funds, 'debit' => $amount], ['account' => $branchCash, 'credit' => $amount]], $funding);
            }

            audit('created', $funding, $words.' '.$amount.' '.$currency->code);

            return $funding;
        });
    }

    public static function cancel(BranchFunding $funding, ?string $reason = null): void
    {
        if ($funding->isCancelled()) {
            return;
        }

        DB::transaction(function () use ($funding, $reason) {
            $funding->update(['cancelled_at' => now()]);
            Ledger::voidSource($funding, $reason);
        });
    }
}
