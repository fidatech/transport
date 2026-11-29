@extends('layouts.app', ['title' => __('app.dashboard.title')])

@php
    use App\Models\Container;
    use App\Support\Num;
    $profit = $month['profit'];
@endphp

@section('content')
<x-page-header :title="__('app.dashboard.title')" icon="gauge-high" :subtitle="$branch->name">
    @if ($can('containers.manage'))
        <a class="btn btn-primary" href="{{ route('containers.create') }}"><x-icon name="plus" class="me-1" /> {{ __('New Container') }}</a>
    @endif
</x-page-header>

@include('partials.dashboard-hero')

@if ($alerts)
    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach ($alerts as $alert)
            <a class="badge-soft {{ $alert['tone'] }} text-decoration-none px-3 py-2 rounded-pill fw-semibold" href="{{ $alert['url'] }}">{{ $alert['count'] }} · {{ __($alert['text']) }}</a>
        @endforeach
    </div>
@endif

{{-- this month, in USD --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="kpi kpi-blue"><span class="kpi-icon"><x-icon name="truck" /></span><div><div class="kpi-value" dir="ltr">{{ money($month['income'], 'USD') }}</div><div class="kpi-label">{{ __('Freight charged this month') }}</div><div class="kpi-note">{{ count($month['rows']) }} {{ __('containers') }}</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="kpi kpi-amber"><span class="kpi-icon"><x-icon name="receipt" /></span><div><div class="kpi-value" dir="ltr">{{ money($costMonth, 'USD') }}</div><div class="kpi-label">{{ __('Container expenses this month') }}</div><div class="kpi-note">{{ __('customs, transport, agents') }}</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="kpi kpi-green"><span class="kpi-icon"><x-icon name="arrow-down" /></span><div><div class="kpi-value" dir="ltr">{{ money($receivedMonth, 'USD') }}</div><div class="kpi-label">{{ __('Money received this month') }}</div><div class="kpi-note">{{ __('Paid out') }}: <span dir="ltr">{{ money($paidMonth, 'USD') }}</span></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="kpi {{ Num::isNegative($profit) ? 'kpi-red' : 'kpi-violet' }}"><span class="kpi-icon"><x-icon name="chart-line" /></span><div><div class="kpi-value" dir="ltr">{{ money($profit, 'USD') }}</div><div class="kpi-label">{{ __('Container profit this month') }}</div><div class="kpi-note">{{ __('containers loaded this month') }}</div></div></div></div>
</div>

<div class="row g-3 mb-3">
    {{-- money in hand --}}
    <div class="col-12 col-lg-4">
        <div class="dc-money is-success h-100">
            <div class="dc-money-head"><span class="icon-soft success"><x-icon name="money-bill-wave" /></span><h2>{{ __('Cash, bank and sarafi') }}</h2><span class="dc-money-count">{{ count($money) }}</span></div>
            @forelse ($money as $code => $amount)
                <div class="dc-money-row"><span class="dc-code">{{ $code }}</span><span class="dc-amount" dir="ltr">{{ money($amount) }}</span></div>
            @empty
                <div class="dc-empty">{{ __('Nothing yet') }}</div>
            @endforelse
        </div>
    </div>
    {{-- who owes and who is owed --}}
    <div class="col-12 col-lg-4">
        <div class="dc-money is-primary h-100">
            <div class="dc-money-head"><span class="icon-soft primary"><x-icon name="users" /></span><h2>{{ __('Customers owe') }}</h2><span class="dc-money-count">{{ $customers['rows']->count() }}</span></div>
            <div class="dc-money-row"><span class="dc-code">USD</span><span class="dc-amount" dir="ltr">{{ money($customers['debit']) }}</span></div>
            @foreach ($customers['rows']->take(5) as $row)
                <div class="dc-money-row small"><a href="{{ route('customers.show', ['id' => $row['party']->id]) }}" class="text-truncate">{{ $row['party']->name }}</a><span dir="ltr">{{ money($row['base']) }}</span></div>
            @endforeach
            @if ($can('reports.view'))<a class="small d-block mt-2" href="{{ route('reports.show', ['report' => 'customers']) }}">{{ __('All customer balances') }} →</a>@endif
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="dc-money is-danger h-100">
            <div class="dc-money-head"><span class="icon-soft danger"><x-icon name="handshake" /></span><h2>{{ __('We owe agents') }}</h2><span class="dc-money-count">{{ $agents['rows']->count() }}</span></div>
            <div class="dc-money-row"><span class="dc-code">USD</span><span class="dc-amount" dir="ltr">{{ money($agents['credit']) }}</span></div>
            @foreach ($agents['rows']->take(5) as $row)
                <div class="dc-money-row small"><a href="{{ route('agents.show', ['id' => $row['party']->id]) }}" class="text-truncate">{{ $row['party']->name }}</a><span dir="ltr">{{ money(Num::abs($row['base'])) }}</span></div>
            @endforeach
            @if ($can('reports.view'))<a class="small d-block mt-2" href="{{ route('reports.show', ['report' => 'agents']) }}">{{ __('All agent balances') }} →</a>@endif
        </div>
    </div>
</div>

{{-- containers by status --}}
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center"><h2 class="h5 card-title mb-0">{{ __('Containers by status') }}</h2><a class="small" href="{{ route('tracking.index') }}">{{ __('Shipment Tracking') }} →</a></div>
    <div class="card-body">
        <div class="dc-stats">
            @foreach (Container::STATUSES as $key => $label)
                <a class="dc-stat is-link" href="{{ route('containers.index', ['status' => $key]) }}">
                    <span class="icon-soft {{ ['secondary' => 'info', 'dark' => 'purple'][Container::TONES[$key]] ?? Container::TONES[$key] }}"><x-icon name="{{ ['loading' => 'boxes-stacked', 'sealed' => 'lock', 'shipped' => 'ship', 'in_transit' => 'truck', 'at_border' => 'flag', 'customs' => 'file-shield', 'arrived' => 'location-dot', 'unloaded' => 'warehouse', 'completed' => 'circle-check'][$key] }}" /></span>
                    <div class="min-w-0"><div class="dc-stat-value">{{ number_format($status[$key] ?? 0) }}</div><div class="dc-stat-label">{{ __($label) }}</div></div>
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Containers on the way') }}</h2></div>
            <div class="card-body">
                @if ($moving->isEmpty())
                    <p class="text-muted mb-0">{{ __('Nothing yet') }}</p>
                @else
                    <table class="table table-hover w-100 dash-table mb-0">
                        <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Status') }}</th><th>{{ __('ETA') }}</th><th style="width:28%">{{ __('Progress') }}</th></tr></thead>
                        <tbody>
                            @foreach ($moving as $c)
                                <tr>
                                    <td><a href="{{ route('containers.show', ['id' => $c->id]) }}" class="fw-semibold">{{ $c->code }}</a><div class="small text-muted" dir="ltr">{{ $c->number }}</div></td>
                                    <td><span class="badge bg-{{ $c->tone() }}-subtle text-{{ $c->tone() }}">{{ $c->statusLabel() }}</span></td>
                                    <td class="text-nowrap">{{ $c->eta ? fmt_date($c->eta) : '—' }}@if ($c->daysLate())<div class="small text-danger">{{ __(':days days late', ['days' => $c->daysLate()]) }}</div>@endif</td>
                                    <td><div class="ct-bar"><span style="width:{{ $c->progress() }}%"></span></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Late after their ETA') }}</h2></div>
            <div class="card-body">
                @forelse ($late as $c)
                    <a class="d-flex justify-content-between border-bottom py-2 text-decoration-none" href="{{ route('containers.show', ['id' => $c->id]) }}">
                        <span><strong>{{ $c->code }}</strong> <span class="small text-muted">{{ $c->statusLabel() }}</span></span>
                        <span class="text-danger small fw-semibold">{{ __(':days days late', ['days' => $c->daysLate()]) }}</span>
                    </a>
                @empty
                    <p class="text-muted mb-0"><x-icon name="circle-check" class="text-success me-1" /> {{ __('No container is late.') }}</p>
                @endforelse
                <div class="row g-2 mt-3 text-center">
                    <div class="col-4"><div class="border rounded py-2"><div class="fw-bold">{{ number_format($counts['customers']) }}</div><div class="small text-muted">{{ __('Customers') }}</div></div></div>
                    <div class="col-4"><div class="border rounded py-2"><div class="fw-bold">{{ number_format($counts['agents']) }}</div><div class="small text-muted">{{ __('Agents') }}</div></div></div>
                    <div class="col-4"><div class="border rounded py-2"><div class="fw-bold">{{ number_format($counts['stock']) }}</div><div class="small text-muted">{{ __('Cartons in stock') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
