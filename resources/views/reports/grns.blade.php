@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($from) }} – {{ fmt_date($to) }}</div>@endsection

@section('content')
@include('reports._head')
<div class="card"><div class="card-body">
    @include('reports._filters')
    <table class="table table-hover w-100">
        <thead><tr><th>{{ __('GRN') }}</th><th>{{ __('Date') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Warehouse') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">{{ __('Handed over') }}</th><th>{{ __('Status') }}</th><th class="text-end">{{ __('Rent') }}</th><th class="text-end">{{ __('Rent (USD)') }}</th></tr></thead>
        <tbody>
            @forelse ($rows as $g)
                <tr class="{{ $g->status === 'cancelled' ? 'text-decoration-line-through text-muted' : '' }}">
                    <td><a href="{{ route('grns.show', ['id' => $g->id]) }}">{{ $g->number }}</a></td><td>{{ fmt_date($g->date) }}</td><td>{{ $g->customer->label() }}</td><td>{{ $g->warehouse->name }}</td>
                    <td class="text-end">{{ number_format($g->totalCartons()) }}</td><td class="text-end">{{ number_format($g->deliveredCartons()) }}</td><td>{{ $g->statusLabel() }}</td>
                    <td class="text-end" dir="ltr">{{ (float) $g->rent_amount ? money($g->rent_amount, $g->rentCurrency?->code) : '' }}</td><td class="text-end" dir="ltr">{{ (float) $g->rent_base ? money($g->rent_base) : '' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">{{ __('Nothing here yet') }}</td></tr>
            @endforelse
        </tbody>
        @if ($rows->isNotEmpty())<tfoot><tr class="fw-bold"><td colspan="8">{{ __('Total rent') }}</td><td class="text-end" dir="ltr">{{ money(Num::sum($rows->where('status', '!=', 'cancelled')->pluck('rent_base'))) }}</td></tr></tfoot>@endif
    </table>
</div></div>
@endsection
