@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => __('Containers')])

@php use App\Models\Container; use App\Support\Num; @endphp

@section('content')
<x-page-header :title="__('Containers')" icon="truck" :subtitle="viewed_branch()?->name">
    <a class="btn btn-outline-soft" href="{{ route('tracking.index') }}"><x-icon name="table-columns" class="me-1" /> {{ __('Shipment Tracking') }}</a>
    @if ($canManage)
        <a class="btn btn-primary" href="{{ route('containers.create') }}"><x-icon name="plus" class="me-1" /> {{ __('New Container') }}</a>
    @endif
</x-page-header>

<div class="d-flex flex-wrap gap-2 mb-3 no-print">
    <a class="btn btn-sm {{ empty($f['status']) ? 'btn-primary' : 'btn-light' }}" href="{{ route('containers.index', array_diff_key(request()->query(), ['status' => 1, 'page' => 1])) }}">{{ __('All') }} <span class="opacity-75">{{ $counts->sum() }}</span></a>
    @foreach (Container::STATUSES as $key => $label)
        <a class="btn btn-sm {{ ($f['status'] ?? '') === $key ? 'btn-primary' : 'btn-light' }}" href="{{ route('containers.index', ['status' => $key] + array_diff_key(request()->query(), ['page' => 1])) }}">{{ __($label) }} <span class="opacity-75">{{ $counts[$key] ?? 0 }}</span></a>
    @endforeach
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 no-print">
            @if (! empty($f['status']))<input type="hidden" name="status" value="{{ $f['status'] }}">@endif
            <div class="col-12 col-md-3"><label class="form-label small mb-1">{{ __('Search') }}</label><input type="search" class="form-control" name="q" value="{{ $f['q'] ?? '' }}" placeholder="{{ __('Code, container no., B/L, seal') }}"></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('From country') }}</label>
                <select class="form-select" name="origin" data-plain><option value="">{{ __('All') }}</option>@foreach (Container::COUNTRIES as $country)<option value="{{ $country }}" @selected(($f['origin'] ?? '') === $country)>{{ __($country) }}</option>@endforeach</select></div>
            <div class="col-6 col-md-3"><label class="form-label small mb-1">{{ __('Customer') }}</label>
                <select class="form-select" name="customer" data-search><option value="">{{ __('All') }}</option>@foreach ($customers as $c)<option value="{{ $c->id }}" @selected((int) ($f['customer'] ?? 0) === $c->id)>{{ $c->label() }}</option>@endforeach</select></div>
            @include('partials.date-filter', ['from' => $f['from'] ?? null, 'to' => $f['to'] ?? null])
            <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
        </form>

        @if ($rows->isEmpty())
            <div class="empty-state">
                <div class="es-icon"><x-icon name="truck" /></div>
                <h2 class="h3">{{ __('Nothing here yet') }}</h2>
                @if ($canManage)<p>{{ __('Press "New Container" to open the first one.') }}</p>@endif
            </div>
        @else
            <table class="table table-hover w-100">
                <thead><tr>
                    <th>{{ __('Container') }}</th><th>{{ __('Type') }}</th><th>{{ __('From') }}</th><th>{{ __('Status') }}</th><th>{{ __('ETA') }}</th>
                    <th class="text-end">{{ __('Lines') }}</th><th class="text-end">CBM</th><th class="text-end">{{ __('Income') }}</th><th class="text-end">{{ __('Expenses') }}</th><th class="text-end">{{ __('Profit') }}</th>
                </tr></thead>
                <tbody>
                    @foreach ($rows as $c)
                        @php $profit = Num::sub($c->income ?? 0, $c->cost ?? 0); @endphp
                        <tr>
                            <td><a href="{{ route('containers.show', ['id' => $c->id]) }}" class="fw-semibold">{{ $c->code }}</a><div class="small text-muted" dir="ltr">{{ $c->number }}@if ($c->bl_number) · B/L {{ $c->bl_number }}@endif</div></td>
                            <td class="text-nowrap">{{ $c->size }} · {{ __($c->type === 'full' ? 'Full' : 'Shared') }}</td>
                            <td>{{ trim(($c->origin_city ? $c->origin_city.', ' : '').__($c->origin_country ?? ''), ', ') ?: '—' }}</td>
                            <td><span class="badge bg-{{ $c->tone() }}-subtle text-{{ $c->tone() }}">{{ $c->statusLabel() }}</span></td>
                            <td class="text-nowrap">{{ $c->eta ? fmt_date($c->eta) : '—' }}@if ($c->daysLate())<div class="small text-danger">{{ __(':days days late', ['days' => $c->daysLate()]) }}</div>@endif</td>
                            <td class="text-end">{{ $c->items_count }}</td>
                            <td class="text-end" dir="ltr">{{ number_format((float) $c->cbm_total, 3) }}</td>
                            <td class="text-end text-nowrap" dir="ltr">{{ money($c->income ?? 0) }}</td>
                            <td class="text-end text-nowrap" dir="ltr">{{ money($c->cost ?? 0) }}</td>
                            <td class="text-end text-nowrap fw-semibold {{ Num::isNegative($profit) ? 'text-danger' : 'text-success' }}" dir="ltr">{{ money($profit) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $rows->links('partials.pagination') }}
            <p class="small text-muted mb-0">{{ __('Amounts in USD.') }}</p>
        @endif
    </div>
</div>
@endsection
