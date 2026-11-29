@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => __('GRNs')])

@php use App\Models\Grn; @endphp

@section('content')
<x-page-header :title="__('Goods Release Notes (GRN)')" icon="file-export" :subtitle="__('The office issues a GRN; the warehouse manager hands the goods over against it.')">
    <a class="btn btn-outline-soft" href="{{ route('dns.index') }}"><x-icon name="truck" class="me-1" /> {{ __('Delivery Notes (DN)') }}</a>
    <a class="btn btn-outline-soft" href="{{ route('stock.index') }}"><x-icon name="boxes-stacked" class="me-1" /> {{ __('Stock on Hand') }}</a>
    @if ($canIssue)<a class="btn btn-primary" href="{{ route('grns.create') }}"><x-icon name="plus" class="me-1" /> {{ __('New GRN') }}</a>@endif
</x-page-header>

<div class="no-print">@include('transport.grns.flow')</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 no-print">
            <div class="col-12 col-md-3"><label class="form-label small mb-1">{{ __('Search') }}</label><input type="search" class="form-control" name="q" value="{{ $f['q'] ?? '' }}" placeholder="{{ __('GRN number, customer, receiver') }}"></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('Status') }}</label>
                <select class="form-select" name="status" data-plain>
                    <option value="open" @selected($f['status'] === 'open')>{{ __('Open') }}</option>
                    @foreach (Grn::STATUSES as $k => $t)<option value="{{ $k }}" @selected($f['status'] === $k)>{{ __($t) }}</option>@endforeach
                    <option value="all" @selected($f['status'] === 'all')>{{ __('All') }}</option>
                </select></div>
            @if ($warehouses->count() > 1)
                <div class="col-6 col-md-3"><label class="form-label small mb-1">{{ __('Warehouse') }}</label>
                    <select class="form-select" name="warehouse" data-plain><option value="">{{ __('All') }}</option>@foreach ($warehouses as $w)<option value="{{ $w->id }}" @selected((int) ($f['warehouse'] ?? 0) === $w->id)>{{ $w->name }}</option>@endforeach</select></div>
            @endif
            <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
        </form>
        @if ($rows->isEmpty())
            <div class="empty-state"><div class="es-icon"><x-icon name="file-export" /></div><h2 class="h3">{{ __('Nothing here yet') }}</h2></div>
        @else
            <table class="table table-hover w-100">
                <thead><tr><th>{{ __('GRN') }}</th><th>{{ __('Date') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Warehouse') }}</th><th>{{ __('Receiver') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">{{ __('Handed over') }}</th><th class="text-end">{{ __('DNs') }}</th><th>{{ __('Status') }}</th><th class="text-end no-print"></th></tr></thead>
                <tbody>
                    @foreach ($rows as $g)
                        <tr>
                            <td class="text-nowrap"><a class="fw-semibold" href="{{ route('grns.show', ['id' => $g->id]) }}">{{ $g->number }}</a></td>
                            <td class="text-nowrap">{{ fmt_date($g->date) }}</td>
                            <td>{{ $g->customer->label() }}</td>
                            <td>{{ $g->warehouse->name }}</td>
                            <td>{{ $g->receiver_name }}@if ($g->receiver_phone)<div class="small text-muted" dir="ltr">{{ $g->receiver_phone }}</div>@endif</td>
                            <td class="text-end">{{ number_format($g->totalCartons()) }}</td>
                            <td class="text-end">{{ number_format($g->deliveredCartons()) }}</td>
                            <td class="text-end">{{ $g->active_deliveries_count ?: '' }}</td>
                            <td><span class="badge bg-{{ $g->tone() }}-subtle text-{{ $g->tone() }}">{{ $g->statusLabel() }}</span></td>
                            <td class="text-end no-print"><div class="act-group"><x-act kind="view" :href="route('grns.show', ['id' => $g->id])" /></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $rows->links('partials.pagination') }}
        @endif
    </div>
</div>
@endsection
