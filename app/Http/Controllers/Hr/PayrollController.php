<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\PaperController;
use App\Models\Account;
use App\Models\Payroll as PayrollPaper;
use App\Models\TaxBracket;
use App\Services\Accounts;
use App\Services\Payroll;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PayrollController extends PaperController
{
    protected string $route = 'payroll';

    protected string $permission = 'hr';

    protected string $title = 'Salaries';

    protected string $singular = 'Salaries of a month';

    protected string $icon = 'money-check-dollar';

    protected ?string $hint = 'Absent days come from the attendance of the month. Salary tax is held back by the law in force.';

    protected function rows(Request $request): LengthAwarePaginator
    {
        return PayrollPaper::with(['paidAccount.currency', 'creator'])->where('branch_id', viewed_branch()?->id)->orderByDesc('id')->paginate(per_page(25))->withQueryString();
    }

    protected function columns(): array
    {
        return [
            'Number' => fn (PayrollPaper $p) => new \Illuminate\Support\HtmlString('<a href="'.e(route('payroll.show', ['id' => $p->id])).'">'.e($p->number).'</a>'),
            'Month' => fn (PayrollPaper $p) => $p->month,
            'Date' => fn (PayrollPaper $p) => fmt_date($p->date),
            'Salaries' => fn (PayrollPaper $p) => money($p->gross),
            'Salary tax' => fn (PayrollPaper $p) => money($p->tax),
            'Paid' => fn (PayrollPaper $p) => money($p->net),
            'Paid from' => fn (PayrollPaper $p) => $p->paidAccount->label(),
            'User' => fn (PayrollPaper $p) => $p->creator?->name,
        ];
    }

    protected function fields(): array
    {
        $accounts = Accounts::money(current_branch());

        return [
            ['name' => 'month', 'label' => 'Month (year-month)', 'default' => substr(today_iso(), 0, 7), 'rules' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'], 'help' => 'Like 2026-11.'],
            ['name' => 'paid_account_id', 'label' => 'Paid from', 'type' => 'select', 'options' => $accounts->mapWithKeys(fn (Account $a) => [$a->id => $a->label().' ('.$a->currency->code.')'])->all(), 'rules' => ['required', Rule::in($accounts->pluck('id')->all())]],
        ];
    }

    protected function record(array $data, Request $request): string
    {
        $payroll = Payroll::run(current_branch(), $data['month'], Account::with('currency')->findOrFail($data['paid_account_id']));

        return __(':number saved.', ['number' => $payroll->number]);
    }

    protected function find(int $id): Model
    {
        return PayrollPaper::where('branch_id', current_branch()->id)->findOrFail($id);
    }

    protected function cancel(Model $paper, ?string $reason): void
    {
        Payroll::cancel($paper, $reason);
    }

    /** The pay sheet of a month, or (id 0) what this month would be, with the tax table in force. */
    public function show(Request $request): View
    {
        Gate::authorize('hr.view');
        $id = (int) $request->route('id');
        $payroll = $id ? PayrollPaper::with('lines.employee.designation')->where('branch_id', viewed_branch()?->id)->findOrFail($id) : null;
        $law = TaxBracket::whereDate('effective_from', '<=', today_iso())->max('effective_from');

        return view($request->boolean('print') ? 'hr.payroll-print' : 'hr.payroll', [
            'payroll' => $payroll,
            'lines' => $payroll ? $payroll->lines->map(fn ($l) => ['employee' => $l->employee] + $l->only(['salary', 'days_absent', 'gross', 'tax', 'net']))->all() : Payroll::preview(current_branch(), substr(today_iso(), 0, 7), today_iso()),
            'brackets' => $law ? TaxBracket::whereDate('effective_from', substr((string) $law, 0, 10))->orderBy('from_amount')->get() : collect(),
            'branch' => viewed_branch(),
        ]);
    }

    /** One slip for each employee and month. Without an id: the list; with one: the slip, ready to print. */
    public function payslips(Request $request): View
    {
        Gate::authorize('hr.view');
        $branch = viewed_branch();
        $lines = \App\Models\PayrollLine::with(['employee.designation', 'payroll'])
            ->whereHas('payroll', fn ($q) => $q->where('branch_id', $branch?->id)->whereNull('cancelled_at')->when($request->filled('month'), fn ($w) => $w->where('month', $request->query('month'))));

        if ($id = (int) $request->route('id')) {
            return view('hr.payslip', ['line' => $lines->findOrFail($id), 'branch' => $branch]);
        }

        return view('hr.payslips', ['rows' => $lines->orderByDesc('id')->paginate(per_page(25))->withQueryString(), 'branch' => $branch]);
    }
}
