@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => __('Delivery Notes (DN)')])

@section('content')
<x-page-header :title="__('Delivery Notes (DN)')" icon="truck" :subtitle="__('Every hand-over at a warehouse against a GRN: what left, when, to whom and on which vehicle.')">
    <a class="btn btn-outline-soft" href="{{ route('grns.index') }}"><x-icon name="file-export" class="me-1" /> {{ __('GRNs') }}</a>
</x-page-header>

<div class="no-print">@include('transport.grns.flow', ['step' => 2])</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 no-print">
            <div class="col-12 col-md-3"><label class="form-label small mb-1">{{ __('Search') }}</label><input type="search" class="form-control" name="q" value="{{ $f['q'] ?? '' }}" placeholder="{{ __('DN, GRN, customer, vehicle') }}"></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('From') }}</label><x-date name="from" :value="$f['from'] ?? ''" /></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('To') }}</label><x-date name="to" :value="$f['to'] ?? ''" /></div>
            @if ($warehouses->count() > 1)
                <div class="col-6 col-md-3"><label class="form-label small mb-1">{{ __('Warehouse') }}</label>
                    <select class="form-select" name="warehouse" data-plain><option value="">{{ __('All') }}</option>@foreach ($warehouses as $w)<option value="{{ $w->id }}" @selected((int) ($f['warehouse'] ?? 0) === $w->id)>{{ $w->name }}</option>@endforeach</select></div>
            @endif
            <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
        </form>
        @if ($rows->isEmpty())
            <div class="empty-state"><div class="es-icon"><x-icon name="truck" /></div><h2 class="h3">{{ __('Nothing here yet') }}</h2><p class="text-muted">{{ __('A DN is made on a GRN when the warehouse manager hands goods over.') }}</p></div>
        @else
            <table class="table table-hover w-100">
                <thead><tr><th>{{ __('DN') }}</th><th>{{ __('Date') }}</th><th>{{ __('GRN') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Warehouse') }}</th><th class="text-end">{{ __('Cartons') }}</th><th>{{ __('Received by') }}</th><th>{{ __('Vehicle') }}</th><th class="text-end no-print"></th></tr></thead>
                <tbody>
                    @foreach ($rows as $d)
                        <tr class="{{ $d->isCancelled() ? 'dn-cancelled' : '' }}">
                            <td class="text-nowrap"><a class="fw-semibold" href="{{ route('dns.show', ['id' => $d->id]) }}" target="_blank" rel="noopener">{{ $d->label() }}</a>@if ($d->isCancelled())<div class="small text-danger">{{ __('Cancelled') }}</div>@endif</td>
                            <td class="text-nowrap">{{ fmt_date($d->date) }}</td>
                            <td class="text-nowrap"><a href="{{ route('grns.show', ['id' => $d->grn_id]) }}">{{ $d->grn->number }}</a></td>
                            <td>{{ $d->grn->customer->label() }}</td>
                            <td>{{ $d->grn->warehouse->name }}</td>
                            <td class="text-end fw-semibold">{{ number_format($d->cartons()) }}</td>
                            <td>{{ $d->received_by }}@if ($d->driver_name)<div class="small text-muted">{{ __('Driver') }}: {{ $d->driver_name }}</div>@endif</td>
                            <td dir="ltr">{{ $d->vehicle }}</td>
                            <td class="text-end no-print"><a class="btn btn-sm btn-outline-soft" href="{{ route('dns.show', ['id' => $d->id]) }}" target="_blank" rel="noopener"><x-icon name="print" /> {{ __('Print') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $rows->links('partials.pagination') }}
        @endif
    </div>
</div>
@endsection
