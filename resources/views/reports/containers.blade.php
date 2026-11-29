@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Models\Container; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date(today_iso()) }}</div>@endsection

@section('filters')
    <div class="rp-field"><label class="form-label small mb-1" for="rf-status">{{ __('Status') }}</label><select class="form-select" id="rf-status" name="status" data-plain><option value="">{{ __('Not completed') }}</option>@foreach (Container::STATUSES as $k => $t)<option value="{{ $k }}" @selected(($f['status'] ?? '') === $k)>{{ __($t) }}</option>@endforeach</select></div>
    <div class="rp-field"><label class="form-label small mb-1" for="rf-origin">{{ __('From country') }}</label><select class="form-select" id="rf-origin" name="origin" data-plain><option value="">{{ __('All') }}</option>@foreach (Container::COUNTRIES as $c)<option value="{{ $c }}" @selected(($f['origin'] ?? '') === $c)>{{ __($c) }}</option>@endforeach</select></div>
@endsection

@section('content')
@php
    $late = $rows->filter(fn ($c) => $c->daysLate() > 0);
    $byStatus = $rows->groupBy('status');
@endphp
@include('reports._head', ['subtitle' => empty($f['status']) ? __('Every container not completed') : __(Container::STATUSES[$f['status']])])
@include('reports._filters', ['dates' => false])

<nav class="rp-status-strip no-print" aria-label="{{ __('Status') }}">
    @foreach (Container::STATUSES as $k => $t)
        @continue(empty($f['status']) && $k === 'completed')
        @php $n = $byStatus->get($k)?->count() ?? 0; @endphp
        @php $on = ($f['status'] ?? '') === $k; @endphp
        <a class="rp-status {{ $on ? 'is-on' : '' }} {{ $n ? '' : 'is-zero' }}" @if ($on) aria-current="true" @endif href="{{ request()->fullUrlWithQuery(['status' => $on ? null : $k]) }}">
            <span class="rp-status-n tone-{{ Container::TONES[$k] ?? 'secondary' }}">{{ $n }}</span><span>{{ __($t) }}</span>
        </a>
    @endforeach
</nav>

@if ($late->isNotEmpty())
    <div class="alert alert-danger d-flex gap-2 align-items-center py-2"><x-icon name="clock" /> <span>{{ __(':count containers are late after their ETA.', ['count' => $late->count()]) }} <strong>{{ $late->map(fn ($c) => $c->code.' ('.$c->daysLate().')')->implode(', ') }}</strong></span></div>
@endif

<div class="card"><div class="card-body">
    <table class="table table-hover w-100 rp-table" data-sortable>
        <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Status') }}</th><th>{{ __('Progress') }}</th><th>{{ __('Route') }}</th><th>{{ __('Agent') }}</th><th>{{ __('ETA') }}</th><th>{{ __('Warehouse') }}</th></tr></thead>
        <tbody>
            @forelse ($rows as $c)
                <tr class="{{ $c->daysLate() ? 'rp-row-late' : '' }}">
                    <td data-v="{{ $c->id }}"><a class="fw-semibold" href="{{ route('containers.show', ['id' => $c->id]) }}">{{ $c->code }}</a><div class="small text-muted" dir="ltr">{{ $c->number ?: $c->truck_number }}</div></td>
                    <td data-v="{{ array_search($c->status, array_keys(Container::STATUSES)) }}"><span class="badge bg-{{ Container::TONES[$c->status] ?? 'secondary' }}-subtle text-{{ Container::TONES[$c->status] ?? 'secondary' }}">{{ $c->statusLabel() }}</span></td>
                    <td data-v="{{ $c->progress() }}"><span class="ct-bar rp-progress" role="img" aria-label="{{ $c->progress() }}%"><span style="width: {{ $c->progress() }}%"></span></span></td>
                    <td>{{ $c->origin_city ?: __($c->origin_country ?? '') }}@if ($c->entryPort) <span class="text-muted" aria-hidden="true">→</span> <span class="visually-hidden">{{ __('to') }}</span> {{ $c->entryPort->name }}@endif<div class="small text-muted">{{ __($c->origin_country ?? '') }}@if ($c->loading_date) · {{ __('Loaded') }} {{ fmt_date($c->loading_date) }}@endif</div></td>
                    <td>{{ $c->agent?->name }}</td>
                    <td class="text-nowrap" data-v="{{ $c->eta?->format('Ymd') }}">{{ $c->eta ? fmt_date($c->eta) : '' }}@if ($c->daysLate())<div class="small text-danger fw-semibold">{{ __(':n days late', ['n' => $c->daysLate()]) }}</div>@elseif ($c->arrival_date)<div class="small text-muted">{{ __('Arrived') }} {{ fmt_date($c->arrival_date) }}</div>@endif</td>
                    <td>{{ $c->warehouse?->name }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">{{ __('No containers match.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
