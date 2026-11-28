<?php

namespace Tests\Feature;

use App\Exceptions\UserError;
use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Currency;
use App\Models\JournalEntry;
use App\Services\Accounts;
use App\Services\Chart;
use App\Services\Ledger;
use App\Services\Rates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LedgerTest extends TestCase
{
    use RefreshDatabase;

    private Branch $main;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sarafi();
        $this->owner();
        $this->main = Branch::where('type', Branch::MAIN)->firstOrFail();
    }

    private function currency(string $code): Currency
    {
        return Currency::where('code', $code)->firstOrFail();
    }

    private function cash(string $code, ?Branch $branch = null): Account
    {
        return Accounts::cash($branch ?? $this->main, $this->currency($code));
    }

    private function capital(): Account
    {
        return Account::create(['branch_id' => $this->main->id, 'account_category_id' => AccountCategory::byKey('capital')->id, 'currency_id' => Currency::base()->id, 'name' => 'Capital']);
    }

    public function test_a_new_company_has_currencies_the_chart_and_cash_accounts(): void
    {
        $this->assertSame('USD', Currency::base()->code);
        $this->assertSame(count(Chart::CATEGORIES), AccountCategory::count());
        $this->assertSame(['AED', 'AFN', 'CNY', 'IRR', 'PKR', 'TRY', 'USD'], Account::where('system_key', 'cash')->get()->map(fn (Account $a) => $a->currency->code)->sort()->values()->all());
        $this->assertTrue(AccountCategory::byKey('cx_customs')->is_container_cost);
        $this->assertFalse(AccountCategory::byKey('expense_rent')->is_container_cost);
    }

    public function test_an_entry_in_usd_must_balance(): void
    {
        $cash = $this->cash('USD');
        $capital = $this->capital();

        $entry = Ledger::post($this->main, 'journal', '2026-11-13', 'Capital paid in', [
            ['account' => $cash, 'debit' => '50000'],
            ['account' => $capital, 'credit' => '50000'],
        ]);

        $this->assertMatchesRegularExpression('/^JV-\d{6}$/', $entry->number);
        $this->assertSame('50000.00', Ledger::balance($cash));
        $this->assertSame('-50000.00', Ledger::balance($capital));

        $this->expectException(UserError::class);
        Ledger::post($this->main, 'journal', '2026-11-13', 'Wrong', [
            ['account' => $cash, 'debit' => '100'],
            ['account' => $capital, 'credit' => '90'],
        ]);
    }

    public function test_afghanis_are_kept_with_their_value_in_usd(): void
    {
        Rates::set($this->main, $this->currency('AFN'), '70');
        Ledger::post($this->main, 'journal', '2026-11-13', 'Capital in afghanis', [
            ['account' => $this->cash('AFN'), 'debit' => '700000'],
            ['account' => $this->capital(), 'credit' => '10000'],
        ]);

        $this->assertSame('700000.00', Ledger::balance($this->cash('AFN')));
        $this->assertSame('10000.00', Ledger::baseBalance($this->cash('AFN')));
    }

    public function test_buying_dollars_dearer_than_the_rate_is_a_loss_on_exchange(): void
    {
        Rates::set($this->main, $this->currency('AFN'), '70');
        Ledger::post($this->main, 'journal', '2026-11-13', 'Opening', [
            ['account' => $this->cash('AFN'), 'debit' => '100000'],
            ['account' => $this->capital(), 'credit' => Rates::toBase('100000', $this->currency('AFN'), $this->main)],
        ]);
        // 1,000 USD bought for 70,500 AFN while the rate is 70: 7.14 USD lost
        Ledger::post($this->main, 'exchange', '2026-11-13', 'Buy 1,000 USD at 70.50', [
            ['account' => $this->cash('USD'), 'debit' => '1000'],
            ['account' => $this->cash('AFN'), 'credit' => '70500'],
        ]);

        $this->assertSame('1000.00', Ledger::balance($this->cash('USD')));
        $this->assertSame('29500.00', Ledger::balance($this->cash('AFN')));
        $this->assertSame('7.14', Ledger::balance(Accounts::system($this->main, 'exchange_income')));
    }

    public function test_cash_cannot_go_below_zero(): void
    {
        Ledger::post($this->main, 'journal', '2026-11-13', 'In', [['account' => $this->cash('USD'), 'debit' => '1000'], ['account' => $this->capital(), 'credit' => '1000']]);

        try {
            Ledger::post($this->main, 'journal', '2026-11-13', 'Too much', [
                ['account' => $this->capital(), 'debit' => '1500'],
                ['account' => $this->cash('USD'), 'credit' => '1500'],
            ]);
            $this->fail('Cash went below zero.');
        } catch (UserError $e) {
            $this->assertStringContainsString('500.00', $e->getMessage());
        }

        $this->assertSame('1000.00', Ledger::balance($this->cash('USD')));
        $this->assertSame(1, JournalEntry::count());
    }

    public function test_a_rate_is_how_many_units_one_dollar_buys(): void
    {
        Rates::set($this->main, $this->currency('CNY'), '7.2');
        $this->assertSame('1000.00', Rates::toBase('7200', $this->currency('CNY'), $this->main));
        $this->assertSame('7.200000', Rates::current($this->main, $this->currency('CNY')));
        // a rate written on a form wins over the rate of the branch
        $this->assertSame('7.500000', Rates::pick($this->main, $this->currency('CNY'), '7.5'));
        $this->assertSame('7.200000', Rates::pick($this->main, $this->currency('CNY'), ''));
    }

    public function test_a_currency_without_a_rate_cannot_be_posted(): void
    {
        $eur = $this->currency('EUR');
        $eur->update(['is_active' => true]);
        $this->expectException(UserError::class);
        Rates::toBase('100', $eur, $this->main);
    }

    public function test_every_branch_writes_its_own_rate(): void
    {
        $herat = Branch::create(['name' => 'Herat', 'code' => 'HRT', 'type' => Branch::DEPENDENT]);
        Rates::set($this->main, $this->currency('AFN'), '70');
        Rates::set($herat, $this->currency('AFN'), '71');

        $this->assertSame('100.00', Rates::toBase('7000', $this->currency('AFN'), $this->main));
        $this->assertSame('98.59', Rates::toBase('7000', $this->currency('AFN'), $herat));
    }

    public function test_cancelling_an_entry_takes_it_out_of_the_balances_and_keeps_it(): void
    {
        $cash = $this->cash('USD');
        $capital = $this->capital();
        $entry = Ledger::post($this->main, 'journal', '2026-11-13', 'Capital paid in', [
            ['account' => $cash, 'debit' => '1000'],
            ['account' => $capital, 'credit' => '1000'],
        ]);

        Ledger::void($entry, 'Entered twice');

        $this->assertSame('0.00', Ledger::balance($cash));
        $this->assertSame('0.00', Ledger::balance($capital));
        $entry->refresh();
        $this->assertTrue($entry->isVoid());
        $this->assertSame('Entered twice', $entry->void_reason);
        $this->assertSame(2, $entry->lines()->where('is_void', true)->count());
        $this->assertTrue(AuditLog::where('action', 'cancelled')->exists());

        // cancelling twice changes nothing
        Ledger::void($entry);
        $this->assertSame('0.00', Ledger::balance($cash));
        $this->assertSame(1, JournalEntry::count());

        // cash that was already paid out cannot be un-received
        $in = Ledger::post($this->main, 'journal', '2026-11-13', 'Capital paid in', [['account' => $cash, 'debit' => '1000'], ['account' => $capital, 'credit' => '1000']]);
        Ledger::post($this->main, 'journal', '2026-11-13', 'Capital taken out', [['account' => $capital, 'debit' => '800'], ['account' => $cash, 'credit' => '800']]);
        try {
            Ledger::void($in);
            $this->fail('A cancellation that leaves cash below zero was accepted.');
        } catch (UserError) {
            $this->assertFalse($in->fresh()->isVoid());
            $this->assertSame('200.00', Ledger::balance($cash));
        }
    }

    public function test_an_entry_uses_only_accounts_of_its_own_branch(): void
    {
        $herat = Branch::create(['name' => 'Herat', 'code' => 'HRT', 'type' => Branch::DEPENDENT]);
        $this->openDay($herat);

        $this->expectException(UserError::class);
        $this->expectExceptionMessage('another branch');
        Ledger::post($this->main, 'journal', '2026-11-13', 'Across branches', [
            ['account' => $this->cash('USD'), 'debit' => '1000'],
            ['account' => $this->cash('USD', $herat), 'credit' => '1000'],
        ]);
    }

    public function test_a_failed_entry_leaves_nothing_behind(): void
    {
        $cash = $this->cash('USD');
        try {
            Ledger::post($this->main, 'journal', '2026-11-13', 'Wrong', [
                ['account' => $cash, 'debit' => '100'],
                ['account' => $this->capital(), 'credit' => '90'],
            ]);
        } catch (UserError) {
            // expected
        }

        $this->assertSame(0, JournalEntry::count());
        $this->assertSame('0.00', Ledger::balance($cash));
    }
}
