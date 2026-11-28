@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => __('Warehouse Stock')])

@section('content')
<x-page-header :title="__('Warehouse Stock')" icon="boxes-stacked" :subtitle="__('Goods in the warehouses now, customer by customer.')">
    @can('grn.manage')<a class="btn btn-primary" href="{{ route('grns.create') }}"><x-icon name="file-export" class="me-1" /> {{ __('New GRN') }}</a>@endcan
</x-page-header>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 no-print">
            <div class="col-6 col-md-3"><label class="form-label small mb-1">{{ __('Warehouse') }}</label><select class="form-select" name="warehouse" data-plain><option value="">{{ __('All') }}</option>@foreach ($warehouses as $w)<option value="{{ $w->id }}" @selected((int) ($filters['warehouse'] ?? 0) === $w->id)>{{ $w->name }}</option>@endforeach</select></div>
            <div class="col-6 col-md-4"><label class="form-label small mb-1">{{ __('Customer') }}</label><select class="form-select" name="customer" data-search><option value="">{{ __('All') }}</option>@foreach ($customers as $c)<option value="{{ $c->id }}" @selected((int) ($filters['customer'] ?? 0) === $c->id)>{{ $c->label() }}</option>@endforeach</select></div>
            <div class="col-12 col-md-3"><label class="form-label small mb-1">{{ __('Search') }}</label><input type="search" class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Goods or mark') }}"></div>
            <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
        </form>
        @if ($items->isEmpty())
            <div class="empty-state"><div class="es-icon"><x-icon name="boxes-stacked" /></div><h2 class="h3">{{ __('The warehouses are empty.') }}</h2><p>{{ __('Goods come into a warehouse when their container is unloaded.') }}</p></div>
        @else
            <table class="table table-hover w-100">
                <thead><tr><th>{{ __('Warehouse') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Container') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">{{ __('Handed over') }}</th><th class="text-end">{{ __('In stock') }}</th><th class="text-end">{{ __('On open GRNs') }}</th><th class="text-end">{{ __('Days stored') }}</th></tr></thead>
                <tbody>
                    @foreach ($items as $i)
                        <tr>
                            <td>{{ $i->warehouse->name }}</td>
                            <td><a href="{{ route('customers.show', ['id' => $i->customer_id]) }}">{{ $i->customer->label() }}</a></td>
                            <td><a href="{{ route('containers.show', ['id' => $i->container_id]) }}">{{ $i->container->code }}</a></td>
                            <td>{{ $i->mark }}</td><td>{{ $i->description }}</td>
                            <td class="text-end">{{ number_format($i->cartons) }}</td>
                            <td class="text-end">{{ number_format($i->cartons_delivered) }}</td>
                            <td class="text-end fw-semibold">{{ number_format($i->inStock()) }}</td>
                            <td class="text-end">{{ number_format($i->reserved()) }}</td>
                            <td class="text-end">{{ $i->container->unloaded_date ? (int) $i->container->unloaded_date->diffInDays(today()) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="fw-bold"><td colspan="5">{{ __('Total') }}</td><td class="text-end">{{ number_format($items->sum('cartons')) }}</td><td class="text-end">{{ number_format($items->sum('cartons_delivered')) }}</td><td class="text-end">{{ number_format($items->sum(fn ($i) => $i->inStock())) }}</td><td colspan="2"></td></tr></tfoot>
            </table>
        @endif
    </div>
</div>
@endsection
