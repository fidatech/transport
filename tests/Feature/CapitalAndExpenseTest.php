<?php

namespace Tests\Feature;

use App\Exceptions\UserError;
use App\Models\Account;
use App\Models\AccountBalance;
use App\Models\AccountCategory;
use App\Models\Branch;
use App\Models\CapitalEntry;
use App\Models\Currency;
use App\Models\DepreciationRun;
use App\Models\Expense;
use App\Models\FixedAsset;
use App\Models\Shareholder;
use App\Services\Accounts;
use App\Services\AssetService;
use App\Services\CapitalService;
use App\Services\Ledger;
use App\Services\Rates;
use App\Support\Num;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CapitalAndExpenseTest extends TestCase
{
    use RefreshDatabase;

    private Branch $main;

    private Branch $herat;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sarafi();
        $this->main = Branch::main();
        $this->herat = Branch::create(['name' => 'Herat', 'code' => 'HRT', 'type' => Branch::DEPENDENT]);
        $this->openDay($this->herat);
    }

    private function afn(): Currency
    {
        return Currency::base();
    }

    private function cash(Branch $branch, string $code = 'USD'): Account
    {
        return Accounts::cash($branch, Currency::where('code', $code)->firstOrFail());
    }

    /** Debits and credits of the whole company are equal in USD. */
    private function assertBooksBalance(): void
    {
        $this->assertTrue(Num::isZero(AccountBalance::all()->reduce(fn ($sum, AccountBalance $b) => Num::add($sum, $b->base_balance), '0')));
    }

    private function heratUser(array $permissions)
    {
        $user = $this->userWith($permissions);
        $user->update(['branch_id' => $this->herat->id]);
        $this->actingAs($user->fresh());

        return $user;
    }

    public function test_capital_is_in_the_books_of_the_main_branch(): void
    {
        $this->owner();

        $this->get('/shareholders')->assertOk();
        $this->post('/shareholders', ['name' => 'Partner One', 'share_percent' => '50', 'is_active' => '1'])->assertRedirect(route('shareholders.index'));
        $this->post('/shareholders', ['name' => 'Partner Two', 'share_percent' => '50', 'is_active' => '1'])->assertRedirect(route('shareholders.index'));
        $this->from('/shareholders/create')->post('/shareholders', ['name' => 'Partner Three', 'share_percent' => '10', 'is_active' => '1'])->assertSessionHas('danger');
        $this->assertSame(2, Shareholder::count());

        $one = Shareholder::where('name', 'Partner One')->firstOrFail();
        $cash = $this->cash($this->main);

        $this->get('/capital')->assertOk();
        $this->get('/capital/create')->assertOk();
        $this->post('/capital', ['shareholder_id' => $one->id, 'kind' => 'contribution', 'date' => '2026-11-13', 'amount' => '50000000', 'money_account_id' => $cash->id])
            ->assertRedirect(route('capital.index'));
        $this->assertSame('50000000.00', Ledger::balance($cash));

        $this->assertSame('50000000.00', CapitalService::balance($one));

        // a contribution needs an account; nobody takes out more than they have
        $this->post('/capital', ['shareholder_id' => $one->id, 'kind' => 'contribution', 'date' => '2026-11-13', 'amount' => '100'])->assertSessionHasErrors('money_account_id');
        $this->from('/capital/create')->post('/capital', ['shareholder_id' => $one->id, 'kind' => 'withdrawal', 'date' => '2026-11-13', 'amount' => '60000000', 'money_account_id' => $cash->id])->assertSessionHas('danger');

        // cancelling keeps the paper and takes it out of the books
        $this->post('/capital', ['shareholder_id' => $one->id, 'kind' => 'withdrawal', 'date' => '2026-11-13', 'amount' => '1000000', 'money_account_id' => $cash->id])->assertRedirect(route('capital.index'));
        $out = CapitalEntry::where('kind', 'withdrawal')->firstOrFail();
        $this->assertSame('49000000.00', Ledger::balance($cash));
        $this->delete('/capital/'.$out->id)->assertRedirect();
        $this->assertTrue($out->fresh()->isCancelled());
        $this->assertSame('50000000.00', Ledger::balance($cash));
        $this->get('/capital')->assertOk()->assertSee('Partner One');
        $this->get('/shareholders')->assertOk()->assertSee('50,000,000.00');
        $this->assertBooksBalance();
    }

    public function test_only_the_main_branch_keeps_capital(): void
    {
        $this->heratUser(['capital.view', 'capital.manage']);

        $this->get('/capital')->assertOk();
        $this->get('/capital/create')->assertForbidden();
        $this->post('/shareholders', ['name' => 'Someone', 'share_percent' => '10', 'is_active' => '1'])->assertForbidden();
    }

    public function test_a_loan_to_a_branch_is_in_both_books_and_own_money_only_in_the_branch(): void
    {
        $this->owner();
        $this->openingCash($this->main, 'USD', '50000000');
        $form = ['branch_id' => $this->herat->id, 'kind' => 'loan', 'direction' => 'increase', 'currency_id' => $this->afn()->id, 'amount' => '10000000', 'date' => '2026-11-13'];

        $this->get('/funding/create')->assertOk();
        $this->post('/funding', $form)->assertRedirect(route('funding.index'));

        $dueFrom = Accounts::dueFromBranch($this->main, $this->herat, $this->afn());
        $dueTo = Accounts::dueToMain($this->herat, $this->afn());
        $this->assertSame('40000000.00', Ledger::balance($this->cash($this->main)));
        $this->assertSame('10000000.00', Ledger::balance($dueFrom));
        $this->assertSame('10000000.00', Ledger::balance($this->cash($this->herat)));
        $this->assertSame('-10000000.00', Ledger::balance($dueTo));

        // part of it comes back; more than is owed cannot
        $this->post('/funding', ['direction' => 'decrease', 'amount' => '4000000'] + $form)->assertRedirect(route('funding.index'));
        $this->assertSame('6000000.00', Ledger::balance($dueFrom));
        $this->from('/funding/create')->post('/funding', ['direction' => 'decrease', 'amount' => '20000000'] + $form)->assertSessionHas('danger');

        // the main branch does not record a representative's own money
        $this->post('/funding', ['kind' => 'own'] + $form)->assertSessionHasErrors('kind');

        // the branch records it itself, and cannot record a loan
        $this->heratUser(['capital.view', 'capital.manage']);
        $this->post('/funding', ['kind' => 'own', 'amount' => '5000000'] + $form)->assertRedirect(route('funding.index'));
        $this->post('/funding', $form)->assertSessionHasErrors('kind');
        $this->assertSame('11000000.00', Ledger::balance($this->cash($this->herat)));
        $this->assertSame('-5000000.00', Ledger::balance(Accounts::representativeFunds($this->herat, $this->afn())));
        $this->assertSame(0, Account::where('branch_id', $this->main->id)->where('system_key', 'representative_funds')->count());
        $this->get('/funding')->assertOk();

        // what the branch owes and what the main branch is owed cancel each other
        $this->assertTrue(Num::isZero(Num::add(Ledger::balance($dueFrom), Ledger::balance($dueTo))));
        $this->assertBooksBalance();
    }

    public function test_an_asset_loses_value_month_by_month(): void
    {
        $this->owner();
        $this->openingCash($this->main, 'USD', '500000');
        $cash = $this->cash($this->main);

        $this->get('/assets/create')->assertOk();
        $this->post('/assets', ['name' => 'Computer', 'kind' => 'tangible', 'purchase_date' => '2026-11-05', 'cost' => '120000', 'useful_life_months' => 12, 'paid_from_account_id' => $cash->id])
            ->assertRedirect(route('assets.index'));
        $asset = FixedAsset::firstOrFail();
        $this->assertSame('380000.00', Ledger::balance($cash));
        $this->assertSame('120000.00', Ledger::balance(Accounts::assets($this->main, 'tangible')));

        $this->from('/depreciation/create')->post('/depreciation', ['period' => '2026-10'])->assertSessionHas('danger');
        $this->post('/depreciation', ['period' => '2026-11'])->assertRedirect(route('depreciation.index'));
        $this->assertSame('10000.00', $asset->fresh()->depreciated);
        $this->assertSame('-10000.00', Ledger::balance(Accounts::accumulated($this->main, 'tangible')));
        $this->assertSame('10000.00', Ledger::balance(Accounts::depreciationExpense($this->main)));

        // once for a month, and an asset with depreciation is not cancelled
        $this->from('/depreciation/create')->post('/depreciation', ['period' => '2026-11'])->assertSessionHas('danger');
        $this->from('/assets')->delete('/assets/'.$asset->id)->assertSessionHas('danger');
        $this->post('/depreciation', ['period' => 'November'])->assertSessionHasErrors('period');

        $run = DepreciationRun::firstOrFail();
        $this->delete('/depreciation/'.$run->id)->assertRedirect();
        $this->assertSame('0.00', $asset->fresh()->depreciated);
        $this->delete('/assets/'.$asset->id)->assertRedirect();
        $this->assertSame('500000.00', Ledger::balance($cash));
        $this->get('/assets')->assertOk()->assertSee('Computer');
        $this->get('/depreciation')->assertOk();
        $this->assertBooksBalance();
    }

    public function test_assets_marked_for_it_are_depreciated_by_the_system_month_after_month(): void
    {
        $this->owner();
        $this->openingCash($this->main, 'USD', '900000');
        $cash = $this->cash($this->main);
        $auto = AssetService::purchase($this->main, ['name' => 'Generator', 'kind' => 'tangible', 'purchase_date' => '2026-08-10', 'cost' => '120000', 'useful_life_months' => 12], $cash);
        $byHand = AssetService::purchase($this->main, ['name' => 'Safe', 'kind' => 'tangible', 'purchase_date' => '2026-08-10', 'cost' => '60000', 'useful_life_months' => 12, 'auto_depreciate' => '0'], $cash);
        $this->assertTrue($auto->fresh()->auto_depreciate);
        $this->assertFalse($byHand->fresh()->auto_depreciate);

        // today is 13 November: August, September and October have ended, November has not
        $this->assertSame(3, AssetService::catchUp($this->main));
        $this->assertSame('30000.00', $auto->fresh()->depreciated);
        $this->assertSame('0.00', $byHand->fresh()->depreciated);
        $this->assertSame(['2026-08', '2026-09', '2026-10'], DepreciationRun::where('is_auto', true)->orderBy('period')->pluck('period')->all());
        $this->assertSame(0, AssetService::catchUp($this->main));   // nothing twice

        // a month the user cancels is not recorded again by the system
        $this->delete('/depreciation/'.DepreciationRun::where('period', '2026-10')->firstOrFail()->id)->assertRedirect();
        $this->assertSame('20000.00', $auto->fresh()->depreciated);
        $this->assertSame(0, AssetService::catchUp($this->main));

        // by hand: one asset for one month, once; the other assets are not touched
        $this->get('/depreciation/create')->assertOk()->assertSee('All assets of the branch')->assertSee('Safe')->assertSee('5,000.00 USD a month');
        $this->post('/depreciation', ['fixed_asset_id' => $byHand->id, 'period' => '2026-11'])->assertRedirect(route('depreciation.index'));
        $this->assertSame('5000.00', $byHand->fresh()->depreciated);
        $this->assertSame('20000.00', $auto->fresh()->depreciated);
        $this->from('/depreciation/create')->post('/depreciation', ['fixed_asset_id' => $byHand->id, 'period' => '2026-11'])->assertSessionHas('danger');
        // "all assets" then takes only those that do not have the month yet
        $this->post('/depreciation', ['period' => '2026-11'])->assertRedirect(route('depreciation.index'));
        $this->assertSame('5000.00', $byHand->fresh()->depreciated);
        $this->assertSame('30000.00', $auto->fresh()->depreciated);
        $this->get('/depreciation')->assertOk()->assertSee('Automatic')->assertSee('By hand')->assertSee('Safe');
        $this->get('/assets')->assertOk()->assertSee('Months recorded');
        $this->assertBooksBalance();
    }

    public function test_the_last_month_of_depreciation_takes_what_is_left(): void
    {
        $this->owner();
        $this->openingCash($this->main, 'USD', '500000');
        $asset = AssetService::purchase($this->main, ['name' => 'Licence fee', 'kind' => 'intangible', 'purchase_date' => '2026-01-10', 'cost' => '100000', 'useful_life_months' => 3], $this->cash($this->main));

        foreach (['2026-01' => '33333.33', '2026-02' => '33333.33', '2026-03' => '33333.34'] as $period => $amount) {
            $this->assertSame($amount, Num::money(AssetService::depreciate($this->main, $period)->total));
        }
        $this->assertSame('100000.00', $asset->fresh()->depreciated);
        $this->assertSame('-100000.00', Ledger::balance(Accounts::accumulated($this->main, 'intangible')));

        $this->expectException(UserError::class);
        AssetService::depreciate($this->main, '2026-04');
    }

    public function test_expenses_are_paid_from_cash_or_left_as_a_liability(): void
    {
        $this->owner();
        $this->openingCash($this->main, 'USD', '100000');
        Rates::set($this->main, Currency::where('code', 'AFN')->firstOrFail(), '70');
        $this->openingCash($this->main, 'AFN', '70000');
        $rent = AccountCategory::byKey('expense_rent');
        $phone = AccountCategory::byKey('expense_telephone');

        $this->get('/expenses/create')->assertOk();
        $this->post('/expenses', ['account_category_id' => $rent->id, 'date' => '2026-11-13', 'paid_account_id' => $this->cash($this->main)->id, 'amount' => '15000', 'description' => 'Office rent'])
            ->assertRedirect(route('expenses.index'));
        $this->assertSame('85000.00', Ledger::balance($this->cash($this->main)));
        $this->assertSame('15000.00', Ledger::balance(Accounts::expense($this->main, $rent)));

        // paid in afghanis: the expense is kept in USD at the branch's rate
        $this->post('/expenses', ['account_category_id' => $phone->id, 'date' => '2026-11-13', 'paid_account_id' => $this->cash($this->main, 'AFN')->id, 'amount' => '7000']);
        $this->assertSame('63000.00', Ledger::balance($this->cash($this->main, 'AFN')));
        $this->assertSame('100.00', Ledger::balance(Accounts::expense($this->main, $phone)));

        // more than the cash in the drawer is refused
        $this->from('/expenses/create')->post('/expenses', ['account_category_id' => $rent->id, 'date' => '2026-11-13', 'paid_account_id' => $this->cash($this->main)->id, 'amount' => '500000'])->assertSessionHas('danger');
        $this->assertSame(2, Expense::count());

        // not paid yet: it becomes a liability, which is paid later
        $landlord = Account::create(['branch_id' => $this->main->id, 'account_category_id' => AccountCategory::byKey('payable')->id, 'currency_id' => $this->afn()->id, 'name' => 'Landlord']);
        $this->post('/expenses', ['account_category_id' => $rent->id, 'date' => '2026-11-13', 'paid_account_id' => $landlord->id, 'amount' => '15000']);
        $this->assertSame('-15000.00', Ledger::balance($landlord));
        $this->assertSame('85000.00', Ledger::balance($this->cash($this->main)));

        $this->get('/liabilities/create')->assertOk();
        $pay = ['account_id' => $landlord->id, 'kind' => 'payment', 'money_account_id' => $this->cash($this->main)->id, 'date' => '2026-11-14'];
        $this->from('/liabilities/create')->post('/liabilities', $pay + ['amount' => '20000'])->assertSessionHas('danger');
        $this->from('/liabilities/create')->post('/liabilities', ['money_account_id' => $this->cash($this->main, 'AFN')->id, 'amount' => '10'] + $pay)->assertSessionHas('danger');
        $this->post('/liabilities', $pay + ['amount' => '15000'])->assertRedirect(route('liabilities.index'));
        $this->assertSame('0.00', Ledger::balance($landlord));
        $this->assertSame('70000.00', Ledger::balance($this->cash($this->main)));

        $this->post('/liabilities', ['kind' => 'received', 'amount' => '200000'] + $pay)->assertRedirect(route('liabilities.index'));
        $this->assertSame('-200000.00', Ledger::balance($landlord));
        $this->assertSame('270000.00', Ledger::balance($this->cash($this->main)));

        // a cancelled expense gives the cash back
        $first = Expense::orderBy('id')->firstOrFail();
        $this->delete('/expenses/'.$first->id)->assertRedirect();
        $this->assertSame('285000.00', Ledger::balance($this->cash($this->main)));
        $this->get('/expenses')->assertOk()->assertSee('Office rent')->assertSee('/expenses/'.$first->id.'/receipt', false)->assertSee('btn-act is-teal', false);
        // every paper has a receipt: the cancelled one says so, a live one has places to sign
        $this->get('/expenses/'.$first->id.'/receipt')->assertOk()->assertSee('Cancelled')->assertSee('Office rent');
        $this->get('/expenses/'.Expense::orderByDesc('id')->firstOrFail()->id.'/receipt')->assertOk()->assertSee('Signature and stamp')->assertDontSee('Cancelled');
        $this->get('/expenses/999999/receipt')->assertNotFound();
        $this->get('/liabilities')->assertOk()->assertSee('Landlord');
        $this->assertBooksBalance();
    }

    public function test_a_branch_records_and_cancels_only_its_own_papers(): void
    {
        $this->owner();
        $this->openingCash($this->main, 'USD', '100000');
        $this->openingCash($this->herat, 'USD', '100000');
        $rent = AccountCategory::byKey('expense_rent');
        $this->post('/expenses', ['account_category_id' => $rent->id, 'date' => '2026-11-13', 'paid_account_id' => $this->cash($this->main)->id, 'amount' => '1000', 'description' => 'Main rent']);
        $mainExpense = Expense::firstOrFail();

        $this->heratUser(['expenses.view', 'expenses.manage']);
        $this->get('/expenses')->assertOk()->assertDontSee('Main rent');
        $this->delete('/expenses/'.$mainExpense->id)->assertNotFound();
        // an account of the main branch is not on Herat's list
        $this->post('/expenses', ['account_category_id' => $rent->id, 'date' => '2026-11-13', 'paid_account_id' => $this->cash($this->main)->id, 'amount' => '1000'])->assertSessionHasErrors('paid_account_id');
        $this->post('/expenses', ['account_category_id' => $rent->id, 'date' => '2026-11-13', 'paid_account_id' => $this->cash($this->herat)->id, 'amount' => '2000'])->assertRedirect(route('expenses.index'));
        $this->assertSame('98000.00', Ledger::balance($this->cash($this->herat)));
        $this->assertSame('99000.00', Ledger::balance($this->cash($this->main)));

        $this->userWith(['expenses.view']);
        $this->get('/expenses')->assertOk();
        $this->get('/expenses/create')->assertForbidden();
        $this->get('/assets')->assertForbidden();
    }
}
