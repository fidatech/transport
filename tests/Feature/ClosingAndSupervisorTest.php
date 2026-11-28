<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Central\Invoice;
use App\Models\Central\Tenant;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Period;
use App\Models\User;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Support\Num;
use App\Tenancy\Supervisor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClosingAndSupervisorTest extends TestCase
{
    use RefreshDatabase;

    public function test_closing_moves_the_profit_of_the_containers_to_capital(): void
    {
        $this->sarafi();
        $main = Branch::main();
        $this->openingCash($main, 'USD', '10000');
        $this->owner();
        $usd = Currency::base();
        $customer = Customer::create(['code' => 'C-1', 'name' => 'Ahmad', 'currency_id' => $usd->id, 'is_active' => true]);
        $container = \App\Services\Transport\Cargo::create(['type' => 'full', 'size' => '20GP']);
        \App\Services\Transport\Cargo::addItem($container, ['customer_id' => $customer->id, 'description' => 'Tea', 'cartons' => 10, 'basis' => 'fixed', 'rate' => '800', 'currency_id' => $usd->id]);
        \App\Services\Transport\Costs::record($container, \App\Models\AccountCategory::byKey('cx_customs'), today_iso(), 'account', Accounts::cash($main, $usd), null, null, '250', null, 'Customs');

        $this->get('/closing')->assertOk()->assertSee('550.00');
        $this->post('/closing', ['to' => [$main->id => 'capital']])->assertSessionHasErrors('sure');
        $this->post('/closing', ['to' => [$main->id => 'capital'], 'sure' => '1'])->assertSessionMissing('danger');

        $period = Period::firstOrFail();
        $this->assertSame(1, $period->number);
        $this->assertSame('550.00', $period->branches[0]['profit']);
        // income and cost accounts are empty, the profit is in capital, and the balance sheet still balances
        $this->assertSame('0.00', Num::money(Ledger::baseBalance(Accounts::income($main, 'freight_income'))));
        $this->assertSame('0.00', Num::money(Ledger::baseBalance(Accounts::system($main, 'retained'))));
        $this->assertSame('-550.00', Num::money(Ledger::balance(Accounts::open($main, 'capital_from_profit', 'capital', 'Profit added to capital'))));
        $bs = \App\Services\Transport\Reports::balanceSheet([$main->id], today_iso());
        $this->assertSame($bs['total_assets'], Num::money(Num::add($bs['total_liabilities'], $bs['total_equity'])));
        // the container keeps its own profit and loss
        $this->assertSame('550.00', $container->fresh()->totals()['profit']);
        $this->get('/closing')->assertOk()->assertSee('Closed periods (archive)')->assertSee('Period 2 is open now.');

        // nothing is written into the closed period any more
        $this->expectException(\App\Exceptions\UserError::class);
        Ledger::post($main, 'journal', '2026-11-01', 'Back-dated', [['account' => Accounts::cash($main, $usd), 'debit' => '1'], ['account' => Accounts::open($main, 'x', 'capital', 'X'), 'credit' => '1']]);
    }

    public function test_the_closing_page_needs_its_permission(): void
    {
        $this->sarafi();
        $this->userWith(['settings.view']);
        $this->get('/closing')->assertOk();
        $this->post('/closing', ['sure' => '1'])->assertForbidden();
    }

    public function test_a_licence_invoice_is_first_year_once_and_hosting_after_that(): void
    {
        $tenant = $this->sarafi();
        Branch::create(['name' => 'Herat', 'code' => 'HRT', 'type' => Branch::DEPENDENT, 'is_active' => true]);
        Branch::create(['name' => 'Mazar', 'code' => 'MZR', 'type' => Branch::DEPENDENT, 'is_active' => true]);
        $this->central();
        $this->systemAdmin();

        // the first year: 500 for the main branch and 100 for each of the two further branches
        $this->get('/admin/invoices?tenant='.$tenant->id)->assertOk()->assertSee('Main branch, first year')->assertSee('700.00');
        $this->post('/admin/invoices', ['tenant_id' => $tenant->id, 'from_date' => '2026-11-13', 'to_date' => '2027-11-12'])->assertSessionHasNoErrors();
        $invoice = Invoice::firstOrFail();
        $this->assertSame(2, $invoice->branches);
        $this->assertSame(2, $invoice->new_branches);
        $this->assertSame('700.00', $invoice->total);
        $this->assertSame('INV-000001', $invoice->number);
        $this->assertSame(['main_first', 'branch_first'], array_column($invoice->lines, 'key'));

        $this->post('/admin/invoices/'.$invoice->id.'/status', ['status' => 'paid'])->assertRedirect();
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame('2027-11-12', Tenant::findOrFail($tenant->id)->licence_expires_on->toDateString());
        $this->get('/admin/invoices')->assertOk()->assertSee('INV-000001');

        // in the middle of the year a third branch opens: only its first year is invoiced, and the licence date does not move
        $this->enter($tenant);
        Branch::create(['name' => 'Kandahar', 'code' => 'KDH', 'type' => Branch::DEPENDENT, 'is_active' => true]);
        $this->central();
        $this->systemAdmin();
        $this->post('/admin/invoices', ['tenant_id' => $tenant->id, 'from_date' => '2027-03-01', 'to_date' => '2028-02-28', 'only_new' => 1])->assertSessionHasNoErrors();
        $added = Invoice::orderByDesc('id')->firstOrFail();
        $this->assertSame('100.00', $added->total);
        $this->assertSame(['branch_first'], array_column($added->lines, 'key'));
        $this->post('/admin/invoices/'.$added->id.'/status', ['status' => 'paid'])->assertRedirect();
        $this->assertSame('2027-11-12', Tenant::findOrFail($tenant->id)->licence_expires_on->toDateString());
        $this->from('/admin/invoices')->post('/admin/invoices', ['tenant_id' => $tenant->id, 'from_date' => '2027-03-01', 'to_date' => '2028-02-28', 'only_new' => 1])->assertSessionHas('danger');

        // the next year: hosting only, 100 for the main branch and 50 for each of the three branches
        $this->post('/admin/invoices', ['tenant_id' => $tenant->id, 'from_date' => '2027-11-13', 'to_date' => '2028-11-12'])->assertSessionHasNoErrors();
        $renewal = Invoice::orderByDesc('id')->firstOrFail();
        $this->assertSame('250.00', $renewal->total);
        $this->assertSame(['main_renewal', 'branch_renewal'], array_column($renewal->lines, 'key'));

        // the prices are the administrator's to change
        $this->put('/admin/prices', ['main_first' => '600', 'main_renewal' => '120', 'branch_first' => '100', 'branch_renewal' => '60'])->assertSessionHasNoErrors();
        $this->assertSame('300.00', \App\Services\Billing::quote($tenant)['total']);
    }
}
