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

        // every voucher opens WhatsApp with its message, to the number of its customer or agent
        $this->assertSame('93799112340', \App\Support\WhatsApp::number('0799 112 340'));
        $this->assertSame('971504182290', \App\Support\WhatsApp::number('+971 50 418 2290'));
        $this->assertNull(\App\Support\WhatsApp::number(''));
        $receipt = \App\Models\Voucher::where('kind', 'receipt')->where('party_type', 'customer')->first();
        $this->get('/vouchers/receipt/'.$receipt->id)->assertOk()->assertSee('/whatsapp', false);
        $this->get('/vouchers/receipt')->assertOk()->assertSee('act-whatsapp', false);
        $go = $this->get('/vouchers/receipt/'.$receipt->id.'/whatsapp')->assertRedirect();
        $url = $go->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/'.\App\Support\WhatsApp::number($receipt->party()->whatsapp).'?text=', $url);
        $text = rawurldecode(substr($url, strpos($url, '?text=') + 6));
        $this->assertStringContainsString('د جمع مسج', $text);
        $this->assertStringContainsString($receipt->party()->name, $text);
        $this->assertStringContainsString(number_format((float) $receipt->party_amount, 2), $text);
        $this->assertStringContainsString('ستاسو موجوده حساب ده', $text);
        // above zero: in his favour, جمع, green; below zero: he owes, بنام, red
        $this->assertSame('🔴 *-25,000* افغانی بنام', \App\Support\WhatsApp::balanceLine('25000', 'AFN'));
        $this->assertSame('🟢 *4,300* ډالر جمع', \App\Support\WhatsApp::balanceLine('-4300', 'USD'));
        $this->assertSame('🟢 *1,250.50* ډالر جمع', \App\Support\WhatsApp::balanceLine('-1250.50', 'USD'));
        $this->assertSame('⚪ *0* ډالر صاف', \App\Support\WhatsApp::balanceLine('0', 'USD'));
        $payment = \App\Models\Voucher::where('kind', 'payment')->where('party_type', 'agent')->first();
        $text = rawurldecode(substr($u = $this->get('/vouchers/payment/'.$payment->id.'/whatsapp')->headers->get('Location'), strpos($u, '?text=') + 6));
        $this->assertStringContainsString('د بنام مسج', $text);

        // a second run adds nothing
        $this->artisan('demo:fill', ['slug' => 'acme'])->assertSuccessful();
        $this->assertSame(10, Container::count());
    }
}
