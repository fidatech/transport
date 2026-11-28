@extends('layouts.app', ['title' => __('Salaries')])

@section('content')
<x-page-header :title="$payroll ? __('Salaries').' '.$payroll->month.' · '.$payroll->number : __('Salaries of this month, before they are paid')" icon="money-check-dollar" :crumbs="[[__('Salaries'), route('payroll.index')], [$payroll?->number ?? __('Preview')]]" :subtitle="$branch?->name">
    <a class="btn btn-outline-soft" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print') }}</a>
</x-page-header>

<div class="card mb-3"><div class="card-body">@include('hr.payroll-sheet')</div></div>

<div class="card">
    <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Salary tax in force') }}</h2></div>
    <div class="card-body">
        <table class="table w-100">
            <thead><tr><th>{{ __('Salary of a month above (AFN)') }}</th><th class="text-end">{{ __('Percent of the part above it') }}</th><th class="text-end">{{ __('Plus (AFN)') }}</th><th>{{ __('In force from') }}</th></tr></thead>
            <tbody>
                @foreach ($brackets as $bracket)
                    <tr><td>{{ money($bracket->from_amount) }}</td><td class="text-end">{{ \App\Support\Num::format($bracket->percent, 2, true) }}%</td><td class="text-end">{{ money($bracket->fixed) }}</td><td>{{ fmt_date($bracket->effective_from) }}</td></tr>
                @endforeach
            </tbody>
        </table>
        <p class="text-muted small mb-0">{{ __('Check this table against the official gazette before the first payroll.') }}</p>
    </div>
</div>
@endsection
