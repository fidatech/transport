{{--
    The filter bar above a report: whose books, the period (quick periods, or from / to), and what
    the report itself asks for (section "filters"). A list changes the report as soon as it is chosen.
    $dates   false: no period  ·  $single true: one day ("on")  ·  $anyTime true: "All time" is a period
--}}
@php
    $dates = $dates ?? true;
    $single = $single ?? false;
    $anyTime = $anyTime ?? false;
    $fromNow = request('from');
    $toNow = request('to');
@endphp
<form method="GET" class="rp-filters no-print" data-auto-submit aria-label="{{ __('Filters') }}">
    @if ($dates && ! $single && ! empty($presets))
        <div class="rp-presets" role="group" aria-label="{{ __('Period') }}">
            @if ($anyTime)
                @php $on = ! $fromNow && ! $toNow; @endphp
                <a class="rp-chip {{ $on ? 'is-on' : '' }}" href="{{ request()->fullUrlWithoutQuery(['from', 'to', 'page']) }}" @if ($on) aria-current="true" @endif>{{ __('All time') }}</a>
            @endif
            @foreach ($presets as $key => $p)
                @php $on = ($fromNow ?: ($anyTime ? null : $from)) === $p['from'] && ($toNow ?: ($anyTime ? null : $to)) === $p['to']; @endphp
                <a class="rp-chip {{ $on ? 'is-on' : '' }}" href="{{ request()->fullUrlWithQuery(['from' => $p['from'], 'to' => $p['to'], 'page' => null]) }}" @if ($on) aria-current="true" @endif>{{ $p['label'] }}</a>
            @endforeach
        </div>
    @endif
    <div class="rp-fields">
        @if (! empty($branches))
            <div class="rp-field"><label class="form-label small mb-1" for="rf-branch">{{ __('Branch') }}</label>
                <select class="form-select" id="rf-branch" name="branch" data-plain>@foreach ($branches as $id => $name)<option value="{{ $id }}" @selected((string) $chosen === (string) $id)>{{ $name }}</option>@endforeach</select></div>
        @endif
        @if ($single)
            <div class="rp-field"><label class="form-label small mb-1">{{ __('On') }}</label><x-date name="to" :value="$to" /></div>
        @elseif ($dates)
            <div class="rp-field"><label class="form-label small mb-1">{{ __('From') }}</label><x-date name="from" :value="$anyTime ? $fromNow : $from" /></div>
            <div class="rp-field"><label class="form-label small mb-1">{{ __('To') }}</label><x-date name="to" :value="$anyTime ? $toNow : $to" /></div>
        @endif
        @yield('filters')
        <div class="rp-field rp-go"><button class="btn btn-primary" type="submit"><x-icon name="filter" class="me-1" /> {{ __('Show') }}</button></div>
    </div>
</form>
