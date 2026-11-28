@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($to) }}</div>@endsection

@section('content')
@include('reports._head', ['subtitle' => __('On :date', ['date' => fmt_date($to)])])
<div class="card"><div class="card-body">
    @include('reports._filters', ['single' => true])
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <table class="table w-100 keep-table">
                <thead><tr><th>{{ __('Assets') }}</th><th class="text-end">USD</th></tr></thead>
                <tbody>@foreach ($assets as $row)<tr><td>{{ $row['label'] }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@endforeach</tbody>
                <tfoot><tr class="fw-bold"><td>{{ __('Total assets') }}</td><td class="text-end" dir="ltr">{{ money($total_assets) }}</td></tr></tfoot>
            </table>
        </div>
        <div class="col-12 col-lg-6">
            <table class="table w-100 keep-table">
                <thead><tr><th>{{ __('Liabilities') }}</th><th class="text-end">USD</th></tr></thead>
                <tbody>@forelse ($liabilities as $row)<tr><td>{{ $row['label'] }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@empty<tr><td colspan="2" class="text-muted">—</td></tr>@endforelse</tbody>
                <tfoot><tr class="fw-bold"><td>{{ __('Total liabilities') }}</td><td class="text-end" dir="ltr">{{ money($total_liabilities) }}</td></tr></tfoot>
            </table>
            <table class="table w-100 keep-table">
                <thead><tr><th>{{ __('Capital') }}</th><th class="text-end">USD</th></tr></thead>
                <tbody>@forelse ($equity as $row)<tr><td>{{ $row['label'] }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@empty<tr><td colspan="2" class="text-muted">—</td></tr>@endforelse</tbody>
                <tfoot><tr class="fw-bold"><td>{{ __('Total capital') }}</td><td class="text-end" dir="ltr">{{ money($total_equity) }}</td></tr>
                    <tr class="fw-bold"><td>{{ __('Liabilities and capital') }}</td><td class="text-end" dir="ltr">{{ money(Num::add($total_liabilities, $total_equity)) }}</td></tr></tfoot>
            </table>
        </div>
    </div>
    @php $diff = Num::money(Num::sub($total_assets, Num::add($total_liabilities, $total_equity))); @endphp
    @if (! Num::isZero($diff))<div class="alert alert-warning small mb-0">{{ __('Difference') }}: <span dir="ltr">{{ money($diff) }}</span></div>@endif
</div></div>
@endsection
