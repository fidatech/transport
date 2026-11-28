@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($from) }} – {{ fmt_date($to) }}</div>@endsection

@section('content')
@include('reports._head')
<div class="card"><div class="card-body">
    @include('reports._filters')
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <h2 class="h6">{{ __('Container expenses') }}</h2>
            <table class="table w-100 keep-table">
                <thead><tr><th>{{ __('Expense') }}</th><th class="text-end">{{ __('Count') }}</th><th class="text-end">{{ __('Paid by agents') }}</th><th class="text-end">USD</th></tr></thead>
                <tbody>@forelse ($container as $row)<tr><td>{{ $row['label'] }}</td><td class="text-end">{{ $row['count'] }}</td><td class="text-end" dir="ltr">{{ money($row['by_agent']) }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@empty<tr><td colspan="4" class="text-muted">—</td></tr>@endforelse</tbody>
                <tfoot><tr class="fw-bold"><td colspan="3">{{ __('Total') }}</td><td class="text-end" dir="ltr">{{ money($total_container) }}</td></tr></tfoot>
            </table>
        </div>
        <div class="col-12 col-lg-6">
            <h2 class="h6">{{ __('Office expenses') }}</h2>
            <table class="table w-100 keep-table">
                <thead><tr><th>{{ __('Expense') }}</th><th class="text-end">{{ __('Count') }}</th><th class="text-end">USD</th></tr></thead>
                <tbody>@forelse ($office as $row)<tr><td>{{ $row['label'] }}</td><td class="text-end">{{ $row['count'] }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@empty<tr><td colspan="3" class="text-muted">—</td></tr>@endforelse</tbody>
                <tfoot><tr class="fw-bold"><td colspan="2">{{ __('Total') }}</td><td class="text-end" dir="ltr">{{ money($total_office) }}</td></tr></tfoot>
            </table>
        </div>
    </div>
</div></div>
@endsection
