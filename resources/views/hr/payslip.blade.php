@extends('layouts.print', ['title' => __('Payslip')])

@section('content')
<h2 class="h5">{{ __('Payslip') }} · {{ $line->payroll->month }} · {{ $line->payroll->number }}</h2>
<table class="table w-100">
    <tbody>
        <tr><th>{{ __('Employee') }}</th><td>{{ $line->employee->name }} · {{ $line->employee->code }}</td></tr>
        <tr><th>{{ __('Designation') }}</th><td>{{ $line->employee->designation?->label() }}</td></tr>
        <tr><th>{{ __('Branch') }}</th><td>{{ $branch?->name }}</td></tr>
        <tr><th>{{ __('Salary of a month (USD)') }}</th><td>{{ money($line->salary) }}</td></tr>
        <tr><th>{{ __('Days absent (not paid)') }}</th><td>{{ $line->days_absent }}</td></tr>
        <tr><th>{{ __('Salaries') }}</th><td>{{ money($line->gross) }}</td></tr>
        <tr><th>{{ __('Salary tax') }}</th><td>{{ money($line->tax) }}</td></tr>
        <tr><th>{{ __('Paid') }}</th><td><strong>{{ money($line->net) }} USD</strong></td></tr>
    </tbody>
</table>
<div class="d-flex justify-content-between mt-5 small"><span>{{ __('Signature') }} ({{ __('Employee') }}): ____________</span><span>{{ __('Signature and stamp') }}: ____________</span></div>
@endsection
