<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\CrudController;
use App\Models\Port;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PortController extends CrudController
{
    protected string $model = Port::class;

    protected string $route = 'ports';

    protected string $permission = 'setup';

    protected string $title = 'Ports & Border Crossings';

    protected string $singular = 'Port';

    protected string $icon = 'anchor';

    protected array $search = ['name', 'country'];

    protected function fields(?Model $record): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'country', 'label' => 'Country', 'col' => 3, 'rules' => ['nullable', 'string', 'max:80']],
            ['name' => 'kind', 'label' => 'Kind', 'type' => 'select', 'col' => 3, 'default' => 'sea', 'options' => array_map(fn (string $t) => __($t), Port::KINDS), 'rules' => ['required', Rule::in(array_keys(Port::KINDS))]],
        ];
    }

    protected function columns(): array
    {
        return [
            'Name' => fn (Port $p) => $p->name,
            'Country' => fn (Port $p) => $p->country,
            'Kind' => fn (Port $p) => __(Port::KINDS[$p->kind] ?? $p->kind),
        ];
    }
}
