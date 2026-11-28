@extends('layouts.app', ['title' => __('Payslips')])

@section('content')
<x-page-header :title="__('Payslips')" icon="file-invoice-dollar" :subtitle="$branch?->name" />

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 no-print">
            <div class="col-auto"><label class="form-label small mb-1" for="p-month">{{ __('Month (year-month)') }}</label><input type="text" class="form-control" id="p-month" name="month" value="{{ request('month') }}" placeholder="2026-11" dir="ltr"></div>
            <div class="col-auto"><button class="btn btn-primary" type="submit">{{ __('Show') }}</button></div>
        </form>
        <table class="table table-hover w-100">
            <thead><tr><th>{{ __('Month') }}</th><th>{{ __('Code') }}</th><th>{{ __('Employee') }}</th><th>{{ __('Designation') }}</th><th class="text-end">{{ __('Salaries') }}</th><th class="text-end">{{ __('Salary tax') }}</th><th class="text-end">{{ __('Paid') }}</th><th class="no-print"></th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row->payroll->month }}</td><td>{{ $row->employee->code }}</td><td>{{ $row->employee->name }}</td><td>{{ $row->employee->designation?->label() }}</td>
                        <td class="text-end">{{ money($row->gross) }}</td><td class="text-end">{{ money($row->tax) }}</td><td class="text-end">{{ money($row->net) }}</td>
                        <td class="text-end no-print"><a class="btn btn-sm btn-outline-soft" href="{{ route('payslips.show', ['id' => $row->id]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" />{{ __('Print') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">{{ __('Nothing here yet') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $rows->links('partials.pagination') }}
    </div>
</div>
@endsection
