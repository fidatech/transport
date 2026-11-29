@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($to) }}</div>@endsection

@section('content')
@include('reports._head', ['subtitle' => __('On :date', ['date' => fmt_date($to)])])
@include('reports._filters', ['single' => true])
@php $diff = Num::money(Num::sub($total_assets, Num::add($total_liabilities, $total_equity))); @endphp

@include('reports._stats', ['stats' => [
    [__('Total assets'), money($total_assets), null, __('what the company has')],
    [__('Total liabilities'), money($total_liabilities), null, __('what the company owes')],
    [__('Total capital'), money($total_equity), Num::isNegative($total_equity) ? 'danger' : null, __('assets less liabilities')],
    [Num::isZero($diff) ? __('The books balance') : __('Difference'), Num::isZero($diff) ? '✓' : money($diff), Num::isZero($diff) ? 'success' : 'danger', Num::isZero($diff) ? __('assets = liabilities + capital') : __('assets and liabilities + capital do not agree')],
]])

@php
    $section = function ($title, $rows, $totalLabel, $total) {
        $html = '<table class="table w-100 keep-table rp-statement"><thead><tr><th>'.e($title).'</th><th class="text-end">USD</th></tr></thead><tbody>';
        foreach ($rows as $row) { $html .= '<tr><td>'.e($row['label']).'</td><td class="text-end" dir="ltr">'.e(money($row['amount'])).'</td></tr>'; }
        if (! $rows) { $html .= '<tr><td colspan="2" class="text-muted">—</td></tr>'; }
        return $html.'</tbody><tfoot><tr class="rp-sub"><td>'.e($totalLabel).'</td><td class="text-end" dir="ltr">'.e(money($total)).'</td></tr></tfoot></table>';
    };
@endphp
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            {!! $section(__('Assets'), $assets, __('Total assets'), $total_assets) !!}
        </div></div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            {!! $section(__('Liabilities'), $liabilities, __('Total liabilities'), $total_liabilities) !!}
            {!! $section(__('Capital'), $equity, __('Total capital'), $total_equity) !!}
            <div class="rp-grand"><span>{{ __('Liabilities and capital') }}</span><strong dir="ltr">{{ money(Num::add($total_liabilities, $total_equity)) }}</strong></div>
        </div></div>
    </div>
</div>
@endsection
