<?php

namespace Tests\Feature;

use App\Models\Container;
use App\Models\Grn;
use App\Models\GrnDelivery;
use App\Services\Ledger;
use App\Services\Transport\Reports;
use App\Support\Num;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The sample data for a client demo: every step of the way, and books that agree. */
class DemoFillTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_company_is_filled_with_sample_data_that_adds_up(): void
    {
        $this->sarafi([], false);
        $this->artisan('demo:fill', ['slug' => 'acme'])->assertSuccessful();

        $this->assertSame(10, Container::count());
        $statuses = Container::pluck('status')->unique()->sort()->values()->all();
        foreach (['loading', 'sealed', 'shipped', 'in_transit', 'at_border', 'customs', 'arrived', 'unloaded', 'completed'] as $status) {
            $this->assertContains($status, $statuses);
        }
        $this->assertTrue(Container::where('status', 'in_transit')->first()->eta->isPast());
        $this->assertSame(['closed', 'delivered', 'issued', 'partial'], Grn::pluck('status')->unique()->sort()->values()->all());
        $this->assertSame(11, GrnDelivery::count());
        $this->assertSame('DN-000011', GrnDelivery::latest('id')->value('number'));

        // the books balance
        $ids = [\App\Models\Branch::main()->id];
        $bs = Reports::balanceSheet($ids, today_iso());
        $this->assertSame($bs['total_assets'], Num::money(Num::add($bs['total_liabilities'], $bs['total_equity'])));
        $this->assertTrue(Num::isPositive(Reports::containerPl($ids, null, null)['profit']));

        // and every screen opens with it
        $this->owner();
        foreach (['/', '/containers', '/tracking', '/container-costs', '/customers', '/agents', '/vouchers/receipt', '/vouchers/payment', '/warehouses', '/stock',
            '/grns', '/grns?status=all', '/delivery-notes', '/payroll', '/expenses', '/journal', '/treasury'] as $page) {
            $this->get($page)->assertOk();
        }
        foreach (Container::pluck('id') as $id) {
            $this->get('/containers/'.$id)->assertOk();
        }
        foreach (Grn::pluck('id') as $id) {
            $this->get('/grns/'.$id)->assertOk();
        }
        foreach (GrnDelivery::pluck('id') as $id) {
            $this->get('/delivery-notes/'.$id)->assertOk()->assertSee('Delivery Note');
        }
        foreach (array_keys(\App\Http\Controllers\ReportController::LIST) as $report) {
            $this->get('/reports/'.$report)->assertOk();
        }

        // a second run adds nothing
        $this->artisan('demo:fill', ['slug' => 'acme'])->assertSuccessful();
        $this->assertSame(10, Container::count());
    }
}
