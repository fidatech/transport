<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\CrudController;
use App\Models\Agent;
use App\Models\Container;
use App\Models\ContainerExpense;
use App\Models\Currency;
use App\Models\Voucher;
use App\Services\Sequence;
use App\Services\Transport\Money;
use App\Support\Num;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgentController extends CrudController
{
    protected string $model = Agent::class;

    protected string $route = 'agents';

    protected string $permission = 'agents';

    protected string $title = 'Agents';

    protected string $singular = 'Agent';

    protected string $icon = 'handshake';

    protected array $search = ['name', 'code', 'company', 'city', 'country', 'phone'];

    protected function fields(?Model $record): array
    {
        $currencies = Currency::active()->orderBy('sort')->pluck('code', 'id')->all();

        return [
            ['name' => 'name', 'label' => 'Agent name', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'company', 'label' => 'Company', 'rules' => ['nullable', 'string', 'max:150']],
            ['name' => 'kind', 'label' => 'Kind of agent', 'type' => 'select', 'col' => 4, 'default' => 'loading',
                'options' => array_map(fn (string $t) => __($t), Agent::KINDS), 'rules' => ['required', Rule::in(array_keys(Agent::KINDS))]],
            ['name' => 'country', 'label' => 'Country', 'col' => 4, 'rules' => ['nullable', 'string', 'max:80']],
            ['name' => 'city', 'label' => 'City', 'col' => 4, 'rules' => ['nullable', 'string', 'max:80']],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 4, 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'whatsapp', 'label' => 'WhatsApp', 'col' => 4, 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'currency_id', 'label' => 'Usual currency', 'type' => 'select', 'col' => 4, 'default' => Currency::base()->id, 'options' => $currencies, 'rules' => ['required', Rule::in(array_keys($currencies))]],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 4, 'default' => true],
            ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'col' => 12, 'rules' => ['nullable', 'string', 'max:2000']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Code' => fn (Agent $a) => $a->code,
            'Agent name' => fn (Agent $a) => $a->name.($a->company ? ' · '.$a->company : ''),
            'Kind of agent' => fn (Agent $a) => __(Agent::KINDS[$a->kind] ?? $a->kind),
            'City' => fn (Agent $a) => trim($a->city.($a->country ? ', '.$a->country : ''), ', '),
            'Phone' => fn (Agent $a) => $a->phone,
            'Balance (USD)' => function (Agent $a) {
                $b = Money::balance('agent', $a->id)['base'];

                return Num::isZero($b) ? '—' : money(Num::abs($b), 'USD').' '.(Num::isNegative($b) ? __('we owe') : __('he owes'));
            },
        ];
    }

    protected function rowLinks(Model $record): array
    {
        return [['label' => __('View'), 'url' => route('agents.show', ['id' => $record->id]), 'icon' => 'eye']];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        if (! $record) {
            $data['code'] = Sequence::next('AG');
        }

        return $data;
    }

    protected function deleteProblem(Model $record): ?string
    {
        return ContainerExpense::where('agent_id', $record->id)->exists() || Voucher::where('party_type', 'agent')->where('party_id', $record->id)->exists() || Container::where('agent_id', $record->id)->exists()
            ? __('This agent already has containers or money. Switch him off instead.') : null;
    }

    public function show(Request $request): View
    {
        Gate::authorize('agents.view');
        $agent = Agent::with('currency')->findOrFail($request->route('id'));

        return view('transport.agents.show', [
            'agent' => $agent,
            'balance' => Money::balance('agent', $agent->id),
            'expenses' => ContainerExpense::with(['container', 'category', 'currency'])->where('agent_id', $agent->id)->latest('id')->limit(100)->get(),
            'vouchers' => Voucher::with(['moneyAccount', 'currency'])->where('party_type', 'agent')->where('party_id', $agent->id)->latest('id')->limit(50)->get(),
            'containers' => Container::where('agent_id', $agent->id)->latest('id')->limit(30)->get(),
        ]);
    }
}
