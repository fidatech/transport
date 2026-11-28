@extends('layouts.print', ['title' => __('Salaries')])

@section('content')
<h2 class="h5">{{ __('Salaries') }} {{ $payroll?->month ?? substr(today_iso(), 0, 7) }} · {{ $branch?->name }} @if ($payroll) · {{ $payroll->number }} @endif</h2>
@include('hr.payroll-sheet')
@endsection
