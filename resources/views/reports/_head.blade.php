<x-page-header :title="$title" :icon="$icon" :subtitle="trim($scopeLabel.' · '.($subtitle ?? (fmt_date($from).' – '.fmt_date($to))).' · USD', ' ·')">
    <a class="btn btn-outline-soft" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print') }}</a>
</x-page-header>
