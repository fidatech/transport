<?php

namespace Tests\Feature;

use App\Models\AccountCategory;
use App\Models\Agent;
use App\Models\Branch;
use App\Models\Container;
use App\Models\ContainerExpense;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Grn;
use App\Models\User;
use App\Models\Voucher;
use App\Models\Warehouse;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Services\Transport\Money;
use App\Services\Transport\Reports;
use App\Support\Num;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The whole way of a container: goods charged, costs paid by agents, money in and out, warehouse and GRN. */
class TransportTest extends TestCase
{
    use RefreshDatabase;

    private Branch $main;

    private Currency $usd;

    private Currency $afn;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sarafi();
        $this->main = Branch::main();
        $this->usd = Currency::where('code', 'USD')->firstOrFail();
        $this->afn = Currency::where('code', 'AFN')->firstOrFail();
        $this->openDay($this->main, ['AFN' => '70']);
        $this->openingCash($this->main, 'USD', '5000');
        $this->openingCash($this->main, 'AFN', '700000');
        $this->owner();
    }

    public function test_usd_is_the_base_and_the_chart_has_container_costs(): void
    {
        $this->assertTrue($this->usd->is_base);
        $this->assertGreaterThanOrEqual(9, AccountCategory::containerCosts()->count());
        $this->assertSame(['Branch Manager', 'Cashier', 'Loading Clerk', 'Warehouse Manager'], \Spatie\Permission\Models\Role::whereIn('name', ['Branch Manager', 'Cashier', 'Loading Clerk', 'Warehouse Manager'])->orderBy('name')->pluck('name')->all());
        // 1 USD = 70 AFN: 700,000 AFN is worth 10,000 USD
        $this->assertSame('10000.00', Ledger::baseBalance(Accounts::cash($this->main, $this->afn)));
    }

    /** Everything a container goes through, and the money of it in every report. */
    public function test_the_whole_way_of_a_container(): void
    {
        // people
        $this->post('/customers', ['name' => 'Ahmad Khan', 'mark' => 'AK-KBL', 'phone' => '0700000001', 'currency_id' => $this->usd->id, 'is_active' => '1'])->assertRedirect();
        $this->post('/customers', ['name' => 'Bilal Traders', 'mark' => 'BT', 'currency_id' => $this->afn->id, 'is_active' => '1'])->assertRedirect();
        $ahmad = Customer::where('name', 'Ahmad Khan')->firstOrFail();
        $bilal = Customer::where('name', 'Bilal Traders')->firstOrFail();
        $this->assertSame('C-000001', $ahmad->code);
        $this->post('/agents', ['name' => 'Li Wei', 'kind' => 'loading', 'city' => 'Guangzhou', 'currency_id' => $this->usd->id, 'is_active' => '1'])->assertRedirect();
        $agent = Agent::firstOrFail();
        $this->post('/warehouses', ['name' => 'Kabul Warehouse', 'branch_id' => $this->main->id, 'rent_basis' => 'carton', 'rent_rate' => '0.5', 'free_days' => '3', 'is_active' => '1'])->assertRedirect();
        $warehouse = Warehouse::firstOrFail();

        // the container
        $this->get('/containers/create')->assertOk();
        $this->post('/containers', ['number' => 'MSKU1234567', 'type' => 'shared', 'size' => '40HC', 'origin_country' => 'China', 'origin_city' => 'Guangzhou', 'agent_id' => $agent->id, 'warehouse_id' => $warehouse->id, 'capacity_cbm' => '68', 'eta' => '2026-12-20'])->assertRedirect();
        $container = Container::firstOrFail();
        $this->assertSame('CN-000001', $container->code);
        $this->assertSame('loading', $container->status);

        // goods: Ahmad 10 CBM at 120 USD; Bilal 2,000 kg at 35 AFN a kg, less 7,000 AFN
        $this->post('/containers/'.$container->id.'/items', ['customer_id' => $ahmad->id, 'description' => 'Shoes', 'cartons' => '100', 'cbm' => '10', 'weight' => '1500', 'basis' => 'cbm', 'rate' => '120', 'currency_id' => $this->usd->id, 'goods_value' => '9000'])->assertSessionHasNoErrors()->assertSessionMissing('danger');
        $this->post('/containers/'.$container->id.'/items', ['customer_id' => $bilal->id, 'description' => 'Clothes', 'cartons' => '50', 'cbm' => '6', 'weight' => '2000', 'basis' => 'kg', 'rate' => '35', 'currency_id' => $this->afn->id, 'exchange_rate' => '70', 'discount' => '7000'])->assertSessionMissing('danger');
        $shoes = ContainerItem::where('description', 'Shoes')->firstOrFail();
        $clothes = ContainerItem::where('description', 'Clothes')->firstOrFail();
        $this->assertSame('1200.00', $shoes->total);
        $this->assertSame('63000.00', $clothes->total);
        $this->assertSame('900.00', $clothes->base_total);
        $this->assertSame('1200.00', Money::balance('customer', $ahmad->id)['base']);
        $this->assertSame('63000.00', Ledger::balance(Accounts::customer($this->main, $bilal, $this->afn)));

        // a changed line is charged again, not twice
        $this->put('/containers/'.$container->id.'/items/'.$shoes->id, ['customer_id' => $ahmad->id, 'description' => 'Shoes', 'cartons' => '100', 'cbm' => '11', 'weight' => '1500', 'basis' => 'cbm', 'rate' => '120', 'currency_id' => $this->usd->id])->assertSessionMissing('danger');
        $this->assertSame('1320.00', Money::balance('customer', $ahmad->id)['base']);

        $this->get('/containers/'.$container->id)->assertOk()->assertSee('Ahmad Khan')->assertSee('2,220.00');
        foreach (['invoice', 'packing', 'samples', 'loading'] as $paper) {
            $this->get('/containers/'.$container->id.'/papers/'.$paper)->assertOk()->assertSee('MSKU1234567');
        }

        // costs: the agent paid customs 800 USD with his own money; transport paid from cash in AFN
        $customs = AccountCategory::byKey('cx_customs');
        $transport = AccountCategory::byKey('cx_transport');
        $this->get('/container-costs/create?container='.$container->id)->assertOk();
        $this->post('/container-costs', ['container_id' => $container->id, 'account_category_id' => $customs->id, 'date' => today_iso(), 'paid_by' => 'agent', 'agent_id' => $agent->id, 'currency_id' => $this->usd->id, 'amount' => '800'])->assertSessionMissing('danger');
        $afnCash = Accounts::cash($this->main, $this->afn);
        $this->post('/container-costs', ['container_id' => $container->id, 'account_category_id' => $transport->id, 'date' => today_iso(), 'paid_by' => 'account', 'paid_account_id' => $afnCash->id, 'amount' => '21000', 'account_rate' => '70'])->assertSessionMissing('danger');
        $this->assertSame(2, ContainerExpense::count());
        $this->assertSame('-800.00', Money::balance('agent', $agent->id)['base']);
        $this->assertSame('679000.00', Ledger::balance($afnCash));

        $totals = $container->fresh()->totals();
        $this->assertSame('2220.00', $totals['income']);
        $this->assertSame('1100.00', $totals['cost']);
        $this->assertSame('1120.00', $totals['profit']);

        // goods are fixed once the container leaves; only the administrator may still correct them
        $this->post('/containers/'.$container->id.'/status', ['status' => 'sealed', 'date' => today_iso()])->assertSessionMissing('danger');
        $this->post('/containers/'.$container->id.'/status', ['status' => 'shipped', 'date' => today_iso(), 'location' => 'Nansha'])->assertSessionMissing('danger');
        $clerk = $this->userWith(['containers.view', 'containers.manage', 'customers.view']);
        $this->post('/containers/'.$container->id.'/items', ['customer_id' => $ahmad->id, 'description' => 'Late goods', 'cartons' => '1', 'basis' => 'fixed', 'rate' => '10', 'currency_id' => $this->usd->id])->assertSessionHas('danger');
        $this->owner();
        $this->post('/containers/'.$container->id.'/status', ['status' => 'unloaded', 'date' => today_iso(), 'warehouse_id' => $warehouse->id])->assertSessionMissing('danger');
        $this->assertSame($warehouse->id, $shoes->fresh()->warehouse_id);
        $this->assertCount(4, $container->fresh()->events);
        $this->get('/tracking')->assertOk()->assertSee($container->code);

        // money in: Ahmad pays 700 USD; Bilal pays 35,000 AFN into the AFN cash against his AFN account
        $usdCash = Accounts::cash($this->main, $this->usd);
        $this->get('/vouchers/receipt/create?party_type=customer&party_id='.$ahmad->id)->assertOk();
        $this->post('/vouchers/receipt', ['party_type' => 'customer', 'customer_id' => $ahmad->id, 'money_account_id' => $usdCash->id, 'amount' => '700', 'party_currency_id' => $this->usd->id, 'date' => today_iso(), 'container_id' => $container->id])->assertRedirect();
        // Ahmad pays 14,000 AFN against his USD account: 200 USD at 70
        $this->post('/vouchers/receipt', ['party_type' => 'customer', 'customer_id' => $ahmad->id, 'money_account_id' => $afnCash->id, 'amount' => '14000', 'exchange_rate' => '70', 'party_currency_id' => $this->usd->id, 'date' => today_iso()])->assertRedirect();
        $this->post('/vouchers/receipt', ['party_type' => 'customer', 'customer_id' => $bilal->id, 'money_account_id' => $afnCash->id, 'amount' => '35000', 'party_currency_id' => $this->afn->id, 'date' => today_iso()])->assertRedirect();
        $this->assertSame('420.00', Money::balance('customer', $ahmad->id)['base']);
        $this->assertSame('28000.00', Ledger::balance(Accounts::customer($this->main, $bilal, $this->afn)));
        $voucher = Voucher::where('kind', 'receipt')->firstOrFail();
        $this->get('/vouchers/receipt/'.$voucher->id)->assertOk()->assertSee($voucher->number)->assertSee('Ahmad Khan');
        $this->get('/vouchers/receipt/'.$voucher->id.'?print=1')->assertOk();
        $this->getJson('/party-accounts?type=customer&id='.$ahmad->id)->assertOk()->assertJsonPath('base', '420.00');

        // money out: the agent is paid 500 of the 800 he is owed
        $this->post('/vouchers/payment', ['party_type' => 'agent', 'agent_id' => $agent->id, 'money_account_id' => $usdCash->id, 'amount' => '500', 'party_currency_id' => $this->usd->id, 'date' => today_iso()])->assertRedirect();
        $this->assertSame('-300.00', Money::balance('agent', $agent->id)['base']);
        $this->assertSame('5200.00', Ledger::balance($usdCash));

        // a cancelled receipt takes its money back
        $this->delete('/vouchers/receipt/'.$voucher->id)->assertRedirect();
        $this->assertSame('1120.00', Money::balance('customer', $ahmad->id)['base']);
        $this->assertSame('4500.00', Ledger::balance($usdCash));

        // the GRN: Ahmad takes 60 of 100 cartons; 5 days stored, 3 free: 60 x 0.5 x 2 = 60 USD rent paid at the office
        $this->travel(5)->days();
        $this->get('/grns/create?customer='.$ahmad->id)->assertOk()->assertSee('Shoes')->assertSee('owes');
        $this->post('/grns', ['customer_id' => $ahmad->id, 'warehouse_id' => $warehouse->id, 'date' => today_iso(), 'lines' => [$shoes->id => 60], 'rent_amount' => '60', 'rent_paid' => 'office', 'rent_account_id' => $usdCash->id, 'receiver_name' => 'Ahmad'])->assertSessionMissing('danger');
        $grn = Grn::firstOrFail();
        $this->assertSame('issued', $grn->status);
        $this->assertSame('4560.00', Ledger::balance($usdCash));
        $this->assertSame(40, $shoes->fresh()->available());
        // no more than the free cartons can be promised
        $this->post('/grns', ['customer_id' => $ahmad->id, 'warehouse_id' => $warehouse->id, 'date' => today_iso(), 'lines' => [$shoes->id => 41], 'rent_paid' => 'account'])->assertSessionHas('danger');

        // the warehouse manager hands over 25 today, 35 later
        $manager = User::factory()->create(['name' => 'Gul Manager']);
        $manager->assignRole('Warehouse Manager');
        $warehouse->update(['manager_id' => $manager->id]);
        $this->actingAs($manager);
        $this->get('/grns')->assertOk()->assertSee($grn->number);
        $this->get('/grns/'.$grn->id)->assertOk()->assertSee('Hand over');
        $line = $grn->lines()->firstOrFail();
        $this->post('/grns/'.$grn->id.'/deliveries', ['date' => today_iso(), 'cartons' => [$line->id => 25], 'received_by' => 'Ahmad'])->assertSessionMissing('danger');
        $this->assertSame('partial', $grn->fresh()->status);
        $this->post('/grns/'.$grn->id.'/deliveries', ['date' => today_iso(), 'cartons' => [$line->id => 40]])->assertSessionHas('danger');
        $this->post('/grns/'.$grn->id.'/deliveries', ['date' => today_iso(), 'cartons' => [$line->id => 35]])->assertSessionMissing('danger');
        $this->assertSame('delivered', $grn->fresh()->status);
        $this->assertSame(60, $shoes->fresh()->cartons_delivered);
        $this->assertSame(40, $shoes->fresh()->inStock());
        // every hand-over is a DN with its own number and paper
        $dns = \App\Models\GrnDelivery::orderBy('id')->get();
        $this->assertSame(['DN-000001', 'DN-000002'], $dns->pluck('number')->all());
        $this->get('/delivery-notes')->assertOk()->assertSee('DN-000002');
        $this->get('/delivery-notes/'.$dns[1]->id)->assertOk()->assertSee('Delivery Note')->assertSee($grn->number);
        // a DN made by mistake is cancelled: its cartons go back on the GRN, and are handed over again on a new DN
        $this->delete('/delivery-notes/'.$dns[1]->id, ['reason' => 'wrong vehicle'])->assertSessionMissing('danger');
        $this->assertSame('partial', $grn->fresh()->status);
        $this->assertSame(25, $shoes->fresh()->cartons_delivered);
        $this->post('/grns/'.$grn->id.'/deliveries', ['date' => today_iso(), 'cartons' => [$line->id => 35], 'vehicle' => 'KBL 4521', 'driver_name' => 'Karim'])->assertSessionMissing('danger')->assertSessionHas('new_dn');
        $this->assertSame('DN-000003', \App\Models\GrnDelivery::latest('id')->value('number'));
        $this->assertSame('delivered', $grn->fresh()->status);
        $this->assertSame(60, $shoes->fresh()->cartons_delivered);
        $this->get('/grns/'.$grn->id)->assertOk()->assertSee('DN-000003')->assertSee('Karim');
        // the manager of another warehouse sees nothing of this one
        $other = User::factory()->create();
        $other->assignRole('Warehouse Manager');
        Warehouse::create(['branch_id' => $this->main->id, 'name' => 'Herat', 'manager_id' => $other->id]);
        $this->actingAs($other);
        $this->get('/grns/'.$grn->id)->assertNotFound();

        // the office closes it
        $this->owner();
        $this->post('/grns/'.$grn->id.'/close', ['note' => 'done'])->assertSessionMissing('danger');
        $this->assertSame('closed', $grn->fresh()->status);
        $this->get('/grns/'.$grn->id.'/print')->assertOk()->assertSee($grn->number);
        $this->get('/stock')->assertOk()->assertSee('Shoes');

        // reports
        $pl = Reports::containerPl([$this->main->id], null, null);
        $this->assertSame('1120.00', $pl['profit']);
        $income = Reports::incomeStatement([$this->main->id], '2026-01-01', today_iso());
        $this->assertSame('2280.00', $income['total_income']);   // freight 2,220 + rent 60
        $this->assertSame('1100.00', $income['total_container']);
        $this->assertSame('1180.00', $income['net']);
        $bs = Reports::balanceSheet([$this->main->id], today_iso());
        $this->assertSame($bs['total_assets'], Num::money(Num::add($bs['total_liabilities'], $bs['total_equity'])));
        $debtors = Reports::balances('customer', [$this->main->id], 'debtors');
        $this->assertSame(2, $debtors['rows']->count());
        $this->assertSame('1520.00', $debtors['debit']);         // Ahmad 1,120 + Bilal 28,000 AFN = 400
        $agents = Reports::balances('agent', [$this->main->id], 'creditors');
        $this->assertSame('300.00', $agents['credit']);

        foreach (array_keys(\App\Http\Controllers\ReportController::LIST) as $report) {
            $this->get('/reports/'.$report)->assertOk();
            $this->get('/reports/'.$report.'?print=1')->assertOk();
        }
        $this->get('/reports/trial-balance')->assertOk();
        $this->get('/parties/customer/'.$ahmad->id.'/statement')->assertOk()->assertSee('Shoes');
        $this->get('/parties/agent/'.$agent->id.'/statement')->assertOk();
        $this->get('/customers/'.$ahmad->id)->assertOk()->assertSee('AK-KBL');
        $this->get('/agents/'.$agent->id)->assertOk()->assertSee('Customs duty');
        $this->get('/')->assertOk()->assertSee('Containers by status');
        $this->getJson('/search?q=MSKU')->assertOk()->assertJsonPath('results.0.text', 'CN-000001 · MSKU1234567');
    }

    public function test_opening_balances_and_a_line_on_a_grn_cannot_be_deleted(): void
    {
        $this->post('/customers', ['name' => 'Old Customer', 'currency_id' => $this->usd->id, 'is_active' => '1'])->assertRedirect();
        $customer = Customer::firstOrFail();
        $this->post('/opening-balances', ['party_type' => 'customer', 'customer_id' => $customer->id, 'side' => 'owes_us', 'currency_id' => $this->afn->id, 'amount' => '7000', 'exchange_rate' => '70', 'date' => today_iso()])->assertSessionMissing('danger');
        $this->assertSame('100.00', Money::balance('customer', $customer->id)['base']);
        $this->get('/opening-balances')->assertOk()->assertSee('Old Customer');

        $warehouse = Warehouse::create(['branch_id' => $this->main->id, 'name' => 'W1']);
        $this->post('/containers', ['type' => 'full', 'size' => '20GP', 'warehouse_id' => $warehouse->id])->assertRedirect();
        $container = Container::firstOrFail();
        $this->post('/containers/'.$container->id.'/items', ['customer_id' => $customer->id, 'description' => 'Tea', 'cartons' => '10', 'basis' => 'carton', 'rate' => '5', 'currency_id' => $this->usd->id])->assertSessionMissing('danger');
        $item = ContainerItem::firstOrFail();
        $this->post('/containers/'.$container->id.'/status', ['status' => 'unloaded', 'date' => today_iso(), 'warehouse_id' => $warehouse->id])->assertSessionMissing('danger');
        $this->post('/grns', ['customer_id' => $customer->id, 'warehouse_id' => $warehouse->id, 'date' => today_iso(), 'lines' => [$item->id => 10], 'rent_amount' => '5', 'rent_paid' => 'account', 'rent_currency_id' => $this->usd->id])->assertSessionMissing('danger');
        // 100 opening + 50 freight + 5 rent
        $this->assertSame('155.00', Money::balance('customer', $customer->id)['base']);
        $this->delete('/containers/'.$container->id.'/items/'.$item->id)->assertSessionHas('danger');
        // a GRN nothing was handed over on is cancelled with its rent
        $grn = Grn::firstOrFail();
        $this->delete('/grns/'.$grn->id)->assertSessionMissing('danger');
        $this->assertSame('150.00', Money::balance('customer', $customer->id)['base']);
        $this->assertSame(10, $item->fresh()->available());
        $this->get('/containers')->assertOk()->assertSee($container->code);
        $this->delete('/containers/'.$container->id)->assertSessionHas('danger');
    }

    public function test_every_page_of_a_company_opens(): void
    {
        foreach (['/', '/containers', '/containers/create', '/tracking', '/container-costs', '/container-costs/create', '/customers', '/customers/create', '/agents', '/agents/create',
            '/vouchers/receipt', '/vouchers/receipt/create', '/vouchers/payment', '/vouchers/payment/create', '/opening-balances', '/opening-balances/create',
            '/warehouses', '/warehouses/create', '/stock', '/grns', '/grns/create', '/delivery-notes', '/journal', '/accounts', '/accounts/create', '/chart-of-accounts', '/treasury',
            '/expense-categories', '/expenses', '/expenses/create', '/liabilities', '/assets', '/depreciation', '/reports', '/reports/trial-balance',
            '/shareholders', '/capital', '/funding', '/distributions', '/designations', '/employees', '/attendance', '/leaves', '/payroll', '/payslips',
            '/ports', '/ports/create', '/routes', '/routes/create', '/parties', '/parties/create', '/currencies', '/branches', '/users', '/roles', '/permissions',
            '/settings', '/closing', '/audit', '/rates', '/profile', '/password', '/messages', '/service/licence', '/service/support'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_a_cashier_cannot_touch_containers_and_a_manager_only_his_warehouse(): void
    {
        $this->userWith(['vouchers.view', 'vouchers.manage', 'customers.view']);
        $this->get('/vouchers/receipt/create')->assertOk();
        $this->get('/containers')->assertForbidden();
        $this->post('/containers', ['type' => 'full', 'size' => '20GP'])->assertForbidden();
        $this->get('/grns/create')->assertForbidden();
    }
}
