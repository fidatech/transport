@extends('layouts.app', ['title' => __('All Reports')])

@section('content')
<x-page-header :title="__('All Reports')" icon="chart-column" :subtitle="__('Every amount is in USD. Each report prints, and downloads to Excel or PDF.')" />

<div class="row g-3">
    @foreach ($list as $key => [$title, $icon, $text])
        <div class="col-12 col-md-6 col-xl-4">
            <a class="card h-100 text-decoration-none" href="{{ route('reports.show', ['report' => $key]) }}">
                <div class="card-body d-flex gap-3">
                    <span class="icon-soft primary"><x-icon :name="$icon" /></span>
                    <div><h2 class="h6 mb-1 text-body">{{ __($title) }}</h2><p class="small text-muted mb-0">{{ __($text) }}</p></div>
                </div>
            </a>
        </div>
    @endforeach
    @foreach ($more as [$title, $icon, $route, $params, $can])
        @can($can)
            <div class="col-12 col-md-6 col-xl-4">
                <a class="card h-100 text-decoration-none" href="{{ route($route, $params) }}">
                    <div class="card-body d-flex gap-3 align-items-center"><span class="icon-soft info"><x-icon :name="$icon" /></span><h2 class="h6 mb-0 text-body">{{ __($title) }}</h2></div>
                </a>
            </div>
        @endcan
    @endforeach
</div>
@endsection
