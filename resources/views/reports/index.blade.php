@extends('layouts.app', ['title' => __('Report Center')])

@section('content')
<x-page-header :title="__('Report Center')" icon="chart-column" :subtitle="__('Every amount is in USD. Each report prints, and downloads to Excel or PDF.')" />

@foreach ($groups as $group => $items)
    @php
        $items = collect($items)->filter(fn ($it) => is_string($it) || auth()->user()->can($it[3]));
    @endphp
    @continue($items->isEmpty())
    <section class="rp-group" aria-labelledby="rg-{{ $loop->index }}">
        <h2 class="rp-group-title" id="rg-{{ $loop->index }}">{{ $group }}</h2>
        <div class="rp-cards">
            @foreach ($items as $it)
                @if (is_string($it))
                    @php [$title, $icon, $text] = $list[$it]; $fig = $figures[$it] ?? null; @endphp
                    <a class="rp-card" href="{{ route('reports.show', ['report' => $it]) }}">
                        <span class="rp-card-icon"><x-icon :name="$icon" /></span>
                        <span class="rp-card-body">
                            <span class="rp-card-title">{{ __($title) }}</span>
                            @if ($fig)
                                <span class="rp-card-fig text-{{ $fig[2] }}" dir="ltr">{{ $fig[0] }}</span>
                                <span class="rp-card-note">{{ $fig[1] }}</span>
                            @else
                                <span class="rp-card-note">{{ __($text) }}</span>
                            @endif
                        </span>
                        <x-icon name="chevron-right" class="rp-card-go" />
                    </a>
                @else
                    @php [$title, $icon, $route, , $text] = $it; @endphp
                    <a class="rp-card" href="{{ route($route) }}">
                        <span class="rp-card-icon is-soft"><x-icon :name="$icon" /></span>
                        <span class="rp-card-body">
                            <span class="rp-card-title">{{ __($title) }}</span>
                            <span class="rp-card-note">{{ __($text) }}</span>
                        </span>
                        <x-icon name="chevron-right" class="rp-card-go" />
                    </a>
                @endif
            @endforeach
        </div>
    </section>
@endforeach
@endsection
