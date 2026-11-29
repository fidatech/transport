@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($from) }} – {{ fmt_date($to) }}</div>@endsection

@section('content')
@php
    $all = Num::add($total_container, $total_office);
    $byAgent = Num::money(Num::sum(collect($container)->pluck('by_agent')));
    $table = function ($rows, $total, $withAgent) {
        $html = '';
        foreach ($rows as $row) {
            $pct = Num::isPositive($total) ? round((float) Num::div($row['amount'], $total) * 100, 1) : 0;
            $html .= '<tr><td>'.e($row['label']).'</td><td class="text-end">'.e($row['count']).'</td>'.($withAgent ? '<td class="text-end" dir="ltr">'.e(money($row['by_agent'])).'</td>' : '')
                .'<td class="text-end fw-semibold amt-out" dir="ltr">'.e(money($row['amount'])).'</td><td class="rp-share-cell" data-v="'.$pct.'"><span class="rp-share-bar" role="img" aria-label="'.$pct.'%"><span style="width:'.$pct.'%"></span></span><span class="small text-muted" dir="ltr">'.$pct.'%</span></td></tr>';
        }
        return $html;
    };
@endphp
@include('reports._head')
@include('reports._filters')

@include('reports._stats', ['stats' => [
    [__('All expenses'), money($all), null, null],
    [__('Container costs'), money($total_container), null, Num::isPositive($all) ? __(':pct% of all', ['pct' => round((float) Num::div($total_container, $all) * 100, 1)]) : null],
    [__('Paid by agents'), money($byAgent), 'warning', __('the company pays the agents back')],
    [__('Office expenses'), money($total_office), null, Num::isPositive($all) ? __(':pct% of all', ['pct' => round((float) Num::div($total_office, $all) * 100, 1)]) : null],
]])

<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 card-title mb-0">{{ __('Container costs') }}</h2></div>
            <div class="card-body">
                <table class="table table-hover w-100 rp-table" data-sortable>
                    <thead><tr><th>{{ __('Expense') }}</th><th class="text-end">{{ __('Count') }}</th><th class="text-end">{{ __('Paid by agents') }}</th><th class="text-end">USD</th><th>{{ __('Share') }}</th></tr></thead>
                    <tbody>@if (count($container)){!! $table($container, $total_container, true) !!}@else<tr><td colspan="5" class="text-center text-muted py-3">{{ __('No container costs in this period.') }}</td></tr>@endif</tbody>
                    <tfoot><tr class="fw-bold"><td>{{ __('Total') }}</td><td class="text-end">{{ collect($container)->sum('count') }}</td><td class="text-end" dir="ltr">{{ money($byAgent) }}</td><td class="text-end" dir="ltr">{{ money($total_container) }}</td><td></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header"><h2 class="h6 card-title mb-0">{{ __('Office expenses') }}</h2></div>
            <div class="card-body">
                <table class="table table-hover w-100 rp-table" data-sortable>
                    <thead><tr><th>{{ __('Expense') }}</th><th class="text-end">{{ __('Count') }}</th><th class="text-end">USD</th><th>{{ __('Share') }}</th></tr></thead>
                    <tbody>@if (count($office)){!! $table($office, $total_office, false) !!}@else<tr><td colspan="4" class="text-center text-muted py-3">{{ __('No office expenses in this period.') }}</td></tr>@endif</tbody>
                    <tfoot><tr class="fw-bold"><td>{{ __('Total') }}</td><td class="text-end">{{ collect($office)->sum('count') }}</td><td class="text-end" dir="ltr">{{ money($total_office) }}</td><td></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
