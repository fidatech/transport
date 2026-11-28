@extends('layouts.print', ['title' => 'GRN '.$grn->number])

@section('doc')
    <h2>{{ __('Goods Release Note') }}</h2>
    <div dir="ltr">{{ $grn->number }}</div>
    <div>{{ fmt_date($grn->date) }}</div>
@endsection

@section('content')
<table class="table table-bordered w-100 keep-table mb-3">
    <tbody>
        <tr><th style="width:25%">{{ __('Customer') }}</th><td>{{ $grn->customer->label() }}@if ($grn->customer->phone) · <span dir="ltr">{{ $grn->customer->phone }}</span>@endif</td></tr>
        <tr><th>{{ __('Receiver') }}</th><td>{{ $grn->receiver_name }} <span dir="ltr">{{ $grn->receiver_phone }}</span></td></tr>
        <tr><th>{{ __('Warehouse') }}</th><td>{{ $grn->warehouse->name }}@if ($grn->warehouse->location) · {{ $grn->warehouse->location }}@endif @if ($grn->warehouse->manager) · {{ __('Warehouse manager') }}: {{ $grn->warehouse->manager->name }}@endif</td></tr>
        <tr><th>{{ __('Warehouse rent') }}</th><td dir="ltr">@if ((float) $grn->rent_amount){{ money($grn->rent_amount, $grn->rentCurrency?->code) }} · {{ $grn->rentAccount ? __('Paid at the office') : __('Written on his account') }}@else — @endif</td></tr>
    </tbody>
</table>
<table class="table w-100 keep-table">
    <thead><tr><th>#</th><th>{{ __('Container') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Cartons allowed') }}</th><th class="text-end">{{ __('Handed over') }}</th></tr></thead>
    <tbody>
        @foreach ($grn->lines as $line)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $line->item->container->code }}@if ($line->item->container->number) · <span dir="ltr">{{ $line->item->container->number }}</span>@endif</td><td>{{ $line->item->mark }}</td><td>{{ $line->item->description }}</td><td class="text-end fw-bold">{{ number_format($line->cartons) }}</td><td class="text-end">{{ $line->delivered ? number_format($line->delivered) : '' }}</td></tr>
        @endforeach
        <tr class="fw-bold"><td colspan="4">{{ __('Total') }}</td><td class="text-end">{{ number_format($grn->totalCartons()) }}</td><td class="text-end">{{ $grn->deliveredCartons() ? number_format($grn->deliveredCartons()) : '' }}</td></tr>
    </tbody>
</table>
@if ($grn->notes)<p class="small">{{ $grn->notes }}</p>@endif
<p class="small text-muted">{{ __('The warehouse manager hands over the goods written above, and no more. Goods not taken stay in the warehouse until the office closes this GRN.') }}</p>
<div class="d-flex justify-content-between mt-5 small">
    <span>{{ __('Issued by (office)') }}: ____________</span>
    <span>{{ __('Warehouse manager') }}: ____________</span>
    <span>{{ __('Received by (customer)') }}: ____________</span>
</div>
@endsection
