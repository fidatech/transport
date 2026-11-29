<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\CrudController;
use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaveController extends CrudController
{
    protected string $model = Leave::class;

    protected string $route = 'leaves';

    protected string $permission = 'hr';

    protected string $title = 'Leave Requests';

    protected string $singular = 'Leave';

    protected string $icon = 'calendar-days';

    protected array $search = ['note'];

    protected array $with = ['employee'];

    protected string $orderBy = 'from_date';

    protected string $orderDirection = 'desc';

    private function employees()
    {
        return Employee::where('is_active', true)->when(! can_oversee(), fn ($q) => $q->where('branch_id', current_branch()->id))->orderBy('name')->get();
    }

    protected function query(Request $request): Builder
    {
        return Leave::query()->whereIn('employee_id', $this->employees()->pluck('id'));
    }

    protected function fields(?Model $record): array
    {
        return [
            ['name' => 'employee_id', 'label' => 'Employee', 'type' => 'select', 'options' => $this->employees()->mapWithKeys(fn (Employee $e) => [$e->id => $e->name.' · '.$e->code])->all(), 'rules' => ['required', Rule::in($this->employees()->pluck('id')->all())], 'search' => true],
            ['name' => 'kind', 'label' => 'Kind', 'type' => 'select', 'default' => 'annual', 'options' => array_map(fn ($k) => __($k), config('hr.leave_kinds')), 'rules' => ['required', Rule::in(array_keys(config('hr.leave_kinds')))]],
            ['name' => 'from_date', 'label' => 'From', 'type' => 'date', 'default' => today_iso(), 'rules' => ['required', 'date']],
            ['name' => 'to_date', 'label' => 'To', 'type' => 'date', 'default' => today_iso(), 'rules' => ['required', 'date', 'after_or_equal:from_date']],
            ['name' => 'note', 'label' => 'Details', 'col' => 12, 'rules' => ['nullable', 'string', 'max:255']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Employee' => fn (Leave $l) => $l->employee->name,
            'Kind' => fn (Leave $l) => __(config('hr.leave_kinds')[$l->kind] ?? $l->kind),
            'From' => fn (Leave $l) => fmt_date($l->from_date),
            'To' => fn (Leave $l) => fmt_date($l->to_date),
            'Days' => fn (Leave $l) => $l->days,
            'Details' => fn (Leave $l) => $l->note,
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['days'] = (int) Carbon::parse($data['from_date'])->diffInDays(Carbon::parse($data['to_date'])) + 1;

        return $data;
    }
}
