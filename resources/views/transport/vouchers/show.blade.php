@php
    use App\Models\Voucher;
    use App\Support\Num;
    $v = $voucher;
    $name = __(Voucher::KINDS[$v->kind]);
    $print = request()->boolean('print');
@endphp
@extends($print ? 'layouts.print' : 'layouts.app', ['title' => $name.' '.$v->number])

@section('doc')
    <h2>{{ $v->kind === 'receipt' ? __('Receipt voucher') : __('Payment voucher') }}</h2>
    <div dir="ltr">{{ $v->number }}</div>
    <div>{{ fmt_date($v->date) }}</div>
@endsection

@section('content')
@unless ($print)
    <x-page-header :title="$name.' '.$v->number" :icon="$v->kind === 'receipt' ? 'arrow-down' : 'arrow-up'" :crumbs="[[__($v->kind === 'receipt' ? 'Receipt Vouchers' : 'Payment Vouchers'), route('vouchers.index', ['kind' => $v->kind])], [$v->number]]">
        @unless ($v->isCancelled())
            <a class="btn btn-whatsapp" href="{{ route('vouchers.whatsapp', ['kind' => $v->kind, 'id' => $v->id]) }}" target="_blank" rel="noopener" title="{{ $waPhone ? __('Send to :phone', ['phone' => $waPhone]) : __('No WhatsApp number: choose the chat in WhatsApp') }}"><x-icon name="whatsapp" class="me-1" /> {{ __('WhatsApp') }}</a>
        @endunless
        <a class="btn btn-primary" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print') }}</a>
        @if ($canManage && ! $v->isCancelled())
            <form method="POST" action="{{ route('vouchers.destroy', ['kind' => $v->kind, 'id' => $v->id]) }}" data-confirm="{{ __('Cancel this? It stays on the list, crossed out.') }}" data-confirm-ok="{{ __('Cancel it') }}">@csrf @method('DELETE')<button class="btn btn-outline-danger" type="submit"><x-icon name="ban" class="me-1" /> {{ __('Cancel') }}</button></form>
        @endif
    </x-page-header>
@endunless

<div class="card"><div class="card-body">
    @if ($v->isCancelled())<div class="alert alert-danger py-2">{{ __('Cancelled') }}</div>@endif
    <table class="table table-bordered w-100 keep-table">
        <tbody>
            <tr><th style="width:34%">{{ $v->kind === 'receipt' ? __('Received from') : __('Paid to') }}</th><td><strong>{{ $party?->name }}</strong> <span class="text-muted">{{ $party?->code }}</span>@if ($party?->phone) · <span dir="ltr">{{ $party->phone }}</span>@endif</td></tr>
            <tr><th>{{ __('Amount') }}</th><td class="fs-5 fw-bold {{ $v->kind === 'receipt' ? 'amt-in' : 'amt-out' }}" dir="ltr">{{ money($v->amount, $v->currency->code) }}</td></tr>
            @if ($v->currency_id !== $v->party_currency_id)
                <tr><th>{{ __('Written on the account') }}</th><td dir="ltr">{{ money($v->party_amount, $v->partyCurrency->code) }} <span class="text-muted small">(1 USD = {{ rtrim(rtrim(number_format((float) $v->exchange_rate, 6), '0'), '.') }} {{ $v->currency->code }} · 1 USD = {{ rtrim(rtrim(number_format((float) $v->party_rate, 6), '0'), '.') }} {{ $v->partyCurrency->code }})</span></td></tr>
            @endif
            <tr><th>{{ __('Value in USD') }}</th><td dir="ltr">{{ money($v->base_amount, 'USD') }}</td></tr>
            <tr><th>{{ $v->kind === 'receipt' ? __('Received into') : __('Paid from') }}</th><td>{{ $v->moneyAccount->label() }}</td></tr>
            @if ($v->container)<tr><th>{{ __('Container') }}</th><td>{{ $v->container->label() }}</td></tr>@endif
            @if ($v->person)<tr><th>{{ $v->kind === 'receipt' ? __('Brought by') : __('Taken by') }}</th><td>{{ $v->person }}</td></tr>@endif
            @if ($v->description)<tr><th>{{ __('Details') }}</th><td>{{ $v->description }}</td></tr>@endif
            <tr><th>{{ __('Balance after this') }}</th><td>
                @forelse ($balance['rows'] as $row)
                    @php $owes = Num::isPositive($row['balance']); @endphp
                    <span class="fw-bold me-2 {{ Num::isZero($row['balance']) ? '' : ($owes ? 'text-danger' : 'text-success') }}" dir="ltr">{{ $row['currency'] }} {{ $owes ? '-' : '' }}{{ money(Num::abs($row['balance'])) }}</span><span class="badge {{ $owes ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">{{ $owes ? __('owes') : __('in his favour') }}</span><br>
                @empty
                    {{ __('Nothing owed') }}
                @endforelse
            </td></tr>
            <tr><th>{{ __('User') }}</th><td>{{ $v->creator?->name }} · {{ $v->branch->name }}</td></tr>
        </tbody>
    </table>
    <div class="d-flex justify-content-between mt-5 small">
        <span>{{ __('Cashier') }}: ____________</span>
        <span>{{ $v->kind === 'receipt' ? __('Paid by') : __('Received by') }}: ____________</span>
        <span>{{ __('Signature and stamp') }}: ____________</span>
    </div>
</div></div>
@endsection
