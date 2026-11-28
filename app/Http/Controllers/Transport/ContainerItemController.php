<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Container;
use App\Models\ContainerItem;
use App\Services\Transport\Cargo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** The goods of the customers in a container. */
class ContainerItemController extends Controller
{
    private function rules(): array
    {
        return [
            'customer_id' => ['required', Rule::exists('customers', 'id')->where('is_active', true)],
            'mark' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:255'],
            'hs_code' => ['nullable', 'string', 'max:20'],
            'cartons' => ['required', 'integer', 'min:0', 'max:1000000'],
            'pieces' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'cbm' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'basis' => ['required', Rule::in(array_keys(ContainerItem::BASES))],
            'rate' => ['required', 'numeric', 'min:0'],
            'currency_id' => ['required', Rule::exists('currencies', 'id')->where('is_active', true)],
            'exchange_rate' => ['nullable', 'numeric', 'gt:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'goods_value' => ['nullable', 'numeric', 'min:0'],
            'sample_taken' => ['nullable', 'boolean'],
            'sample_note' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    private function data(Request $request): array
    {
        $data = $request->validate($this->rules());
        foreach (['pieces' => 0, 'cbm' => 0, 'weight' => 0, 'discount' => 0, 'goods_value' => 0] as $key => $zero) {
            $data[$key] = $data[$key] ?? $zero;
        }
        $data['sample_taken'] = $request->boolean('sample_taken');

        return $data;
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $container = $this->container($request);
        Cargo::addItem($container, $this->data($request));

        return redirect()->route('containers.show', ['id' => $container->id])->withFragment('goods')->with('success', __('Goods added and charged to the customer.'));
    }

    public function update(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $container = $this->container($request);
        Cargo::updateItem($container->items()->findOrFail($request->route('item')), $this->data($request));

        return redirect()->route('containers.show', ['id' => $container->id])->withFragment('goods')->with('success', __('Goods line saved and charged again.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $container = $this->container($request);
        Cargo::deleteItem($container->items()->findOrFail($request->route('item')));

        return redirect()->route('containers.show', ['id' => $container->id])->withFragment('goods')->with('success', __('Goods line deleted; its charge is taken back.'));
    }

    private function container(Request $request): Container
    {
        return Container::where('branch_id', current_branch()?->id)->findOrFail($request->route('id'));
    }
}
