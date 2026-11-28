<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\CrudController;
use App\Models\Employee;
use App\Models\Branch;
use App\Models\Designation;
use App\Services\Sequence;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends CrudController
{
    protected string $model = Employee::class;

    protected string $route = 'employees';

    protected string $permission = 'hr';

    protected string $title = 'Employees';

    protected string $singular = 'Employee';

    protected string $icon = 'user-tie';

    protected array $search = ['name', 'father_name', 'code', 'phone'];

    protected array $with = ['branch', 'designation'];

    protected string $orderBy = 'id';

    protected function query(Request $request): Builder
    {
        // people of the main branch who oversee see everyone; a branch sees its own
        return Employee::query()->when(! can_oversee(), fn ($q) => $q->where('branch_id', current_branch()->id));
    }

    protected function fields(?Model $record): array
    {
        $branches = can_oversee() ? Branch::withBooks()->orderBy('id')->pluck('name', 'id')->all() : [current_branch()->id => current_branch()->name];

        return [
            ['name' => 'name', 'label' => 'Full name', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'father_name', 'label' => "Father's name", 'rules' => ['nullable', 'string', 'max:150']],
            ['name' => 'branch_id', 'label' => 'Branch', 'type' => 'select', 'default' => current_branch()->id, 'options' => $branches, 'rules' => ['required', Rule::in(array_keys($branches))]],
            ['name' => 'designation_id', 'label' => 'Designation', 'type' => 'select', 'options' => Designation::orderBy('sort')->get()->mapWithKeys(fn (Designation $d) => [$d->id => $d->label()])->all(), 'rules' => ['required', Rule::exists('designations', 'id')], 'quick' => ['hr', 'Designation', 'designations.create']],
            ['name' => 'salary', 'label' => 'Salary of a month (USD)', 'type' => 'decimal', 'default' => '0', 'rules' => ['required', 'numeric', 'min:0']],
            ['name' => 'hired_on', 'label' => 'Hired on', 'type' => 'date', 'rules' => ['nullable', 'date']],
            ['name' => 'phone', 'label' => 'Phone', 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'id_number', 'label' => 'Identity card number', 'rules' => ['nullable', 'string', 'max:60']],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true, 'rules' => ['boolean']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Code' => fn (Employee $e) => $e->code,
            'Full name' => fn (Employee $e) => $e->name,
            'Designation' => fn (Employee $e) => $e->designation->label(),
            'Branch' => fn (Employee $e) => $e->branch->name,
            'Salary of a month (USD)' => fn (Employee $e) => money($e->salary),
            'Hired on' => fn (Employee $e) => fmt_date($e->hired_on),
            'Active' => fn (Employee $e) => $e->is_active ? __('Yes') : __('No'),
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        if (! $record) {
            $data['code'] = Sequence::next('E');
        }

        return $data;
    }

    protected function deleteProblem(Model $record): ?string
    {
        return \App\Models\PayrollLine::where('employee_id', $record->id)->exists() ? __('This employee was paid a salary. Mark him as not active instead.') : null;
    }
}
