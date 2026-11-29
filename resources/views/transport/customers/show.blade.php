@extends('layouts.app', ['title' => $customer->name])

@php use App\Support\Num; @endphp

@section('content')
<x-page-header :title="$customer->name" icon="user" :crumbs="[[__('Customers'), route('customers.index')], [$customer->code]]" :subtitle="trim($customer->code.($customer->mark ? ' · '.__('Mark').' '.$customer->mark : '').($customer->company ? ' · '.$customer->company : ''))">
    <a class="btn btn-outline-soft" href="{{ route('statements.show', ['type' => 'customer', 'id' => $customer->id]) }}"><x-icon name="file-lines" class="me-1" /> {{ __('Statement') }}</a>
    @can('vouchers.manage')
        <a class="btn btn-success" href="{{ route('vouchers.create', ['kind' => 'receipt', 'party_type' => 'customer', 'party_id' => $customer->id]) }}"><x-icon name="arrow-down" class="me-1" /> {{ __('Receipt') }}</a>
        <a class="btn btn-outline-danger" href="{{ route('vouchers.create', ['kind' => 'payment', 'party_type' => 'customer', 'party_id' => $customer->id]) }}"><x-icon name="arrow-up" class="me-1" /> {{ __('Payment') }}</a>
    @endcan
    @can('grn.manage')<a class="btn btn-primary" href="{{ route('grns.create', ['customer' => $customer->id]) }}"><x-icon name="file-export" class="me-1" /> {{ __('GRN') }}</a>@endcan
    @can('customers.manage')<a class="btn btn-outline-soft" href="{{ route('customers.edit', ['id' => $customer->id]) }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}"><x-icon name="pen" /></a>@endcan
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-12 col-lg-4">
        <div class="dc-money {{ Num::isPositive($balance['base']) ? 'is-danger' : 'is-success' }} h-100">
            <div class="dc-money-head"><span class="icon-soft {{ Num::isPositive($balance['base']) ? 'danger' : 'success' }}"><x-icon name="scale-balanced" /></span><h2>{{ Num::isPositive($balance['base']) ? __('He owes') : (Num::isZero($balance['base']) ? __('Balance') : __('Paid in advance')) }}</h2></div>
            @forelse ($balance['rows'] as $row)
                <div class="dc-money-row"><span class="dc-code">{{ $row['currency'] }}</span><span class="dc-amount" dir="ltr">{{ money(Num::abs($row['balance'])) }}</span></div>
            @empty
                <div class="dc-empty">{{ __('Nothing owed') }}</div>
            @endforelse
            <div class="small text-muted mt-2">{{ __('All in USD') }}: <span dir="ltr">{{ money($balance['base'], 'USD') }}</span>@if ((float) $customer->credit_limit) · {{ __('Credit limit') }} <span dir="ltr">{{ money($customer->credit_limit, 'USD') }}</span>@endif</div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card h-100"><div class="card-body">
            <dl class="ct-facts">
                <div><dt>{{ __('Phone') }}</dt><dd dir="ltr">{{ $customer->phone ?: '—' }}</dd></div>
                <div><dt>{{ __('WhatsApp') }}</dt><dd dir="ltr">{{ $customer->whatsapp ?: '—' }}</dd></div>
                <div><dt>{{ __('City') }}</dt><dd>{{ trim($customer->city.', '.$customer->country, ', ') ?: '—' }}</dd></div>
                <div><dt>{{ __('Usual currency') }}</dt><dd>{{ $customer->currency->code }}</dd></div>
                <div><dt>{{ __('Containers') }}</dt><dd>{{ $containers }}</dd></div>
                <div><dt>{{ __('Cartons in warehouses') }}</dt><dd>{{ number_format($inStock->sum(fn ($i) => $i->inStock())) }}</dd></div>
                @if ($customer->address)<div><dt>{{ __('Address') }}</dt><dd>{{ $customer->address }}</dd></div>@endif
            </dl>
            @if ($customer->notes)<p class="small text-muted mt-3 mb-0">{{ $customer->notes }}</p>@endif
        </div></div>
    </div>
</div>

@if ($inStock->isNotEmpty())
    <div class="card mb-3">
        <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('His goods in the warehouses') }}</h2></div>
        <div class="card-body">
            <table class="table table-hover w-100">
                <thead><tr><th>{{ __('Warehouse') }}</th><th>{{ __('Container') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">{{ __('Handed over') }}</th><th class="text-end">{{ __('In stock') }}</th></tr></thead>
                <tbody>@foreach ($inStock as $i)<tr><td>{{ $i->warehouse->name }}</td><td><a href="{{ route('containers.show', ['id' => $i->container_id]) }}">{{ $i->container->code }}</a></td><td>{{ $i->description }}</td><td class="text-end">{{ number_format($i->cartons) }}</td><td class="text-end">{{ number_format($i->cartons_delivered) }}</td><td class="text-end fw-semibold">{{ number_format($i->inStock()) }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
@endif

<div class="card mb-3">
    <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('His goods in containers') }}</h2></div>
    <div class="card-body">
        @if ($items->isEmpty())
            <p class="text-muted mb-0">{{ __('Nothing yet') }}</p>
        @else
            <table class="table table-hover w-100">
                <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Status') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">CBM</th><th class="text-end">kg</th><th class="text-end">{{ __('Charged') }}</th><th class="text-end">USD</th></tr></thead>
                <tbody>
                    @foreach ($items as $i)
                        <tr><td><a href="{{ route('containers.show', ['id' => $i->container_id]) }}">{{ $i->container->code }}</a></td><td><span class="badge bg-{{ $i->container->tone() }}-subtle text-{{ $i->container->tone() }}">{{ $i->container->statusLabel() }}</span></td><td>{{ $i->description }}</td><td class="text-end">{{ number_format($i->cartons) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $i->cbm, 3) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $i->weight, 2) }}</td><td class="text-end" dir="ltr">{{ money($i->total, $i->currency->code) }}</td><td class="text-end" dir="ltr">{{ money($i->base_total) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Receipts and payments') }}</h2></div>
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
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('GRNs') }}</h2></div>
            <div class="card-body">
                @forelse ($grns as $g)
                    <a class="d-flex justify-content-between border-bottom py-2 text-decoration-none" href="{{ route('grns.show', ['id' => $g->id]) }}"><span>{{ $g->number }} · {{ fmt_date($g->date) }} · {{ $g->warehouse->name }}</span><span class="badge bg-{{ $g->tone() }}-subtle text-{{ $g->tone() }}">{{ $g->statusLabel() }}</span></a>
                @empty
                    <p class="text-muted mb-0">{{ __('Nothing yet') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
