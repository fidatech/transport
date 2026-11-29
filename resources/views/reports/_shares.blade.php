{{-- Amounts as bars of their share of a total. $rows: list of [label, amount]; $total; $tone --}}
@php use App\Support\Num; $max = (float) ($total ?? 0); @endphp
<ul class="rp-shares {{ isset($tone) ? 'is-'.$tone : '' }} {{ ! empty($columns) ? 'is-columns' : '' }}">
    @foreach ($rows as [$label, $amount])
        @php $pct = $max > 0 ? round((float) $amount / $max * 100, 1) : 0; @endphp
        <li>
            <span class="rp-share-label">{{ $label }}</span>
            <span class="rp-share-amount" dir="ltr">{{ money($amount) }}</span>
            <span class="rp-share-bar" role="img" aria-label="{{ $pct }}%"><span style="width: {{ min(100, max(0, $pct)) }}%"></span></span>
            <span class="rp-share-pct" dir="ltr">{{ $pct }}%</span>
        </li>
    @endforeach
</ul>
