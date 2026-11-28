@php
    use App\Models\ContainerItem;
    use App\Support\Num;
    $c = $container;
    $names = ['invoice' => 'Commercial Invoice', 'packing' => 'Packing List', 'samples' => 'Sample List', 'loading' => 'Loading List'];
    $name = __($names[$paper]);
    $items = $paper === 'samples' ? $c->items->sortByDesc('sample_taken')->values() : $c->items;
    $party = function ($p) {
        if (! $p) {
            return null;
        }

        return array_filter([$p->name, $p->address, $p->phone ? __('Phone').': '.$p->phone : null, $p->fax ? 'Fax: '.$p->fax : null, $p->postal_code ? __('Postal code').': '.$p->postal_code : null, $p->tax_no ? 'NTN: '.$p->tax_no : null]);
    };
@endphp
@extends('layouts.print', ['title' => $name.' · '.$c->code])

@section('doc')
    <h2>{{ $name }}</h2>
    <div dir="ltr">{{ $c->code }}@if ($c->number) · {{ $c->number }}@endif</div>
    <div>{{ fmt_date($c->loading_date ?? $c->created_at) }}</div>
@endsection

@section('content')
<table class="table table-bordered w-100 keep-table mb-3">
    <tbody>
        <tr>
            <td style="width:33%;vertical-align:top"><strong>{{ __('Shipper') }}</strong><br>@foreach ($party($c->shipper) ?? [$c->agent?->name ?? '—'] as $line){{ $line }}<br>@endforeach</td>
            <td style="width:33%;vertical-align:top"><strong>{{ __('Consignee') }}</strong><br>@foreach ($party($c->consignee) ?? ['—'] as $line){{ $line }}<br>@endforeach</td>
            <td style="width:34%;vertical-align:top"><strong>{{ __('Notify party') }}</strong><br>@foreach ($party($c->notifyParty) ?? ['—'] as $line){{ $line }}<br>@endforeach</td>
        </tr>
        <tr>
            <td><strong>{{ __('Container') }}:</strong> <span dir="ltr">{{ $c->number ?: '—' }}</span> · {{ $c->size }}<br><strong>{{ __('Seal number') }}:</strong> <span dir="ltr">{{ $c->seal_number ?: '—' }}</span></td>
            <td><strong>{{ __('B/L number') }}:</strong> <span dir="ltr">{{ $c->bl_number ?: '—' }}</span><br><strong>{{ __('Ship line') }}:</strong> {{ $c->ship_line ?: '—' }}</td>
            <td><strong>{{ __('From') }}:</strong> {{ $c->loadingPort?->label() ?? trim($c->origin_city.' '.$c->origin_country) }}<br><strong>{{ __('To') }}:</strong> {{ $c->entryPort?->label() ?? __('Afghanistan') }}@if ($c->route) · {{ $c->route->label() }}@endif</td>
        </tr>
    </tbody>
</table>

@if ($paper === 'invoice')
    <table class="table w-100 keep-table">
        <thead><tr><th>#</th><th>{{ __('Mark') }}</th><th>{{ __('Description of goods') }}</th><th>{{ __('HS code') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">{{ __('Pieces') }}</th><th class="text-end">kg</th><th class="text-end">CBM</th><th class="text-end">{{ __('Value (USD)') }}</th></tr></thead>
        <tbody>
            @foreach ($items as $item)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $item->mark ?: $item->customer->mark }}</td><td>{{ $item->description }}</td><td dir="ltr">{{ $item->hs_code }}</td><td class="text-end">{{ number_format($item->cartons) }}</td><td class="text-end">{{ number_format($item->pieces) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $item->weight, 2) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $item->cbm, 3) }}</td><td class="text-end" dir="ltr">{{ money($item->goods_value) }}</td></tr>
            @endforeach
            <tr class="fw-bold"><td colspan="4">{{ __('Total') }}</td><td class="text-end">{{ number_format($totals['cartons']) }}</td><td class="text-end">{{ number_format($totals['pieces']) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $totals['weight'], 2) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $totals['cbm'], 3) }}</td><td class="text-end" dir="ltr">{{ money($totals['goods_value']) }}</td></tr>
        </tbody>
    </table>
@elseif ($paper === 'packing')
    <table class="table w-100 keep-table">
        <thead><tr><th>#</th><th>{{ __('Customer') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Description of goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">{{ __('Pieces') }}</th><th class="text-end">{{ __('Weight (kg)') }}</th><th class="text-end">CBM</th></tr></thead>
        <tbody>
            @foreach ($items as $item)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $item->customer->code }}</td><td>{{ $item->mark ?: $item->customer->mark }}</td><td>{{ $item->description }}</td><td class="text-end">{{ number_format($item->cartons) }}</td><td class="text-end">{{ number_format($item->pieces) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $item->weight, 2) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $item->cbm, 3) }}</td></tr>
            @endforeach
            <tr class="fw-bold"><td colspan="4">{{ __('Total') }}</td><td class="text-end">{{ number_format($totals['cartons']) }}</td><td class="text-end">{{ number_format($totals['pieces']) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $totals['weight'], 2) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $totals['cbm'], 3) }}</td></tr>
        </tbody>
    </table>
@elseif ($paper === 'samples')
    <table class="table w-100 keep-table">
        <thead><tr><th>#</th><th>{{ __('Customer') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Description of goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th>{{ __('Sample') }}</th><th>{{ __('Sample note') }}</th><th style="width:16%">{{ __('Checked by') }}</th></tr></thead>
        <tbody>
            @foreach ($items as $item)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $item->customer->name }}<div class="small">{{ $item->customer->code }}</div></td><td>{{ $item->mark ?: $item->customer->mark }}</td><td>{{ $item->description }}</td><td class="text-end">{{ number_format($item->cartons) }}</td><td>{{ $item->sample_taken ? __('Yes') : __('No') }}</td><td>{{ $item->sample_note }}</td><td></td></tr>
            @endforeach
        </tbody>
    </table>
@else
    @foreach ($items->groupBy('customer_id') as $set)
        @php $cu = $set->first()->customer; @endphp
        <h5>{{ $cu->label() }}@if ($cu->phone) · <span dir="ltr">{{ $cu->phone }}</span>@endif</h5>
        <table class="table w-100 keep-table">
            <thead><tr><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">CBM</th><th class="text-end">kg</th><th>{{ __('Rate') }}</th><th class="text-end">{{ __('Discount') }}</th><th class="text-end">{{ __('Total') }}</th><th class="text-end">USD</th></tr></thead>
            <tbody>
                @foreach ($set as $item)
                    <tr><td>{{ $item->description }}</td><td class="text-end">{{ number_format($item->cartons) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $item->cbm, 3) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $item->weight, 2) }}</td><td dir="ltr">{{ rtrim(rtrim(number_format((float) $item->rate, 4), '0'), '.') }} {{ $item->currency->code }} {{ __(ContainerItem::BASES[$item->basis] ?? '') }}</td><td class="text-end" dir="ltr">{{ Num::isPositive($item->discount) ? money($item->discount) : '' }}</td><td class="text-end" dir="ltr">{{ money($item->total, $item->currency->code) }}</td><td class="text-end" dir="ltr">{{ money($item->base_total) }}</td></tr>
                @endforeach
                <tr class="fw-bold"><td>{{ __('Total') }}</td><td class="text-end">{{ number_format($set->sum('cartons')) }}</td><td class="text-end" dir="ltr">{{ number_format((float) Num::sum($set->pluck('cbm')), 3) }}</td><td class="text-end" dir="ltr">{{ number_format((float) Num::sum($set->pluck('weight')), 2) }}</td><td colspan="3"></td><td class="text-end" dir="ltr">{{ money(Num::sum($set->pluck('base_total'))) }}</td></tr>
            </tbody>
        </table>
    @endforeach
    <table class="table w-100 keep-table"><tbody><tr class="fw-bold"><td>{{ __('Whole container') }}: {{ number_format($totals['cartons']) }} {{ __('cartons') }} · {{ number_format((float) $totals['cbm'], 3) }} CBM · {{ number_format((float) $totals['weight'], 2) }} kg</td><td class="text-end" dir="ltr">{{ money($totals['income'], 'USD') }}</td></tr></tbody></table>
@endif

<div class="d-flex justify-content-between mt-5 small">
    <span>{{ __('Prepared by') }}: ____________</span>
    <span>{{ __('Checked by') }}: ____________</span>
    <span>{{ __('Signature and stamp') }}: ____________</span>
</div>
@endsection
