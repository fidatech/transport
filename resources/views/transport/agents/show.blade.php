@extends('layouts.app', ['title' => $agent->name])

@php use App\Support\Num; use App\Models\Agent; @endphp

@section('content')
<x-page-header :title="$agent->name" icon="handshake" :crumbs="[[__('Agents'), route('agents.index')], [$agent->code]]" :subtitle="trim($agent->code.' · '.__(Agent::KINDS[$agent->kind] ?? $agent->kind).($agent->city ? ' · '.$agent->city : ''))">
    <a class="btn btn-outline-soft" href="{{ route('statements.show', ['type' => 'agent', 'id' => $agent->id]) }}"><x-icon name="file-lines" class="me-1" /> {{ __('Statement') }}</a>
    @can('vouchers.manage')
        <a class="btn btn-danger" href="{{ route('vouchers.create', ['kind' => 'payment', 'party_type' => 'agent', 'party_id' => $agent->id]) }}"><x-icon name="arrow-up" class="me-1" /> {{ __('Pay the agent') }}</a>
        <a class="btn btn-outline-success" href="{{ route('vouchers.create', ['kind' => 'receipt', 'party_type' => 'agent', 'party_id' => $agent->id]) }}"><x-icon name="arrow-down" class="me-1" /> {{ __('Receipt') }}</a>
    @endcan
    @can('agents.manage')<a class="btn btn-outline-soft" href="{{ route('agents.edit', ['id' => $agent->id]) }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}"><x-icon name="pen" /></a>@endcan
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-12 col-lg-4">
        <div class="dc-money {{ Num::isNegative($balance['base']) ? 'is-danger' : 'is-success' }} h-100">
            <div class="dc-money-head"><span class="icon-soft {{ Num::isNegative($balance['base']) ? 'danger' : 'success' }}"><x-icon name="scale-balanced" /></span><h2>{{ Num::isNegative($balance['base']) ? __('We owe him') : (Num::isZero($balance['base']) ? __('Balance') : __('He owes us')) }}</h2></div>
            @forelse ($balance['rows'] as $row)
                <div class="dc-money-row"><span class="dc-code">{{ $row['currency'] }}</span><span class="dc-amount" dir="ltr">{{ money(Num::abs($row['balance'])) }}</span></div>
            @empty
                <div class="dc-empty">{{ __('Nothing owed') }}</div>
            @endforelse
            <div class="small text-muted mt-2">{{ __('All in USD') }}: <span dir="ltr">{{ money(Num::abs($balance['base']), 'USD') }}</span></div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card h-100"><div class="card-body">
            <dl class="ct-facts">
                <div><dt>{{ __('Company') }}</dt><dd>{{ $agent->company ?: '—' }}</dd></div>
                <div><dt>{{ __('Phone') }}</dt><dd dir="ltr">{{ $agent->phone ?: '—' }}</dd></div>
                <div><dt>{{ __('WhatsApp') }}</dt><dd dir="ltr">{{ $agent->whatsapp ?: '—' }}</dd></div>
                <div><dt>{{ __('Country') }}</dt><dd>{{ $agent->country ?: '—' }}</dd></div>
                <div><dt>{{ __('Usual currency') }}</dt><dd>{{ $agent->currency->code }}</dd></div>
                <div><dt>{{ __('Containers loaded') }}</dt><dd>{{ $containers->count() }}</dd></div>
            </dl>
        </div></div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Expenses he paid for the company') }}</h2></div>
    <div class="card-body">
        @if ($expenses->isEmpty())
            <p class="text-muted mb-0">{{ __('Nothing yet') }}</p>
        @else
            <table class="table table-hover w-100 keep-table">
                <thead><tr><th>{{ __('No.') }}</th><th>{{ __('Date') }}</th><th>{{ __('Container') }}</th><th>{{ __('Expense') }}</th><th>{{ __('Details') }}</th><th class="text-end">{{ __('Amount') }}</th><th class="text-end">USD</th></tr></thead>
                <tbody>
                    @foreach ($expenses as $x)
                        <tr class="{{ $x->isCancelled() ? 'text-decoration-line-through text-muted' : '' }}"><td>{{ $x->number }}</td><td>{{ fmt_date($x->date) }}</td><td><a href="{{ route('containers.show', ['id' => $x->container_id]) }}">{{ $x->container->code }}</a></td><td>{{ $x->category->label() }}</td><td>{{ $x->description }}</td><td class="text-end" dir="ltr">{{ money($x->amount, $x->currency->code) }}</td><td class="text-end" dir="ltr">{{ money($x->base_amount) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Payments to him') }}</h2></div>
    <div class="card-body">
        @forelse ($vouchers as $v)
            <a class="d-flex justify-content-between border-bottom py-2 text-decoration-none {{ $v->isCancelled() ? 'text-decoration-line-through text-muted' : '' }}" href="{{ route('vouchers.show', ['kind' => $v->kind, 'id' => $v->id]) }}">
                <span><span class="badge {{ $v->kind === 'receipt' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">{{ __($v->kind === 'receipt' ? 'Credit' : 'Debit') }}</span> {{ $v->number }} · {{ fmt_date($v->date) }}</span>
                <span dir="ltr">{{ money($v->amount, $v->currency->code) }}</span>
            </a>
        @empty
            <p class="text-muted mb-0">{{ __('Nothing yet') }}</p>
        @endforelse
    </div>
</div>
@endsection
