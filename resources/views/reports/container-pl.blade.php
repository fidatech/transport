@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php
    use App\Models\Container; use App\Support\Num;
    $kindTotals = $kinds->map(fn ($k) => [$k->label(), Num::money(Num::sum($rows->map(fn ($r) => $r['kinds'][$k->id] ?? 0)))])->sortByDesc(fn ($x) => (float) $x[1])->values();
    $margin = Num::isPositive($income) ? round((float) Num::div($profit, $income) * 100, 1) : null;
    $cbm = $rows->sum(fn ($r) => (float) $r['container']->cbm_total);
    $best = $rows->sortByDesc(fn ($r) => (float) $r['profit'])->first();
    $worst = $rows->filter(fn ($r) => Num::isPositive($r['income']))->sortBy(fn ($r) => (float) $r['profit'])->first();
@endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ ! empty($f['from']) ? fmt_date($from).' – '.fmt_date($to) : __('All') }}</div>@endsection

@section('filters')
    <div class="rp-field"><label class="form-label small mb-1" for="rf-status">{{ __('Status') }}</label><select class="form-select" id="rf-status" name="status" data-plain><option value="">{{ __('All') }}</option>@foreach (Container::STATUSES as $k => $t)<option value="{{ $k }}" @selected(($f['status'] ?? '') === $k)>{{ __($t) }}</option>@endforeach</select></div>
    <div class="rp-field"><label class="form-label small mb-1" for="rf-origin">{{ __('From country') }}</label><select class="form-select" id="rf-origin" name="origin" data-plain><option value="">{{ __('All') }}</option>@foreach (Container::COUNTRIES as $c)<option value="{{ $c }}" @selected(($f['origin'] ?? '') === $c)>{{ __($c) }}</option>@endforeach</select></div>
@endsection

@section('content')
@include('reports._head', ['subtitle' => ! empty($f['from']) || ! empty($f['to']) ? fmt_date($from).' – '.fmt_date($to) : __('All containers')])
@include('reports._filters', ['anyTime' => true])

@include('reports._stats', ['stats' => [
    [__('Freight income'), money($income), null, __(':count containers', ['count' => $rows->count()]).' · '.number_format($cbm, 1).' CBM'],
    [__('Container costs'), money($cost), null, Num::isPositive($income) ? __(':pct% of income', ['pct' => round((float) Num::div($cost, $income) * 100, 1)]) : null],
    [__('Profit'), money($profit), Num::isNegative($profit) ? 'danger' : 'success', $margin !== null ? __('Margin :pct%', ['pct' => $margin]) : null],
    [__('Profit per container'), $rows->count() ? money(Num::div($profit, $rows->count())) : '—', null, $best ? __('Best: :code', ['code' => $best['container']->code]).($worst && $worst !== $best ? ' · '.__('Lowest: :code', ['code' => $worst['container']->code]) : '') : null],
]])

<div class="row g-3">
    <div class="col-12">
        <div class="card h-100">
            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h2 class="h6 card-title mb-0">{{ __('Profit of every container') }}</h2>
                @if ($kinds->isNotEmpty())
                    <button type="button" class="btn btn-sm btn-outline-soft no-print" data-toggle-class="show-kinds" data-target="#pl-table" aria-pressed="false" aria-controls="pl-table"><x-icon name="table-columns" class="me-1" /> {{ __('Costs by kind') }}</button>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-hover w-100 rp-table" id="pl-table" data-sortable>
                    <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Status') }}</th><th class="text-end">CBM</th><th class="text-end">{{ __('Income') }}</th><th class="text-end">{{ __('Costs') }}</th><th class="text-end">{{ __('Profit') }}</th><th class="text-end">{{ __('Margin') }}</th>
                        @foreach ($kinds as $k)<th class="text-end rp-kind">{{ $k->label() }}</th>@endforeach</tr></thead>
                    <tbody>
                        @forelse ($rows as $r)
                            @php $c = $r['container']; @endphp
                            <tr>
                                <td data-v="{{ $c->id }}"><a class="fw-semibold" href="{{ route('containers.show', ['id' => $c->id]) }}">{{ $c->code }}</a><div class="small text-muted" dir="ltr">{{ $c->number ?: $c->truck_number }}</div></td>
                                <td><span class="badge bg-{{ Container::TONES[$c->status] ?? 'secondary' }}-subtle text-{{ Container::TONES[$c->status] ?? 'secondary' }}">{{ $c->statusLabel() }}</span></td>
                                <td class="text-end" dir="ltr">{{ number_format((float) $c->cbm_total, 1) }}</td>
                                <td class="text-end" dir="ltr">{{ money($r['income']) }}</td>
                                <td class="text-end" dir="ltr">{{ money($r['cost']) }}</td>
                                <td class="text-end fw-semibold {{ Num::isNegative($r['profit']) ? 'text-danger' : 'text-success' }}" dir="ltr">{{ money($r['profit']) }}</td>
                                <td class="text-end" data-v="{{ $r['margin'] ?? -999 }}">@if ($r['margin'] !== null)<span class="rp-margin {{ $r['margin'] < 0 ? 'is-neg' : '' }}"><span class="rp-margin-bar"><span style="width: {{ min(100, abs($r['margin'])) }}%"></span></span><span dir="ltr">{{ $r['margin'] }}%</span></span>@endif</td>
                                @foreach ($kinds as $k)<td class="text-end rp-kind" dir="ltr">{{ isset($r['kinds'][$k->id]) ? money($r['kinds'][$k->id]) : '' }}</td>@endforeach
                            </tr>
                        @empty
                            <tr><td colspan="{{ 7 + $kinds->count() }}" class="text-center text-muted py-4">{{ __('No containers in this period.') }}</td></tr>
                        @endforelse
                    </tbody>
                    @if ($rows->isNotEmpty())
                        <tfoot><tr class="fw-bold"><td colspan="2">{{ __('Total') }}</td><td class="text-end" dir="ltr">{{ number_format($cbm, 1) }}</td><td class="text-end" dir="ltr">{{ money($income) }}</td><td class="text-end" dir="ltr">{{ money($cost) }}</td>
                            <td class="text-end {{ Num::isNegative($profit) ? 'text-danger' : 'text-success' }}" dir="ltr">{{ money($profit) }}</td><td class="text-end" dir="ltr">{{ $margin !== null ? $margin.'%' : '' }}</td>
                            @foreach ($kinds as $k)<td class="text-end rp-kind" dir="ltr">{{ money(Num::sum($rows->map(fn ($r) => $r['kinds'][$k->id] ?? 0))) }}</td>@endforeach</tr></tfoot>
                    @endif
                </table>
                </div>
            </div>
        </div>
    </div>
    @if ($kindTotals->isNotEmpty())
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h2 class="h6 card-title mb-0">{{ __('Where the costs went') }}</h2></div>
                <div class="card-body">@include('reports._shares', ['rows' => $kindTotals, 'total' => $cost, 'tone' => 'warning', 'columns' => true])</div>
            </div>
        </div>
    @endif
</div>
@endsection
