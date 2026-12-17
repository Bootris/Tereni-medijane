{{--
    "MVP Project" studio signature for the footer. Quiet on purpose: small,
    inherits the footer's text color, full opacity only on hover. It becomes a
    link once MVP_PROJECT_URL is set (?ref= tells the portfolio which site sent
    the visitor); until then it renders as plain text.
--}}
@php
    $studioUrl = config('site.studio.url');
    $studioName = config('site.studio.name', 'MVP Project');
    $ref = parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'site';
    $tag = $studioUrl ? 'a' : 'span';
@endphp
<{{ $tag }}
    @if ($studioUrl) href="{{ $studioUrl }}{{ str_contains($studioUrl, '?') ? '&' : '?' }}ref={{ urlencode($ref) }}" target="_blank" rel="noopener" @endif
    {{ $attributes->merge(['class' => 'group inline-flex items-center gap-1.5 text-[11px] tracking-wide opacity-50 transition-opacity duration-300 hover:opacity-100 focus-visible:opacity-100']) }}>
    <svg viewBox="0 0 16 16" width="11" height="11" fill="currentColor" aria-hidden="true" class="shrink-0">
        <rect x="1" y="9" width="4" height="6" rx="1" />
        <rect x="6" y="5" width="4" height="10" rx="1" class="transition-transform duration-300 group-hover:-translate-y-px" />
        <rect x="11" y="1" width="4" height="14" rx="1" class="transition-transform duration-300 group-hover:-translate-y-0.5" />
    </svg>
    <span>{{ __('studio.built_by') }} <span class="font-semibold">{{ $studioName }}</span></span>
</{{ $tag }}>
