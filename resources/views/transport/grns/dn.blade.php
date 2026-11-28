@extends('layouts.print', ['title' => 'DN '.$dn->label()])

@php $grn = $dn->grn; @endphp

@section('doc')
    <h2>{{ __('Delivery Note') }}</h2>
    <div dir="ltr" class="fw-bold">{{ $dn->label() }}</div>
    <div>{{ fmt_date($dn->date) }}</div>
    <div class="paper-small">{{ __('Against GRN') }} <span dir="ltr">{{ $grn->number }}</span></div>
@endsection

@section('content')
@if ($dn->isCancelled())
    <div class="alert alert-danger text-center fw-bold">{{ __('CANCELLED') }} · {{ fmt_date($dn->cancelled_at) }}@if ($dn->cancel_reason) · {{ $dn->cancel_reason }}@endif</div>
@endif
<table class="table table-bordered w-100 keep-table mb-3">
    <tbody>
        <tr><th style="width:22%">{{ __('Customer') }}</th><td>{{ $grn->customer->label() }}@if ($grn->customer->phone) · <span dir="ltr">{{ $grn->customer->phone }}</span>@endif</td>
            <th style="width:18%">{{ __('Warehouse') }}</th><td>{{ $grn->warehouse->name }}@if ($grn->warehouse->location)<div class="small">{{ $grn->warehouse->location }}</div>@endif</td></tr>
        <tr><th>{{ __('Received by') }}</th><td>{{ $dn->received_by ?: '—' }} <span dir="ltr">{{ $dn->receiver_phone }}</span></td>
            <th>{{ __('Vehicle') }}</th><td dir="ltr">{{ $dn->vehicle ?: '—' }}</td></tr>
        <tr><th>{{ __('Driver') }}</th><td>{{ $dn->driver_name ?: '—' }} <span dir="ltr">{{ $dn->driver_phone }}</span></td>
            <th>{{ __('Handed over by') }}</th><td>{{ $dn->deliverer?->name }}</td></tr>
    </tbody>
</table>

<table class="table w-100 keep-table">
    <thead><tr><th>#</th><th>{{ __('Container') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('On the GRN') }}</th><th class="text-end">{{ __('Cartons on this DN') }}</th><th class="text-end">{{ __('Left on the GRN') }}</th></tr></thead>
    <tbody>
        @foreach ($dn->lines as $row)
            @php $line = $row->line; $item = $line->item; @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->container->code }}@if ($item->container->number)<div class="small" dir="ltr">{{ $item->container->number }}</div>@endif</td>
                <td>{{ $item->mark }}</td>
                <td>{{ $item->description }}</td>
                <td class="text-end">{{ number_format($line->cartons) }}</td>
                <td class="text-end fw-bold fs-6">{{ number_format($row->cartons) }}</td>
                <td class="text-end">{{ number_format($left[$line->id] ?? $line->remaining()) }}</td>
            </tr>
        @endforeach
        <tr class="fw-bold"><td colspan="5">{{ __('Total cartons') }}</td><td class="text-end fs-6">{{ number_format($dn->cartons()) }}</td><td class="text-end">{{ number_format(array_sum($left)) }}</td></tr>
    </tbody>
</table>
@if ($dn->note)<p class="small"><strong>{{ __('Note') }}:</strong> {{ $dn->note }}</p>@endif
<p class="small text-muted">{{ __('The goods above left the warehouse in good order and were received in full by the person who signs below.') }}</p>

@endsection

@section('sign')
    <div>{{ __('Warehouse manager') }}</div>
    <div>{{ __('Driver') }}</div>
    <div>{{ __('Received by (customer)') }}</div>
@endsection
