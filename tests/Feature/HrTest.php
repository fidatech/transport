<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Designation;
use App\Models\Distribution;
use App\Models\Employee;
use App\Models\Payroll as PayrollPaper;
use App\Models\Shareholder;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Services\Payroll;
use App\Support\Num;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrTest extends TestCase
{
    use RefreshDatabase;

    private Branch $main;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sarafi();
        $this->main = Branch::main();
        $this->openingCash($this->main, 'USD', '10000');
    }

    public function test_salary_tax_follows_the_law_in_force_on_the_day(): void
    {
        // the law of 11 July 2026
        $this->assertSame('0.00', Payroll::tax('10000', '2026-11-13'));
        $this->assertSame('2000.00', Payroll::tax('30000', '2026-11-13'));
        $this->assertSame('9000.00', Payroll::tax('100000', '2026-11-13'));
        $this->assertSame('16500.00', Payroll::tax('150000', '2026-11-13'));
        // the law before it
        $this->assertSame('0.00', Payroll::tax('5000', '2026-07-10'));
        $this->assertSame('100.00', Payroll::tax('10000', '2026-07-10'));
        $this->assertSame('1900.00', Payroll::tax('30000', '2026-07-10'));
        $this->assertSame('18900.00', Payroll::tax('150000', '2026-07-10'));
    }

    public function test_employees_attendance_and_the_salaries_of_a_month(): void
    {
        $this->owner();
        $cashier = Designation::where('name', 'Cashier')->firstOrFail();
        $ceo = Designation::where('name', 'Chief executive officer')->firstOrFail();

        $this->get('/employees/create')->assertOk();
        $this->post('/employees', ['name' => 'Jawid Cashier', 'branch_id' => $this->main->id, 'designation_id' => $cashier->id, 'salary' => '400', 'is_active' => '1'])->assertRedirect();
        $this->post('/employees', ['name' => 'Naser Chief', 'branch_id' => $this->main->id, 'designation_id' => $ceo->id, 'salary' => '2000', 'is_active' => '1'])->assertRedirect();
        $jawid = Employee::where('name', 'Jawid Cashier')->firstOrFail();
        $this->assertSame('E-000001', $jawid->code);

        // three days absent: a tenth of the salary is taken off
        $this->post('/attendance', ['employee_id' => $jawid->id, 'month' => '2026-11', 'days_present' => '23', 'days_leave' => '0', 'days_absent' => '3'])->assertRedirect();
        $this->post('/attendance', ['employee_id' => $jawid->id, 'month' => '2026-11', 'days_present' => '23', 'days_leave' => '0', 'days_absent' => '3'])->assertSessionHasErrors('month');
        $this->assertSame(1, Attendance::count());
        $this->post('/leaves', ['employee_id' => $jawid->id, 'kind' => 'sick', 'from_date' => '2026-11-03', 'to_date' => '2026-11-05'])->assertRedirect();
        $this->assertSame(3, (int) \App\Models\Leave::firstOrFail()->days);

        $this->get('/payroll/0')->assertOk()->assertSee('Jawid Cashier')->assertSee('360.00');
        $cash = Accounts::cash($this->main, \App\Models\Currency::base());
        $this->post('/payroll', ['month' => '2026-11', 'paid_account_id' => $cash->id])->assertSessionMissing('danger');
        $payroll = PayrollPaper::firstOrFail();
        // the tax law is in afghanis (1 USD = 70): 360 USD is 25,200 AFN and pays 1,520 AFN (21.71 USD);
        // 2,000 USD is 140,000 AFN and pays 15,000 AFN (214.29 USD)
        $this->assertSame('2360.00', $payroll->gross);
        $this->assertSame('236.00', $payroll->tax);
        $this->assertSame('2124.00', $payroll->net);
        $this->assertSame('7876.00', Num::money(Ledger::balance($cash)));
        $this->assertSame('-236.00', Num::money(Ledger::balance(Accounts::open($this->main, 'salary_tax', 'tax_payable', 'Salary tax payable'))));
        $income = \App\Services\Transport\Reports::incomeStatement([$this->main->id], '2026-11-01', today_iso());
        $this->assertSame('2360.00', collect($income['office'])->firstWhere('label', 'Salaries and staff')['amount']);

        $this->post('/payroll', ['month' => '2026-11', 'paid_account_id' => $cash->id])->assertSessionHas('danger');
        $this->get('/payroll/'.$payroll->id.'?print=1')->assertOk()->assertSee('Naser Chief');
        $this->get('/payroll')->assertOk()->assertSee($payroll->number);
        $this->get('/payslips?month=2026-11')->assertOk()->assertSee('Jawid Cashier')->assertSee('338.29');
        $this->get('/payslips/'.$payroll->lines()->firstOrFail()->id)->assertOk()->assertSee('Payslip')->assertSee('Jawid Cashier');
        $this->delete('/payroll/'.$payroll->id)->assertRedirect();
        $this->assertSame('10000.00', Num::money(Ledger::balance($cash)));
    }

    public function test_profit_is_paid_to_partners_by_their_shares(): void
    {
        $this->owner();
        Shareholder::create(['name' => 'Haji Rahim', 'share_percent' => '60', 'is_active' => true]);
        Shareholder::create(['name' => 'Haji Karim', 'share_percent' => '40', 'is_active' => true]);
        $cash = Accounts::cash($this->main, \App\Models\Currency::base());

        $this->get('/distributions/create')->assertOk();
        $this->post('/distributions', ['amount' => '1001', 'paid_account_id' => $cash->id])->assertSessionMissing('danger');
        $shares = Distribution::firstOrFail()->shares;
        $this->assertSame(['600.60', '400.40'], array_column($shares, 'amount'));
        $this->assertSame('8999.00', Num::money(Ledger::balance($cash)));
        $this->get('/distributions')->assertOk()->assertSee('Haji Karim');

        $this->userWith(['customers.view']);
        $this->get('/employees')->assertForbidden();
    }
}
