<?php

namespace App\Services;

use App\Exceptions\UserError;
use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Payroll as PayrollPaper;
use App\Models\PayrollLine;
use App\Models\TaxBracket;
use App\Support\Num;
use Illuminate\Support\Facades\DB;

/** Salaries of a month: days not worked are taken off, salary tax is held back, and the books get the staff cost. */
class Payroll
{
    /** The designations and the tax table a company starts with. Safe to run again; what was changed is kept. */
    public static function seed(): void
    {
        if (! Designation::exists()) {
            $sort = 0;
            foreach (config('hr.designations') as $name => [$local, $level]) {
                Designation::create(['name' => $name, 'name_local' => $local, 'level' => $level, 'sort' => $sort += 10]);
            }
        }
        foreach (config('hr.tax') as $from => $rows) {
            if (! TaxBracket::whereDate('effective_from', $from)->exists()) {
                foreach ($rows as [$above, $percent, $fixed]) {
                    TaxBracket::create(['effective_from' => $from, 'from_amount' => $above, 'percent' => $percent, 'fixed' => $fixed]);
                }
            }
        }
    }

    /** Salary tax of one month's pay, by the law in force on the date. */
    public static function tax(mixed $salary, string $date): string
    {
        $law = TaxBracket::whereDate('effective_from', '<=', $date)->max('effective_from');
        if (! $law) {
            return '0.00';
        }
        $bracket = TaxBracket::whereDate('effective_from', substr((string) $law, 0, 10))->where('from_amount', '<', Num::money($salary))->orderByDesc('from_amount')->first();
        if (! $bracket) {
            return '0.00';
        }

        return Num::money(Num::add($bracket->fixed, Num::div(Num::mul(Num::sub($salary, $bracket->from_amount), $bracket->percent), 100)));
    }

    /**
     * Salaries are kept in USD; the law writes its brackets in AFN. The salary is changed to AFN
     * at the branch's rate, taxed, and the tax changed back. Without an AFN rate no tax is held.
     */
    public static function taxInUsd(Branch $branch, mixed $salary, string $date): string
    {
        $afn = \App\Models\Currency::where('code', 'AFN')->first();
        $rate = $afn ? Rates::current($branch, $afn) : null;
        if (! $rate || ! Num::isPositive($rate)) {
            return '0.00';
        }

        return Num::money(Num::div(self::tax(Num::mul($salary, $rate), $date), $rate));
    }

    /** What each active employee of the branch gets for the month. */
    public static function preview(Branch $branch, string $month, string $date): array
    {
        $attendance = Attendance::where('month', $month)->get()->keyBy('employee_id');
        $lines = [];
        foreach (Employee::with('designation')->where('branch_id', $branch->id)->where('is_active', true)->orderBy('id')->get() as $employee) {
            $absent = min(30, (int) ($attendance[$employee->id]->days_absent ?? 0));
            $gross = Num::money(Num::sub($employee->salary, Num::div(Num::mul($employee->salary, $absent), 30)));
            $tax = self::taxInUsd($branch, $gross, $date);
            $lines[] = ['employee' => $employee, 'salary' => $employee->salary, 'days_absent' => $absent, 'gross' => $gross, 'tax' => $tax, 'net' => Num::money(Num::sub($gross, $tax))];
        }

        return $lines;
    }

    public static function run(Branch $branch, string $month, Account $paid): PayrollPaper
    {
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            throw new UserError(__('Write the month as year and month, like 2026-11.'));
        }
        if (PayrollPaper::where('branch_id', $branch->id)->where('month', $month)->whereNull('cancelled_at')->exists()) {
            throw new UserError(__('The salaries of :month are already paid.', ['month' => $month]));
        }

        return DB::transaction(function () use ($branch, $month, $paid) {
            $lines = self::preview($branch, $month, today_iso());
            if (! $lines) {
                throw new UserError(__('This branch has no active employees.'));
            }
            $gross = Num::sum(array_column($lines, 'gross'));
            $tax = Num::sum(array_column($lines, 'tax'));
            $net = Num::sub($gross, $tax);

            $payroll = PayrollPaper::create(['branch_id' => $branch->id, 'number' => Sequence::next('PR'), 'month' => $month, 'date' => today_iso(), 'paid_account_id' => $paid->id, 'gross' => $gross, 'tax' => $tax, 'net' => $net, 'created_by' => auth()->id()]);
            foreach ($lines as $line) {
                PayrollLine::create(['payroll_id' => $payroll->id, 'employee_id' => $line['employee']->id] + array_diff_key($line, ['employee' => 1]));
            }

            // salaries are counted in USD; paid from another currency, the branch's rate decides how much leaves the account
            $out = $paid->currency->is_base ? $net : Num::money(Num::mul($net, Rates::pick($branch, $paid->currency)));
            Ledger::post($branch, 'payroll', today_iso(), __('Salaries').' '.$month, [
                ['account' => Accounts::expense($branch, AccountCategory::byKey('expense_staff')), 'debit' => $gross],
                ['account' => $paid, 'credit' => $out, 'base' => $net],
                ['account' => Accounts::open($branch, 'salary_tax', 'tax_payable', 'Salary tax payable'), 'credit' => $tax],
            ], $payroll);
            audit('created', $payroll, 'Salaries '.$month.' '.$net);

            return $payroll;
        });
    }

    public static function cancel(PayrollPaper $payroll, ?string $reason = null): void
    {
        if ($payroll->isCancelled()) {
            return;
        }
        DB::transaction(function () use ($payroll, $reason) {
            $payroll->update(['cancelled_at' => now()]);
            Ledger::voidSource($payroll, $reason);
        });
    }
}
