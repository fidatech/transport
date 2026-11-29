@extends('layouts.app', ['title' => __('Shipment Tracking')])

@php use App\Models\Container; @endphp

@section('content')
<x-page-header :title="__('Shipment Tracking')" icon="table-columns" :subtitle="__('Every container that is not completed, by where it is.')">
    <a class="btn btn-outline-soft" href="{{ route('containers.index') }}"><x-icon name="list" class="me-1" /> {{ __('All Containers') }}</a>
</x-page-header>

<div class="ct-board">
    @foreach (array_diff_key(Container::STATUSES, ['completed' => 1]) as $key => $label)
        @php $set = $groups[$key] ?? collect(); @endphp
        <section class="ct-board-col" aria-label="{{ __($label) }}">
            <h2><span>{{ __($label) }}</span><span class="badge bg-{{ Container::TONES[$key] }}-subtle text-{{ Container::TONES[$key] }}">{{ $set->count() }}</span></h2>
            @forelse ($set as $c)
                @php $last = $c->events->first(); @endphp
                <a class="ct-card" href="{{ route('containers.show', ['id' => $c->id]) }}">
                    <strong>{{ $c->code }} <span class="small text-muted fw-normal" dir="ltr">{{ $c->number }}</span></strong>
                    <div class="small">{{ $c->size }} · {{ $c->items_count }} {{ __('lines') }} · {{ __($c->origin_country ?? '') }}</div>
                    @if ($last)<div class="small text-muted">{{ fmt_date($last->date) }}@if ($last->location) · {{ $last->location }}@endif</div>@endif
                    @if ($c->eta)<div class="small {{ $c->daysLate() ? 'ct-late' : 'text-muted' }}">{{ __('ETA') }} {{ fmt_date($c->eta) }}@if ($c->daysLate()) · {{ __(':days days late', ['days' => $c->daysLate()]) }}@endif</div>@endif
                    <div class="ct-bar mt-2"><span style="width:{{ $c->progress() }}%"></span></div>
                </a>
            @empty
                <p class="small text-muted px-1 mb-1">{{ __('None') }}</p>
            @endforelse
        </section>
    @endforeach
</div>
@endsection
