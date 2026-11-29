{{-- The figures at the top of a report. $stats: list of [label, value, tone (or null), note (or null)] --}}
<div class="rp-stats">
    @foreach ($stats as [$label, $value, $tone, $note])
        <div class="rp-stat {{ $tone ? 'is-'.$tone : '' }}">
            <span class="rp-stat-label">{{ $label }}</span>
            <span class="rp-stat-value" dir="ltr">{{ $value }}</span>
            @if ($note)<span class="rp-stat-note">{{ $note }}</span>@endif
        </div>
    @endforeach
</div>
