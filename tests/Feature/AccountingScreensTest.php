<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Branch;
use App\Models\Currency;
use App\Models\JournalEntry;
use App\Services\Accounts;
use App\Services\Ledger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingScreensTest extends TestCase
{
    use RefreshDatabase;

    private Branch $main;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sarafi();
        $this->main = Branch::where('type', Branch::MAIN)->firstOrFail();
    }

    private function bankForm(array $over = []): array
    {
        return $over + ['name' => 'AIB current account', 'account_category_id' => AccountCategory::byKey('bank')->id, 'currency_id' => Currency::base()->id, 'code' => '0012345', 'is_active' => '1'];
    }

    public function test_an_account_is_opened_and_used_in_an_entry_by_hand(): void
    {
        $this->owner();
        $this->openingCash($this->main, 'USD', '100000');

        $this->get('/accounts')->assertOk()->assertSee('Cash USD');
        $this->get('/accounts/create')->assertOk();
        $this->post('/accounts', $this->bankForm())->assertRedirect(route('accounts.index'));

        $bank = Account::where('name', 'AIB current account')->firstOrFail();
        $this->assertSame($this->main->id, $bank->branch_id);
        $cash = Accounts::cash($this->main, Currency::base());

        // nothing is typed into the roznamcha: it shows what the screens posted
        $this->get('/journal/create')->assertNotFound();
        $this->post('/journal', ['description' => 'By hand'])->assertStatus(405);
        $entry = Ledger::post($this->main, 'bank_deposit', today_iso(), 'Cash put in the bank', [
            ['account' => $bank, 'debit' => '25000'],
            ['account' => $cash, 'credit' => '25000'],
        ]);

        $this->assertSame('25000.00', Ledger::balance($bank));
        $this->get('/accounts/'.$bank->id.'/statement')->assertOk()->assertSee($entry->number);
        $this->get('/reports/trial-balance')->assertOk()->assertSee('25,000.00');
        $this->get('/accounts')->assertOk()->assertSee('25,000.00');

        // the general ledger: every line, with yesterday's balance, today's and the difference
        $this->get('/journal')->assertOk()->assertSee($entry->number)->assertSee('Cash put in the bank')->assertSee("Yesterday's balance")->assertSee('Bank deposit')->assertDontSee('Journal entry');
        $this->get('/journal?account='.$bank->id)->assertOk()->assertSee($entry->number)->assertSee('+25,000.00')->assertDontSee('Opening cash');
        $this->get('/journal?type=bank_deposit')->assertOk()->assertSee($entry->number);
        $this->get('/journal?type=exchange')->assertOk()->assertDontSee($entry->number);
        $this->get('/journal?q=put+in+the')->assertOk()->assertSee($entry->number);
        $this->get('/journal?q=25000')->assertOk()->assertSee($entry->number);
        $this->get('/journal?q=nothing-like-this')->assertOk()->assertDontSee($entry->number);
        $this->get('/journal?from=2026-11-01&to=2026-11-12')->assertOk()->assertDontSee($entry->number);

        Ledger::void($entry, 'Wrong amount');
        $this->get('/journal')->assertOk()->assertDontSee($entry->number);
        $this->get('/journal?cancelled=1')->assertOk()->assertSee($entry->number)->assertSee('Wrong amount');
        $this->assertSame('0.00', Ledger::balance($bank));
    }

    public function test_accounts_of_the_system_are_not_changed_by_hand(): void
    {
        $this->owner();
        $cash = Accounts::cash($this->main, Currency::base());

        $this->get('/accounts/'.$cash->id.'/edit')->assertForbidden();
        $this->delete('/accounts/'.$cash->id)->assertForbidden();

        // an account cannot be opened in a group the system keeps for itself
        $this->post('/accounts', $this->bankForm(['account_category_id' => AccountCategory::byKey('capital')->id]))->assertSessionHasErrors('account_category_id');
    }

    public function test_the_books_of_a_branch_are_its_own(): void
    {
        $herat = Branch::create(['name' => 'Herat', 'code' => 'HRT', 'type' => Branch::DEPENDENT]);
        $owner = $this->owner();
        $this->openingCash($this->main, 'USD', '100000');
        $this->openingCash($herat, 'USD', '100000');

        $this->post('/accounts', $this->bankForm());
        $bank = Account::where('name', 'AIB current account')->firstOrFail();
        $mainEntry = Ledger::post($this->main, 'journal', today_iso(), 'Main branch secret', [
            ['account' => $bank, 'debit' => '500'],
            ['account' => Accounts::cash($this->main, Currency::base()), 'credit' => '500'],
        ]);

        // someone of the Herat branch sees and records only Herat
        $user = $this->userWith(['journal.view', 'journal.manage', 'accounts.view', 'accounts.manage', 'reports.view']);
        $user->update(['branch_id' => $herat->id]);
        $this->actingAs($user->fresh());

        $this->get('/journal')->assertOk()->assertDontSee('Main branch secret');
        $this->get('/journal?branch='.$this->main->id)->assertOk()->assertDontSee('Main branch secret');
        $this->get('/accounts')->assertOk()->assertDontSee('AIB current account');
        $this->get('/accounts/'.$bank->id.'/statement')->assertNotFound();

        $this->post('/accounts', $this->bankForm(['name' => 'Herat bank']))->assertRedirect(route('accounts.index'));
        $this->assertSame($herat->id, Account::where('name', 'Herat bank')->value('branch_id'));

        Ledger::post($herat, 'journal', today_iso(), 'Herat day', [
            ['account' => Account::where('name', 'Herat bank')->firstOrFail(), 'debit' => '700'],
            ['account' => Accounts::cash($herat, Currency::base()), 'credit' => '700'],
        ]);

        // the owner, in the main branch, may look into Herat but sees the main branch by default
        $this->actingAs($owner);
        $this->get('/journal')->assertOk()->assertSee('Main branch secret')->assertDontSee('Herat day');
        $this->get('/journal?branch='.$herat->id)->assertOk()->assertSee('Herat day')->assertDontSee('Main branch secret');
        $this->get('/reports/trial-balance?branch='.$herat->id)->assertOk()->assertSee('Herat bank');
        $this->get('/accounts?branch='.$herat->id)->assertOk()->assertSee('Herat bank');
    }

    public function test_currencies_are_kept_in_order(): void
    {
        $this->owner();

        $this->get('/currencies')->assertOk()->assertSee('AFN');
        $this->get('/currencies/create')->assertOk();
        $this->post('/currencies', ['code' => 'cad', 'name' => 'Canadian Dollar', 'quote_unit' => 1, 'is_active' => '1'])->assertRedirect(route('currencies.index'));
        // its cash account is there at once
        $this->assertTrue(\App\Models\Account::where('branch_id', \App\Models\Branch::main()->id)->where('currency_id', Currency::where('code', 'CAD')->firstOrFail()->id)->whereHas('category', fn ($q) => $q->where('key', 'cash'))->exists());
        $this->assertSame(1, Currency::where('code', 'CAD')->count());

        $base = Currency::base();
        $this->from('/currencies')->delete('/currencies/'.$base->id)->assertSessionHas('danger');
        $this->assertNotNull(Currency::find($base->id));

        // a currency with accounts stays
        $usd = Currency::where('code', 'USD')->firstOrFail();
        $this->from('/currencies')->delete('/currencies/'.$usd->id)->assertSessionHas('danger');
        $this->assertNotNull(Currency::find($usd->id));
    }

    public function test_a_company_adds_its_own_expense_category_for_the_office_or_for_containers(): void
    {
        $this->owner();

        $this->get('/chart-of-accounts')->assertOk();
        $this->get('/expense-categories')->assertOk();
        $this->post('/expense-categories', ['name' => 'Guard'])->assertRedirect(route('expense-categories.index'));
        $this->post('/expense-categories', ['name' => 'Scanning at the border', 'is_container_cost' => '1'])->assertRedirect(route('expense-categories.index'));

        $own = AccountCategory::where('name', 'Guard')->firstOrFail();
        $this->assertFalse($own->is_system);
        $this->assertSame('expense', $own->nature);
        $this->assertFalse($own->is_container_cost);
        $this->assertTrue(AccountCategory::where('name', 'Scanning at the border')->firstOrFail()->is_container_cost);
        $this->assertTrue(AccountCategory::containerCosts()->where('name', 'Scanning at the border')->exists());

        // the built-in categories cannot be changed
        $fixed = AccountCategory::byKey('expense_rent');
        $this->get('/expense-categories/'.$fixed->id.'/edit')->assertForbidden();
        $this->get('/expense-categories/'.$own->id.'/edit')->assertOk();
    }

    public function test_accounting_pages_need_their_permissions(): void
    {
        $this->userWith(['accounts.view']);
        $this->get('/accounts')->assertOk();
        $this->post('/accounts', $this->bankForm())->assertForbidden();
        $this->get('/journal')->assertForbidden();
        $this->get('/reports/trial-balance')->assertForbidden();
        $this->get('/currencies')->assertForbidden();
    }
}
