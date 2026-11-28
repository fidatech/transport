@extends('layouts.app', ['title' => __('Add :name', ['name' => $singular])])

@php
    $usd = $currencies->firstWhere('is_base', true);
    $ratesJson = json_encode(array_map(fn ($r) => $r === null ? '' : rtrim(rtrim($r, '0'), '.'), $rates));
@endphp

@section('content')
<x-page-header :title="__('Add :name', ['name' => $singular])" :icon="$icon" :crumbs="[[$title, route($route.'.index')], [__('Add')]]" :subtitle="__('An expense an agent paid is owed to the agent until he is paid.')" />

<form method="POST" action="{{ route($route.'.store') }}" class="card" data-rates="{{ $ratesJson }}" data-base="{{ $usd->id }}">
    @csrf
    <input type="hidden" name="back" value="{{ $back }}">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6"><label class="form-label" for="x-container">{{ __('Container') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="x-container" name="container_id" required data-search>
                    <option value=""></option>
                    @foreach ($containers as $c)<option value="{{ $c->id }}" @selected((int) old('container_id', $chosen) === $c->id)>{{ $c->label() }} · {{ $c->statusLabel() }}</option>@endforeach
                </select></div>
            <div class="col-12 col-md-6"><label class="form-label" for="x-cat">{{ __('Expense') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="x-cat" name="account_category_id" required data-plain>
                    @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected((int) old('account_category_id') === $cat->id)>{{ $cat->label() }}</option>@endforeach
                </select></div>
            <div class="col-6 col-md-3"><label class="form-label">{{ __('Date') }} <span class="text-danger">*</span></label><x-date name="date" :value="old('date', today_iso())" required /></div>
            <div class="col-6 col-md-9"><label class="form-label d-block">{{ __('Paid by') }} <span class="text-danger">*</span></label>
                <div class="btn-group" role="group">
                    @foreach (\App\Models\ContainerExpense::PAYERS as $k => $t)
                        <input type="radio" class="btn-check" name="paid_by" id="x-pb-{{ $k }}" value="{{ $k }}" @checked(old('paid_by', 'agent') === $k) autocomplete="off">
                        <label class="btn btn-outline-primary" for="x-pb-{{ $k }}">{{ __($t) }}</label>
                    @endforeach
                </div>
            </div>

            <div class="col-12 col-md-6" data-when="paid_by=agent"><label class="form-label" for="x-agent">{{ __('Agent') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="x-agent" name="agent_id" data-search {{ quick_add('agents.manage', __('Add :name', ['name' => __('Agent')]), 'agents.create') }}>
                    <option value=""></option>
                    @foreach ($agents as $a)<option value="{{ $a->id }}" @selected((int) old('agent_id') === $a->id)>{{ $a->label() }}</option>@endforeach
                </select></div>
            <div class="col-6 col-md-2" data-when="paid_by=agent"><label class="form-label" for="x-cur">{{ __('Currency') }}</label>
                <select class="form-select" id="x-cur" name="currency_id" data-plain>@foreach ($currencies as $cur)<option value="{{ $cur->id }}" @selected((int) old('currency_id', $usd->id) === $cur->id)>{{ $cur->code }}</option>@endforeach</select></div>
            <div class="col-12 col-md-6" data-when="paid_by=account"><label class="form-label" for="x-acc">{{ __('Paid from') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="x-acc" name="paid_account_id" data-plain>
                    @foreach ($accounts as $a)<option value="{{ $a->id }}" data-currency="{{ $a->currency_id }}" data-code="{{ $a->currency->code }}" @selected((int) old('paid_account_id') === $a->id)>{{ $a->label() }} ({{ $a->currency->code }})</option>@endforeach
                </select></div>

            <div class="col-6 col-md-2"><label class="form-label" for="x-amount">{{ __('Amount') }} <span class="text-danger">*</span></label><input inputmode="decimal" class="form-control" id="x-amount" name="amount" value="{{ old('amount') }}" required dir="ltr"></div>
            <div class="col-6 col-md-2" data-when="paid_by=account"><div data-rate-box><label class="form-label" for="x-rate-m">1 USD = <span data-rate-code></span></label><input inputmode="decimal" class="form-control" id="x-rate-m" name="account_rate" value="{{ old('account_rate') }}" data-rate-from="paid_account_id" dir="ltr"></div></div>
            <div class="col-6 col-md-2" data-when="paid_by=agent"><div data-rate-box><label class="form-label" for="x-rate-a">1 USD = <span data-rate-code></span></label><input inputmode="decimal" class="form-control" id="x-rate-a" name="exchange_rate" value="{{ old('exchange_rate') }}" data-rate-from="currency_id" dir="ltr"></div></div>
            <div class="col-12">
                <label class="form-label" for="x-desc">{{ __('Details') }}</label>
                <input class="form-control" id="x-desc" name="description" value="{{ old('description') }}" maxlength="500" placeholder="{{ __('Customs at Torkham, truck Peshawar to Kabul ...') }}">
            </div>
        </div>
        <p class="small text-muted mt-3 mb-0">{{ __('Paid by the company: the amount is in the currency of the account. Paid by an agent: it is written on his account in the currency chosen, and paid to him later with a payment.') }}</p>
    </div>
    <div class="card-footer d-flex gap-2 justify-content-end">
        <a class="btn btn-light-secondary" href="{{ $back }}">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="me-1" /> {{ __('Save') }}</button>
    </div>
</form>
@endsection
