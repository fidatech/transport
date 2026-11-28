<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\CrudController;
use App\Models\Party;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartyController extends CrudController
{
    protected string $model = Party::class;

    protected string $route = 'parties';

    protected string $permission = 'setup';

    protected string $title = 'Consignees & Notify Parties';

    protected string $singular = 'Party';

    protected string $icon = 'id-card';

    protected array $search = ['name', 'phone', 'tax_no'];

    protected function query(Request $request): Builder
    {
        return Party::query()->when($request->query('kind'), fn ($q, $kind) => $q->where('kind', $kind));
    }

    protected function filters(Request $request): array
    {
        return [['name' => 'kind', 'label' => 'Kind', 'options' => ['' => __('All')] + array_map(fn (string $t) => __($t), Party::KINDS), 'value' => $request->query('kind', '')]];
    }

    protected function fields(?Model $record): array
    {
        return [
            ['name' => 'kind', 'label' => 'Kind', 'type' => 'select', 'col' => 4, 'default' => request('kind', 'consignee'), 'options' => array_map(fn (string $t) => __($t), Party::KINDS), 'rules' => ['required', Rule::in(array_keys(Party::KINDS))]],
            ['name' => 'name', 'label' => 'Name', 'col' => 8, 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'address', 'label' => 'Address', 'col' => 12, 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 3, 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'fax', 'label' => 'Fax', 'col' => 3, 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'postal_code', 'label' => 'Postal code', 'col' => 2, 'rules' => ['nullable', 'string', 'max:30']],
            ['name' => 'tax_no', 'label' => 'Tax number (NTN)', 'col' => 2, 'rules' => ['nullable', 'string', 'max:60']],
            ['name' => 'national_id', 'label' => 'National ID', 'col' => 2, 'rules' => ['nullable', 'string', 'max:60']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Kind' => fn (Party $p) => __(Party::KINDS[$p->kind] ?? $p->kind),
            'Name' => fn (Party $p) => $p->name,
            'Address' => fn (Party $p) => $p->address,
            'Phone' => fn (Party $p) => $p->phone,
            'Tax number (NTN)' => fn (Party $p) => $p->tax_no,
        ];
    }
}
