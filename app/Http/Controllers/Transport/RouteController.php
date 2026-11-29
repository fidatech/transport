<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\CrudController;
use App\Models\TransportRoute;
use Illuminate\Database\Eloquent\Model;

class RouteController extends CrudController
{
    protected string $model = TransportRoute::class;

    protected string $route = 'routes';

    protected string $permission = 'setup';

    protected string $title = 'Shipping Routes';

    protected string $singular = 'Route';

    protected string $icon = 'route';

    protected array $search = ['from', 'to', 'via'];

    protected string $orderBy = 'from';

    protected function fields(?Model $record): array
    {
        return [
            ['name' => 'from', 'label' => 'From', 'col' => 4, 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'to', 'label' => 'To', 'col' => 4, 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'via', 'label' => 'Via', 'col' => 4, 'rules' => ['nullable', 'string', 'max:120'], 'help' => 'The border crossing, for example Torkham'],
        ];
    }

    protected function columns(): array
    {
        return [
            'From' => fn (TransportRoute $r) => $r->from,
            'To' => fn (TransportRoute $r) => $r->to,
            'Via' => fn (TransportRoute $r) => $r->via,
        ];
    }
}
