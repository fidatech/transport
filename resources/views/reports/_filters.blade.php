{{-- The filters above a report: whose books, the dates, and what the report itself asks for. --}}
@php
    $dates = $dates ?? true;
    $single = $single ?? false;
@endphp
<form method="GET" class="row g-2 align-items-end mb-3 no-print">
    @if (! empty($branches))
        <div class="col-12 col-md-auto"><label class="form-label small mb-1">{{ __('Branch') }}</label>
            <select class="form-select" name="branch" data-plain>@foreach ($branches as $id => $name)<option value="{{ $id }}" @selected((string) $chosen === (string) $id)>{{ $name }}</option>@endforeach</select></div>
    @endif
    @if ($single)
        <div class="col-6 col-md-auto"><label class="form-label small mb-1">{{ __('On') }}</label><x-date name="to" :value="$to" /></div>
    @elseif ($dates)
        @include('partials.date-filter')
    @endif
    {{ $slot ?? '' }}
    @yield('filters')
    <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
</form>
