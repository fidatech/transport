@extends('layouts.app', ['title' => __('Exchange Rates')])

@section('content')
<x-page-header :title="__('Exchange Rates')" icon="coins" :subtitle="current_branch()->name.' · '.__('How many units of each currency one US dollar buys. Every form offers these, and can change them for that paper.')" />

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <form method="POST" action="{{ route('rates.update') }}" class="card">
            @csrf @method('PUT')
            <div class="card-body">
                <table class="table w-100 keep-table mb-0">
                    <thead><tr><th>{{ __('Currency') }}</th><th>{{ __('1 USD =') }}</th></tr></thead>
                    <tbody>
                        @foreach ($currencies as $cur)
                            <tr><th><span class="dc-code">{{ $cur->code }}</span><div class="small text-muted fw-normal">{{ __($cur->name) }}</div></th>
                                <td>@if ($canManage)<input inputmode="decimal" class="form-control" dir="ltr" name="rates[{{ $cur->id }}][rate]" value="{{ $rates[$cur->id] !== null ? rtrim(rtrim($rates[$cur->id], '0'), '.') : '' }}" aria-label="{{ $cur->code }}">@else<strong dir="ltr">{{ $rates[$cur->id] ?? '—' }}</strong>@endif</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($canManage)<div class="card-footer text-end"><button class="btn btn-primary" type="submit"><x-icon name="check" class="me-1" /> {{ __('Save') }}</button></div>@endif
        </form>
    </div>
    <div class="col-12 col-lg-7">
        <div class="card"><div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Last changes') }}</h2></div><div class="card-body">
            <table class="table table-hover w-100">
                <thead><tr><th>{{ __('When') }}</th><th>{{ __('Currency') }}</th><th class="text-end">{{ __('1 USD =') }}</th><th>{{ __('User') }}</th></tr></thead>
                <tbody>@forelse ($history as $h)<tr><td class="text-nowrap">{{ fmt_date($h->created_at) }} <span class="small text-muted">{{ $h->created_at->format('H:i') }}</span></td><td>{{ $h->currency->code }}</td><td class="text-end" dir="ltr">{{ rtrim(rtrim(number_format((float) $h->rate, 6), '0'), '.') }}</td><td>{{ $h->creator?->name }}</td></tr>@empty<tr><td colspan="4" class="text-muted">{{ __('Nothing yet') }}</td></tr>@endforelse</tbody>
            </table>
        </div></div>
    </div>
</div>
@endsection
