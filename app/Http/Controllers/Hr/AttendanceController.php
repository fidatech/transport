<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\CrudController;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends CrudController
{
    protected string $model = Attendance::class;

    protected string $route = 'attendance';

    protected string $permission = 'hr';

    protected string $title = 'Attendance of the month';

    protected string $singular = 'Attendance';

    protected string $icon = 'calendar-check';

    protected array $search = ['month'];

    protected array $with = ['employee.branch'];

    protected string $orderBy = 'id';

    protected string $orderDirection = 'desc';

    private function employees()
    {
        return Employee::where('is_active', true)->when(! can_oversee(), fn ($q) => $q->where('branch_id', current_branch()->id))->orderBy('name')->get();
    }

    protected function query(Request $request): Builder
    {
        return Attendance::query()->whereIn('employee_id', $this->employees()->pluck('id'));
    }

    protected function fields(?Model $record): array
    {
        return [
            ['name' => 'employee_id', 'label' => 'Employee', 'type' => 'select', 'options' => $this->employees()->mapWithKeys(fn (Employee $e) => [$e->id => $e->name.' · '.$e->code])->all(), 'rules' => ['required', Rule::in($this->employees()->pluck('id')->all())], 'search' => true],
            ['name' => 'month', 'label' => 'Month (year-month)', 'default' => substr(today_iso(), 0, 7), 'rules' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/', Rule::unique('attendances')->where('employee_id', request('employee_id'))->ignore($record?->id)], 'help' => 'Like 2026-11. One line for each employee and month.'],
            ['name' => 'days_present', 'label' => 'Days present', 'type' => 'number', 'default' => 26, 'col' => 4, 'rules' => ['required', 'integer', 'min:0', 'max:31']],
            ['name' => 'days_leave', 'label' => 'Days of paid leave', 'type' => 'number', 'default' => 0, 'col' => 4, 'rules' => ['required', 'integer', 'min:0', 'max:31']],
            ['name' => 'days_absent', 'label' => 'Days absent (not paid)', 'type' => 'number', 'default' => 0, 'col' => 4, 'rules' => ['required', 'integer', 'min:0', 'max:31'], 'help' => 'One thirtieth of the salary is taken off for each.'],
            ['name' => 'note', 'label' => 'Details', 'col' => 12, 'rules' => ['nullable', 'string', 'max:255']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Month' => fn (Attendance $a) => $a->month,
            'Employee' => fn (Attendance $a) => $a->employee->name,
            'Branch' => fn (Attendance $a) => $a->employee->branch->name,
            'Days present' => fn (Attendance $a) => $a->days_present,
            'Days of paid leave' => fn (Attendance $a) => $a->days_leave,
            'Days absent (not paid)' => fn (Attendance $a) => $a->days_absent,
        ];
    }
}
