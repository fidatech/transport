@extends('layouts.app', ['title' => __($kind === 'receipt' ? 'New Receipt Voucher' : 'New Payment Voucher')])

@php
    use App\Models\Voucher;
    $usd = $currencies->firstWhere('is_base', true);
    $ratesJson = json_encode(array_map(fn ($r) => $r === null ? '' : rtrim(rtrim($r, '0'), '.'), $rates));
    $type = old('party_type', $party['type']);
    $chosen = fn (string $t) => (int) old($t.'_id', $party['type'] === $t ? $party['id'] : 0);
    $first = match ($party['type']) {
        'customer' => $customers->firstWhere('id', $party['id']),
        'agent' => $agents->firstWhere('id', $party['id']),
        default => null,
    };
    $balanceUrl = fn (string $t) => route('vouchers.parties', ['type' => $t]);
    $words = ['data-debit' => __('owes'), 'data-credit' => __('we owe'), 'data-zero' => __('Nothing owed')];
@endphp

@section('content')
<x-page-header :title="__($kind === 'receipt' ? 'New Receipt Voucher' : 'New Payment Voucher')" :icon="$kind === 'receipt' ? 'arrow-down' : 'arrow-up'" :crumbs="[[__($kind === 'receipt' ? 'Receipt Vouchers' : 'Payment Vouchers'), route('vouchers.index', ['kind' => $kind])], [__('New')]]"
    :subtitle="$kind === 'receipt' ? __('Money comes in. It is a credit on the account of who paid.') : __('Money goes out. It is a debit on the account of who is paid.')" />

<form method="POST" action="{{ route('vouchers.store', ['kind' => $kind]) }}" class="card" data-rates="{{ $ratesJson }}" data-base="{{ $usd->id }}">
    @csrf
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12"><label class="form-label d-block">{{ $kind === 'receipt' ? __('Money from') : __('Money to') }}</label>
                <div class="btn-group" role="group">
                    @foreach (Voucher::PARTIES as $k => $t)
                        <input type="radio" class="btn-check" name="party_type" id="v-pt-{{ $k }}" value="{{ $k }}" @checked($type === $k) autocomplete="off">
                        <label class="btn btn-outline-primary" for="v-pt-{{ $k }}">{{ __($t) }}</label>
                    @endforeach
                </div></div>

            <div class="col-12 col-md-6" data-when="party_type=customer"><label class="form-label" for="v-customer">{{ __('Customer') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="v-customer" name="customer_id" data-search data-sets="party_currency_id" data-balance-url="{{ $balanceUrl('customer') }}">
                    <option value=""></option>
                    @foreach ($customers as $p)<option value="{{ $p->id }}" data-currency="{{ $p->currency_id }}" @selected($chosen('customer') === $p->id)>{{ $p->label() }}</option>@endforeach
                </select>
                <div class="small mt-1 text-muted">{{ __('Balance') }}: <strong data-balance="customer_id" @foreach ($words as $a => $w) {{ $a }}="{{ $w }}" @endforeach></strong></div></div>
            <div class="col-12 col-md-6" data-when="party_type=agent"><label class="form-label" for="v-agent">{{ __('Agent') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="v-agent" name="agent_id" data-search data-sets="party_currency_id" data-balance-url="{{ $balanceUrl('agent') }}">
                    <option value=""></option>
                    @foreach ($agents as $p)<option value="{{ $p->id }}" data-currency="{{ $p->currency_id }}" @selected($chosen('agent') === $p->id)>{{ $p->label() }}</option>@endforeach
                </select>
                <div class="small mt-1 text-muted">{{ __('Balance') }}: <strong data-balance="agent_id" @foreach ($words as $a => $w) {{ $a }}="{{ $w }}" @endforeach></strong></div></div>
            <div class="col-12 col-md-6" data-when="party_type=employee"><label class="form-label" for="v-employee">{{ __('Employee') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="v-employee" name="employee_id" data-search data-balance-url="{{ $balanceUrl('employee') }}">
                    <option value=""></option>
                    @foreach ($employees as $p)<option value="{{ $p->id }}" @selected($chosen('employee') === $p->id)>{{ $p->code }} {{ $p->name }}</option>@endforeach
                </select>
                <div class="small mt-1 text-muted">{{ __('Advances') }}: <strong data-balance="employee_id" @foreach ($words as $a => $w) {{ $a }}="{{ $w }}" @endforeach></strong></div></div>
            <div class="col-6 col-md-3"><label class="form-label">{{ __('Date') }} <span class="text-danger">*</span></label><x-date name="date" :value="old('date', today_iso())" required /></div>
            <div class="col-6 col-md-3"><label class="form-label" for="v-container">{{ __('For container') }}</label>
                <select class="form-select" id="v-container" name="container_id" data-search><option value="">—</option>@foreach ($containers as $c)<option value="{{ $c->id }}" @selected((int) old('container_id', $container) === $c->id)>{{ $c->label() }}</option>@endforeach</select></div>

            <div class="col-12 form-legend-col"><div class="form-legend"><span class="icon-soft {{ $kind === 'receipt' ? 'success' : 'danger' }}"><x-icon name="money-bill-wave" /></span><div><h2>{{ __('The money') }}</h2></div></div></div>
            <div class="col-12 col-md-5"><label class="form-label" for="v-money">{{ $kind === 'receipt' ? __('Received into') : __('Paid from') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="v-money" name="money_account_id" required data-plain>
                    @foreach ($accounts as $a)<option value="{{ $a->id }}" data-currency="{{ $a->currency_id }}" data-code="{{ $a->currency->code }}" @selected((int) old('money_account_id') === $a->id)>{{ $a->label() }} ({{ $a->currency->code }}) · {{ $a->category->label() }}</option>@endforeach
                </select></div>
            <div class="col-6 col-md-3"><label class="form-label" for="v-amount">{{ __('Amount') }} <span class="text-danger">*</span></label><input inputmode="decimal" class="form-control form-control-lg" id="v-amount" name="amount" value="{{ old('amount') }}" required dir="ltr"></div>
            <div class="col-6 col-md-2" data-rate-box><label class="form-label" for="v-rate">1 USD = <span data-rate-code></span></label><input inputmode="decimal" class="form-control" id="v-rate" name="exchange_rate" value="{{ old('exchange_rate') }}" data-rate-from="money_account_id" dir="ltr"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="v-pcur">{{ __('Write on his account in') }}</label>
                <select class="form-select" id="v-pcur" name="party_currency_id" data-plain>@foreach ($currencies as $cur)<option value="{{ $cur->id }}" data-code="{{ $cur->code }}" @selected((int) old('party_currency_id', $first?->currency_id ?? $usd->id) === $cur->id)>{{ $cur->code }}</option>@endforeach</select>
                <div class="form-text">{{ __('When it is not the currency of the money, it is changed at the two rates.') }}</div></div>
            <div class="col-6 col-md-2" data-rate-box><label class="form-label" for="v-prate">1 USD = <span data-rate-code></span></label><input inputmode="decimal" class="form-control" id="v-prate" name="party_rate" value="{{ old('party_rate') }}" data-rate-from="party_currency_id" dir="ltr"></div>
            <div class="col-12 col-md-4"><label class="form-label" for="v-person">{{ $kind === 'receipt' ? __('Brought by') : __('Taken by') }}</label><input class="form-control" id="v-person" name="person" value="{{ old('person') }}" maxlength="150"></div>
            <div class="col-12 col-md-8"><label class="form-label" for="v-desc">{{ __('Details') }}</label><input class="form-control" id="v-desc" name="description" value="{{ old('description') }}" maxlength="500"></div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2 justify-content-end">
        <a class="btn btn-light-secondary" href="{{ route('vouchers.index', ['kind' => $kind]) }}">{{ __('Cancel') }}</a>
        <button type="submit" class="btn {{ $kind === 'receipt' ? 'btn-success' : 'btn-danger' }}"><x-icon name="check" class="me-1" /> {{ __('Save and print') }}</button>
    </div>
</form>
@endsection
