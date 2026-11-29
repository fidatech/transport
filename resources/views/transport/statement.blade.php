@php
    use App\Support\Num;
    $print = request()->boolean('print');
    $back = ['customer' => [__('Customers'), route('customers.show', ['id' => $party->id])], 'agent' => [__('Agents'), route('agents.show', ['id' => $party->id])], 'employee' => [__('Employees'), route('employees.index')]][$type];
@endphp
@extends($print ? 'layouts.print' : 'layouts.app', ['title' => __('Statement').' · '.$party->name])

@section('doc')
    <h2>{{ __('Statement of account') }}</h2>
    <div>{{ $party->name }} · {{ $party->code }}</div>
    <div>{{ fmt_date($from) }} – {{ fmt_date($to) }}</div>
@endsection

@php
    // a balance on the books: above zero he owes (red, بنام), below zero it is in his favour (green, جمع)
    $tone = fn ($v) => \App\Support\Num::isZero($v) ? 'amt-zero' : (\App\Support\Num::isPositive($v) ? 'amt-out' : 'amt-pos');
@endphp
@section('content')
<x-page-header :title="__('Statement').' · '.$party->name" icon="file-lines" :crumbs="[[$back[0], $back[1]], [__('Statement')]]" :subtitle="__('Debit: charges and money paid to him. Credit: money received from him, and what he paid for us.')">
    <a class="btn btn-outline-soft" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print') }}</a>
</x-page-header>

<div class="card mb-3 no-print"><div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
        @include('partials.date-filter')
        @if ($currencies->count() > 1)
            <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('Currency') }}</label><select class="form-select" name="currency" data-plain><option value="">{{ __('All') }}</option>@foreach ($currencies as $cur)<option value="{{ $cur->id }}" @selected((int) request('currency') === $cur->id)>{{ $cur->code }}</option>@endforeach</select></div>
        @endif
        <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
    </form>
</div></div>

@forelse ($sheets as $sheet)
    <div class="card mb-3">
        <div class="card-header"><h2 class="h5 card-title mb-0">{{ $sheet['account']->currency->code }} · {{ $sheet['account']->branch->name }}</h2></div>
        <div class="card-body">
            <table class="table table-hover w-100 keep-table">
                <thead><tr><th>{{ __('Date') }}</th><th>{{ __('No.') }}</th><th>{{ __('Details') }}</th><th class="text-end">{{ __('Debit') }}</th><th class="text-end">{{ __('Credit') }}</th><th class="text-end">{{ __('Balance') }}</th></tr></thead>
                <tbody>
                    <tr class="fw-semibold"><td colspan="5">{{ __('Balance before :date', ['date' => fmt_date($from)]) }}</td><td class="text-end text-nowrap {{ $tone($sheet['opening']) }}" dir="ltr">{{ money($sheet['opening']) }}</td></tr>
                    @foreach ($sheet['rows'] as $row)
                        <tr>
                            <td class="text-nowrap">{{ fmt_date($row['line']->date) }}</td>
                            <td class="text-nowrap">{{ $row['line']->entry->number }}</td>
                            <td>{{ $row['line']->memo ?: $row['line']->entry->description }}</td>
                            <td class="text-end text-nowrap amt-out" dir="ltr">{{ Num::isZero($row['line']->debit) ? '' : money($row['line']->debit) }}</td>
                            <td class="text-end text-nowrap amt-pos" dir="ltr">{{ Num::isZero($row['line']->credit) ? '' : money($row['line']->credit) }}</td>
                            <td class="text-end text-nowrap {{ $tone($row['balance']) }}" dir="ltr">{{ money($row['balance']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold"><td colspan="3">{{ __('Total') }}</td><td class="text-end amt-out" dir="ltr">{{ money($sheet['debit']) }}</td><td class="text-end amt-pos" dir="ltr">{{ money($sheet['credit']) }}</td><td class="text-end {{ $tone($sheet['closing']) }}" dir="ltr">{{ money($sheet['closing'], $sheet['account']->currency->code) }}</td></tr>
                </tfoot>
            </table>
            <p class="small text-muted mb-0">{{ Num::isPositive($sheet['closing']) ? __('A balance more than zero is owed to the company.') : (Num::isNegative($sheet['closing']) ? __('A balance less than zero is owed by the company.') : __('Nothing owed')) }}</p>
        </div>
    </div>
@empty
    <div class="card"><div class="card-body"><div class="empty-state"><div class="es-icon"><x-icon name="file-lines" /></div><h2 class="h3">{{ __('Nothing here yet') }}</h2></div></div></div>
@endforelse

<div class="card"><div class="card-body d-flex flex-wrap gap-4">
    <strong>{{ __('Balance today') }}</strong>
    @foreach ($balance['rows'] as $row)<span class="{{ $tone($row['balance']) }}" dir="ltr">{{ $row['currency'] }} {{ money($row['balance']) }}</span>@endforeach
    <span class="ms-auto">{{ __('All in USD') }}: <strong class="{{ $tone($balance['base']) }}" dir="ltr">{{ money($balance['base'], 'USD') }}</strong></span>
</div></div>
@endsection
