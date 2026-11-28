@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date($from) }} – {{ fmt_date($to) }}</div>@endsection

@section('content')
@include('reports._head')
<div class="card"><div class="card-body">
    @include('reports._filters')
    <table class="table w-100 keep-table" style="max-width:760px">
        <tbody>
            <tr class="table-light"><th colspan="2">{{ __('Income') }}</th></tr>
            @foreach ($income as $row)<tr><td class="ps-4">{{ $row['label'] }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@endforeach
            <tr class="fw-bold"><td>{{ __('Total income') }}</td><td class="text-end" dir="ltr">{{ money($total_income) }}</td></tr>
            <tr class="table-light"><th colspan="2">{{ __('Container expenses') }}</th></tr>
            @foreach ($container as $row)<tr><td class="ps-4">{{ $row['label'] }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@endforeach
            <tr class="fw-bold"><td>{{ __('Total container expenses') }}</td><td class="text-end" dir="ltr">{{ money($total_container) }}</td></tr>
            <tr class="fw-bold"><td>{{ __('Gross profit') }}</td><td class="text-end {{ Num::isNegative($gross) ? 'text-danger' : '' }}" dir="ltr">{{ money($gross) }}</td></tr>
            <tr class="table-light"><th colspan="2">{{ __('Office expenses') }}</th></tr>
            @foreach ($office as $row)<tr><td class="ps-4">{{ $row['label'] }}</td><td class="text-end" dir="ltr">{{ money($row['amount']) }}</td></tr>@endforeach
            <tr class="fw-bold"><td>{{ __('Total office expenses') }}</td><td class="text-end" dir="ltr">{{ money($total_office) }}</td></tr>
            <tr class="fw-bold fs-5"><td>{{ __('Net profit or loss') }}</td><td class="text-end {{ Num::isNegative($net) ? 'text-danger' : 'text-success' }}" dir="ltr">{{ money($net) }}</td></tr>
        </tbody>
    </table>
</div></div>
@endsection
