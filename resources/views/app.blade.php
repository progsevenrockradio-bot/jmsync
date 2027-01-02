@php
    $seo = \App\Services\SeoService::resolveForRequest(request(), $page['component'] ?? null, $page['props'] ?? []);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="cmsmasters_html">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="format-detection" content="telephone=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title inertia>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}" />
    <meta name="robots" content="{{ $seo['robots'] }}" />
    <link rel="canonical" href="{{ $seo['canonical'] }}" />
    @foreach($seo['hreflang'] ?? [] as $lang => $href)
        <link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}" />
    @endforeach

    @if(!empty($seo['google_site_verification']))
        <meta name="google-site-verification" content="{{ $seo['google_site_verification'] }}" />
    @endif

    {{-- Open Graph --}}
    <meta property="og:type" content="{{ $seo['og_type'] }}" />
    <meta property="og:locale" content="{{ $seo['og_locale'] ?? 'es_ES' }}" />
    <meta property="og:site_name" content="{{ $seo['site_name'] }}" />
    <meta property="og:title" content="{{ $seo['og_title'] }}" />
    <meta property="og:description" content="{{ $seo['og_description'] }}" />
    <meta property="og:url" content="{{ $seo['canonical'] }}" />
    @if(!empty($seo['og_image']))
        <meta property="og:image" content="{{ $seo['og_image'] }}" />
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="{{ !empty($seo['og_image']) ? 'summary_large_image' : 'summary' }}" />
    <meta name="twitter:title" content="{{ $seo['og_title'] }}" />
    <meta name="twitter:description" content="{{ $seo['og_description'] }}" />
    @if(!empty($seo['og_image']))
        <meta name="twitter:image" content="{{ $seo['og_image'] }}" />
    @endif

    {{-- JSON-LD Structured Data --}}
    @foreach($seo['json_ld'] as $ld)
        <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @endforeach

    {{-- Google Fonts (optimized weights with font-display: swap) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet" />

    {{-- Vite assets (optimized CSS + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Inertia Head component --}}
    @inertiaHead

    {{-- Custom head scripts from admin --}}
    @if($page['props']['site']['analytics']['head_scripts'] ?? false)
        {!! $page['props']['site']['analytics']['head_scripts'] !!}
    @endif
</head>
<body>
    {{-- Custom body scripts from admin --}}
    @if($page['props']['site']['analytics']['body_scripts'] ?? false)
        {!! $page['props']['site']['analytics']['body_scripts'] !!}
    @endif

    <div id="app" data-page='@json($page)'>
        @include('partials.seo-ssr-fallback', ['page' => $page, 'seo' => $seo])
    </div>
</body>
</html>
