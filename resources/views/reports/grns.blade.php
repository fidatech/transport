@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($from) }} – {{ fmt_date($to) }}</div>@endsection

@section('content')
@php
    $live = $rows->where('status', '!=', 'cancelled');
    $cartons = $live->sum(fn ($g) => $g->totalCartons());
    $out = $live->sum(fn ($g) => $g->deliveredCartons());
    $rent = Num::money(Num::sum($live->pluck('rent_base')));
    $tones = ['issued' => 'warning', 'partial' => 'info', 'delivered' => 'primary', 'closed' => 'success', 'cancelled' => 'secondary'];
@endphp
@include('reports._head')
@include('reports._filters')

@include('reports._stats', ['stats' => [
    [__('GRNs issued'), (string) $live->count(), null, __(':count not closed yet', ['count' => $live->whereIn('status', ['issued', 'partial', 'delivered'])->count()])],
    [__('Cartons released'), number_format($cartons), null, null],
    [__('Cartons handed over'), number_format($out), null, $cartons ? __(':pct% of released', ['pct' => round($out / $cartons * 100)]) : null],
    [__('Warehouse rent'), money($rent), 'success', null],
]])

<div class="card"><div class="card-body">
    <table class="table table-hover w-100 rp-table" data-sortable>
        <thead><tr><th>{{ __('GRN') }}</th><th>{{ __('Date') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Warehouse') }}</th><th class="text-end">{{ __('Cartons') }}</th><th>{{ __('Handed over') }}</th><th>{{ __('Status') }}</th><th class="text-end">{{ __('Rent (USD)') }}</th></tr></thead>
        <tbody>
            @forelse ($rows as $g)
                @php $total = $g->totalCartons(); $done = $g->deliveredCartons(); $p = $total ? round($done / $total * 100) : 0; @endphp
                <tr class="{{ $g->status === 'cancelled' ? 'text-decoration-line-through text-muted' : '' }}">
                    <td class="text-nowrap"><a class="fw-semibold" href="{{ route('grns.show', ['id' => $g->id]) }}">{{ $g->number }}</a></td>
                    <td class="text-nowrap" data-v="{{ $g->date?->format('Ymd') }}">{{ fmt_date($g->date) }}</td>
                    <td>{{ $g->customer->name }}<div class="small text-muted">{{ $g->customer->code }}</div></td>
                    <td>{{ $g->warehouse->name }}</td>
                    <td class="text-end">{{ number_format($total) }}</td>
                    <td data-v="{{ $p }}"><span class="rp-margin"><span class="rp-margin-bar"><span style="width: {{ $p }}%"></span></span><span dir="ltr">{{ number_format($done) }}</span></span></td>
                    <td><span class="badge bg-{{ $tones[$g->status] ?? 'secondary' }}-subtle text-{{ $tones[$g->status] ?? 'secondary' }}">{{ $g->statusLabel() }}</span></td>
                    <td class="text-end" dir="ltr">{{ (float) $g->rent_base ? money($g->rent_base) : '' }}@if ((float) $g->rent_amount && $g->rentCurrency && ! $g->rentCurrency->is_base)<div class="small text-muted">{{ money($g->rent_amount, $g->rentCurrency->code) }}</div>@endif</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">{{ __('No GRNs in this period.') }}</td></tr>
            @endforelse
        </tbody>
        @if ($rows->isNotEmpty())<tfoot><tr class="fw-bold"><td colspan="4">{{ __('Total') }}</td><td class="text-end">{{ number_format($cartons) }}</td><td dir="ltr">{{ number_format($out) }}</td><td></td><td class="text-end" dir="ltr">{{ money($rent) }}</td></tr></tfoot>@endif
    </table>
</div></div>
@endsection
