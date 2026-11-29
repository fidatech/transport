@extends('layouts.app', ['title' => __('New GRN')])

@php
    use App\Support\Num;
    $usd = $currencies->firstWhere('is_base', true);
    $ratesJson = json_encode(array_map(fn ($r) => $r === null ? '' : rtrim(rtrim($r, '0'), '.'), $rates));
    $limit = $customer ? (float) $customer->credit_limit : 0;
    $owesUsd = $owes ? (float) $owes['base'] : 0;
    $byWarehouse = $items->groupBy('warehouse_id');
    $warehouseId = $warehouse?->id ?? ($byWarehouse->count() === 1 ? $byWarehouse->keys()->first() : null);
@endphp

@section('content')
<x-page-header :title="__('New GRN')" icon="file-export" :crumbs="[[__('GRNs'), route('grns.index')], [__('New')]]" :subtitle="__('Release goods of a customer from a warehouse.')" />

{{-- step 1: whose goods --}}
<form method="GET" class="card mb-3">
    <div class="card-body row g-2 align-items-end">
        <div class="col-12 col-md-6"><label class="form-label" for="g-customer">{{ __('Customer') }}</label>
            <select class="form-select" id="g-customer" name="customer" data-search onchange="this.form.submit()">
                <option value=""></option>
                @foreach ($customers as $cu)<option value="{{ $cu->id }}" @selected($customer?->id === $cu->id)>{{ $cu->label() }}</option>@endforeach
            </select></div>
        <div class="col-12 col-md-4"><label class="form-label" for="g-wh">{{ __('Warehouse') }}</label>
            <select class="form-select" id="g-wh" name="warehouse" data-plain onchange="this.form.submit()"><option value="">{{ __('All') }}</option>@foreach ($warehouses as $w)<option value="{{ $w->id }}" @selected($warehouse?->id === $w->id)>{{ $w->name }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show his goods') }}</button></div>
        @if (! $customers->count())<div class="col-12 text-muted small">{{ __('No customer has goods in a warehouse yet. Goods come into a warehouse when their container is unloaded.') }}</div>@endif
    </div>
</form>

@if ($customer)
    @if ($owes && Num::isPositive($owes['base']))
        <div class="alert {{ $limit > 0 && $owesUsd > $limit ? 'alert-danger' : 'alert-warning' }}">
            <x-icon name="triangle-exclamation" class="me-1" /> {{ __(':name owes :amount.', ['name' => $customer->name, 'amount' => money($owes['base'], 'USD')]) }}
            @foreach ($owes['rows'] as $row) <span class="ms-2" dir="ltr">{{ $row['currency'] }} {{ money($row['balance']) }}</span>@endforeach
            @if ($limit > 0 && $owesUsd > $limit) · {{ __('More than his credit limit of :limit.', ['limit' => money($limit, 'USD')]) }}@endif
            @can('vouchers.manage')<a class="ms-2 text-decoration-underline" href="{{ route('vouchers.create', ['kind' => 'receipt', 'party_type' => 'customer', 'party_id' => $customer->id]) }}">{{ __('Take a receipt') }}</a>@endcan
        </div>
    @endif

    @if ($items->isEmpty())
        <div class="alert alert-info">{{ __('This customer has no free goods in this warehouse.') }}</div>
    @elseif (! $warehouseId)
        <div class="alert alert-info">{{ __('His goods are in more than one warehouse. Choose the warehouse first.') }}</div>
    @else
        <form method="POST" action="{{ route('grns.store') }}" class="card" data-rates="{{ $ratesJson }}" data-base="{{ $usd->id }}">
            @csrf
            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
            <input type="hidden" name="warehouse_id" value="{{ $warehouseId }}">
            <div class="card-body">
                <h2 class="h6">{{ __('Goods to release') }} · {{ $warehouses->firstWhere('id', $warehouseId)?->name }}</h2>
                <table class="table w-100">
                    <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('In stock') }}</th><th class="text-end">{{ __('Free') }}</th><th class="text-end">{{ __('Days stored') }}</th><th class="text-end">{{ __('Rent (USD)') }}</th><th style="width:130px">{{ __('Cartons to release') }}</th></tr></thead>
                    <tbody>
                        @foreach ($items->where('warehouse_id', $warehouseId) as $item)
                            <tr>
                                <td>{{ $item->container->code }}</td><td>{{ $item->mark }}</td><td>{{ $item->description }}</td>
                                <td class="text-end">{{ number_format($item->inStock()) }}</td>
                                <td class="text-end fw-semibold">{{ number_format($item->free) }}</td>
                                <td class="text-end">{{ $item->rent['days'] }}</td>
                                <td class="text-end" dir="ltr">{{ money($item->rent['amount']) }}</td>
                                <td><input type="number" min="0" max="{{ $item->free }}" class="form-control form-control-sm" name="lines[{{ $item->id }}]" value="{{ old('lines.'.$item->id, $item->free) }}" aria-label="{{ __('Cartons to release') }}"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="row g-3">
                    <div class="col-6 col-md-3"><label class="form-label">{{ __('Date') }}</label><x-date name="date" :value="old('date', today_iso())" required /></div>
                    <div class="col-6 col-md-4"><label class="form-label" for="g-rname">{{ __('Receiver') }}</label><input class="form-control" id="g-rname" name="receiver_name" value="{{ old('receiver_name', $customer->name) }}" maxlength="150"></div>
                    <div class="col-6 col-md-3"><label class="form-label" for="g-rphone">{{ __('Receiver phone') }}</label><input type="tel" class="form-control" id="g-rphone" name="receiver_phone" value="{{ old('receiver_phone', $customer->phone) }}" maxlength="50"></div>

                    <div class="col-12 form-legend-col"><div class="form-legend"><span class="icon-soft warning"><x-icon name="warehouse" /></span><div><h2>{{ __('Warehouse rent') }}</h2><p>{{ __('Worked out from the rate of the warehouse: :amount USD. Change it if you agreed another amount, or write 0.', ['amount' => money($suggested)]) }}</p></div></div></div>
                    <div class="col-12 col-md-5"><label class="form-label d-block">{{ __('Rent is') }}</label>
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="rent_paid" id="g-rp-office" value="office" @checked(old('rent_paid', 'office') === 'office')><label class="btn btn-outline-primary" for="g-rp-office">{{ __('Paid now at the office') }}</label>
                            <input type="radio" class="btn-check" name="rent_paid" id="g-rp-account" value="account" @checked(old('rent_paid') === 'account')><label class="btn btn-outline-primary" for="g-rp-account">{{ __('Written on his account') }}</label>
                        </div></div>
                    <div class="col-12 col-md-4" data-when="rent_paid=office"><label class="form-label" for="g-racc">{{ __('Received into') }}</label>
                        <select class="form-select" id="g-racc" name="rent_account_id" data-plain>@foreach ($accounts as $a)<option value="{{ $a->id }}" data-currency="{{ $a->currency_id }}" data-code="{{ $a->currency->code }}">{{ $a->label() }} ({{ $a->currency->code }})</option>@endforeach</select></div>
                    <div class="col-6 col-md-2" data-when="rent_paid=account"><label class="form-label" for="g-rcur">{{ __('Currency') }}</label>
                        <select class="form-select" id="g-rcur" name="rent_currency_id" data-plain>@foreach ($currencies as $cur)<option value="{{ $cur->id }}" @selected($cur->id === $usd->id)>{{ $cur->code }}</option>@endforeach</select></div>
                    <div class="col-6 col-md-2"><label class="form-label" for="g-rent">{{ __('Rent amount') }}</label><input inputmode="decimal" class="form-control" id="g-rent" name="rent_amount" value="{{ old('rent_amount', $suggested) }}" dir="ltr"></div>
                    <div class="col-6 col-md-2" data-when="rent_paid=office"><div data-rate-box><label class="form-label" for="g-rrate">1 USD = <span data-rate-code></span></label><input inputmode="decimal" class="form-control" id="g-rrate" name="rent_rate" value="" data-rate-from="rent_account_id" dir="ltr"></div></div>
                    <div class="col-12"><label class="form-label" for="g-notes">{{ __('Notes') }}</label><input class="form-control" id="g-notes" name="notes" value="{{ old('notes') }}" maxlength="500"></div>
                </div>
            </div>
            <div class="card-footer d-flex gap-2 justify-content-end">
                <a class="btn btn-light-secondary" href="{{ route('grns.index') }}">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-primary"><x-icon name="check" class="me-1" /> {{ __('Issue the GRN') }}</button>
            </div>
        </form>
    @endif
@endif
@endsection
