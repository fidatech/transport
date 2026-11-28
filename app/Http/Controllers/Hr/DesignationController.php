<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\CrudController;
use App\Models\Designation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DesignationController extends CrudController
{
    protected string $model = Designation::class;

    protected string $route = 'designations';

    protected string $permission = 'hr';

    protected string $title = 'Designations';

    protected string $singular = 'Designation';

    protected string $icon = 'id-badge';

    protected array $search = ['name', 'name_local'];

    protected string $orderBy = 'sort';

    protected function fields(?Model $record): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'name_local', 'label' => 'Name in Dari or Pashto', 'rules' => ['nullable', 'string', 'max:150']],
            ['name' => 'level', 'label' => 'Place in the organisation chart', 'type' => 'select', 'default' => 3, 'options' => array_map(fn ($l) => __($l), Designation::LEVELS), 'rules' => ['required', Rule::in(array_keys(Designation::LEVELS))]],
            ['name' => 'sort', 'label' => 'Order', 'type' => 'number', 'default' => 100, 'rules' => ['required', 'integer', 'min:0']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Name' => fn (Designation $d) => $d->label(),
            'Place in the organisation chart' => fn (Designation $d) => __(Designation::LEVELS[$d->level] ?? ''),
        ];
    }

    protected function deleteProblem(Model $record): ?string
    {
        return \App\Models\Employee::where('designation_id', $record->id)->exists() ? __('Employees have this designation.') : null;
    }
}
