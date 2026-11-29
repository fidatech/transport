@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => __($kind === 'receipt' ? 'Receipt Vouchers' : 'Payment Vouchers')])

@php use App\Models\Voucher; @endphp

@section('content')
<x-page-header :title="__($kind === 'receipt' ? 'Receipt Vouchers' : 'Payment Vouchers')" :icon="$kind === 'receipt' ? 'arrow-down' : 'arrow-up'" :subtitle="$kind === 'receipt' ? __('Money in: written as credit on the account of who paid.') : __('Money out: written as debit on the account of who was paid.')">
    <a class="btn btn-outline-soft" href="{{ route('vouchers.index', ['kind' => $kind === 'receipt' ? 'payment' : 'receipt']) }}">{{ __($kind === 'receipt' ? 'Payment Vouchers' : 'Receipt Vouchers') }}</a>
    @if ($canManage)
        <a class="btn {{ $kind === 'receipt' ? 'btn-success' : 'btn-danger' }}" href="{{ route('vouchers.create', ['kind' => $kind]) }}"><x-icon name="plus" class="me-1" /> {{ __($kind === 'receipt' ? 'New Receipt' : 'New Payment') }}</a>
    @endif
</x-page-header>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 no-print">
            <div class="col-12 col-md-3"><label class="form-label small mb-1">{{ __('Search') }}</label><input type="search" class="form-control" name="q" value="{{ $f['q'] ?? '' }}" placeholder="{{ __('Number, details, person') }}"></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('Account of') }}</label>
                <select class="form-select" name="party_type" data-plain><option value="">{{ __('All') }}</option>@foreach (Voucher::PARTIES as $k => $t)<option value="{{ $k }}" @selected(($f['party_type'] ?? '') === $k)>{{ __($t) }}</option>@endforeach</select></div>
            @include('partials.date-filter', ['from' => $f['from'] ?? null, 'to' => $f['to'] ?? null])
            <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
        </form>
        @if ($rows->isEmpty())
            <div class="empty-state"><div class="es-icon"><x-icon name="money-bill-wave" /></div><h2 class="h3">{{ __('Nothing here yet') }}</h2></div>
        @else
            <table class="table table-hover w-100">
                <thead><tr><th>{{ __('No.') }}</th><th>{{ __('Date') }}</th><th>{{ __('Account of') }}</th><th>{{ $kind === 'receipt' ? __('Received into') : __('Paid from') }}</th><th class="text-end">{{ __('Amount') }}</th><th class="text-end">{{ __('On his account') }}</th><th>{{ __('Container') }}</th><th>{{ __('Details') }}</th><th class="text-end no-print">{{ __('Actions') }}</th></tr></thead>
                <tbody>
                    @foreach ($rows as $v)
                        <tr class="{{ $v->isCancelled() ? 'text-decoration-line-through text-muted' : '' }}">
                            <td class="text-nowrap"><a href="{{ route('vouchers.show', ['kind' => $kind, 'id' => $v->id]) }}">{{ $v->number }}</a></td>
                            <td class="text-nowrap">{{ fmt_date($v->date) }}</td>
                            <td>{{ $v->partyLabel() }}@if ($v->person)<div class="small text-muted">{{ $v->person }}</div>@endif</td>
                            <td>{{ $v->moneyAccount->label() }}</td>
                            <td class="text-end text-nowrap fw-semibold {{ $kind === 'receipt' ? 'amt-in' : 'amt-out' }}" dir="ltr">{{ money($v->amount, $v->currency->code) }}</td>
                            <td class="text-end text-nowrap {{ $kind === 'receipt' ? 'amt-in' : 'amt-out' }}" dir="ltr">{{ money($v->party_amount, $v->partyCurrency->code) }}</td>
                            <td>{{ $v->container?->code }}</td>
                            <td>{{ $v->description }}</td>
                            <td class="text-end text-nowrap no-print"><div class="act-group">@unless ($v->isCancelled())<a class="btn-act act-whatsapp" href="{{ route('vouchers.whatsapp', ['kind' => $kind, 'id' => $v->id]) }}" target="_blank" rel="noopener" title="{{ __('Send on WhatsApp') }}" aria-label="{{ __('Send on WhatsApp') }} {{ $v->number }}"><x-icon name="whatsapp" /></a>@endunless<x-act kind="receipt" :href="route('vouchers.show', ['kind' => $kind, 'id' => $v->id])" /></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $rows->links('partials.pagination') }}
        @endif
    </div>
</div>
@endsection
