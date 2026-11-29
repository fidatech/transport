@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($from) }} – {{ fmt_date($to) }}</div>@endsection

@section('content')
@php
    $pct = fn ($v) => Num::isPositive($total_income) ? round((float) Num::div($v, $total_income) * 100, 1) : null;
    $line = fn ($label, $amount, $class = '') => '<tr class="'.$class.'"><td>'.e($label).'</td><td class="text-end" dir="ltr">'.e(money($amount)).'</td><td class="text-end text-muted small rp-pct" dir="ltr">'.(($p = $pct($amount)) !== null ? $p.'%' : '').'</td></tr>';
@endphp
@include('reports._head')
@include('reports._filters')

@include('reports._stats', ['stats' => [
    [__('Total income'), money($total_income), null, null],
    [__('Gross profit'), money($gross), Num::isNegative($gross) ? 'danger' : null, $pct($gross) !== null ? __('Margin :pct%', ['pct' => $pct($gross)]) : __('after container costs')],
    [__('Office expenses'), money($total_office), null, $pct($total_office) !== null ? __(':pct% of income', ['pct' => $pct($total_office)]) : null],
    [__('Net profit or loss'), money($net), Num::isNegative($net) ? 'danger' : 'success', $pct($net) !== null ? __('Margin :pct%', ['pct' => $pct($net)]) : null],
]])

<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100"><div class="card-body">
            <table class="table w-100 keep-table rp-statement">
                <thead><tr><th>{{ __('Account') }}</th><th class="text-end">USD</th><th class="text-end">{{ __('% of income') }}</th></tr></thead>
                <tbody>
                    <tr class="rp-sec"><th colspan="3">{{ __('Income') }}</th></tr>
                    @foreach ($income as $row){!! $line($row['label'], $row['amount']) !!}@endforeach
                    {!! $line(__('Total income'), $total_income, 'rp-sub') !!}
                    <tr class="rp-sec"><th colspan="3">{{ __('Container costs') }}</th></tr>
                    @forelse ($container as $row){!! $line($row['label'], $row['amount']) !!}@empty<tr><td colspan="3" class="text-muted">—</td></tr>@endforelse
                    {!! $line(__('Total container costs'), $total_container, 'rp-sub') !!}
                    {!! $line(__('Gross profit'), $gross, 'rp-key') !!}
                    <tr class="rp-sec"><th colspan="3">{{ __('Office expenses') }}</th></tr>
                    @forelse ($office as $row){!! $line($row['label'], $row['amount']) !!}@empty<tr><td colspan="3" class="text-muted">—</td></tr>@endforelse
                    {!! $line(__('Total office expenses'), $total_office, 'rp-sub') !!}
                </tbody>
                <tfoot>{!! $line(__('Net profit or loss'), $net, 'rp-total '.(Num::isNegative($net) ? 'is-neg' : 'is-pos')) !!}</tfoot>
            </table>
        </div></div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 card-title mb-0">{{ __('From every 100 of income') }}</h2></div>
            <div class="card-body">
                @php
                    $split = collect([[__('Container costs'), $total_container], [__('Office expenses'), $total_office]]);
                    if (Num::isPositive($net)) $split->push([__('Net profit'), $net]);
                @endphp
                @if (Num::isPositive($total_income))
                    <div class="rp-split" role="img" aria-label="{{ $split->map(fn ($s) => $s[0].' '.$pct($s[1]).'%')->implode(', ') }}">
                        @foreach ($split as $i => [$label, $amount])<span class="rp-split-{{ $i }}" style="width: {{ max(0, min(100, $pct($amount))) }}%"></span>@endforeach
                    </div>
                    <ul class="rp-legend">
                        @foreach ($split as $i => [$label, $amount])<li><span class="rp-dot rp-split-{{ $i }}"></span>{{ $label }} <strong dir="ltr">{{ $pct($amount) }}%</strong></li>@endforeach
                    </ul>
                @endif
                <h3 class="rp-mini-title">{{ __('Largest costs') }}</h3>
                @php $costs = collect($container)->merge($office)->sortByDesc(fn ($r) => (float) $r['amount'])->take(6)->map(fn ($r) => [$r['label'], $r['amount']]); @endphp
                @include('reports._shares', ['rows' => $costs, 'total' => Num::add($total_container, $total_office), 'tone' => 'warning'])
            </div>
        </div>
    </div>
</div>
@endsection
