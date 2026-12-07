@php
    /** @var \App\Support\Seo $seoService */
    $seoService = app(\App\Support\Seo::class);
    $seo = $seoService->resolve($livewireTitle ?? null);
@endphp
<title>{{ $seo['title'] }}</title>
<meta name="description" content="{{ $seo['description'] }}">
@if(!empty($defaultKeywords))
<meta name="keywords" content="{{ $defaultKeywords }}">
@endif
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">

{{-- Open Graph --}}
<meta property="og:site_name" content="{{ $seo['siteName'] }}">
<meta property="og:locale" content="{{ $seo['locale'] }}">
<meta property="og:type" content="{{ $seo['type'] }}">
<meta property="og:title" content="{{ $seo['shortTitle'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:image" content="{{ $seo['image'] }}">
@if($seo['type'] === 'article')
    @if($seo['published_time'])<meta property="article:published_time" content="{{ $seo['published_time'] }}">@endif
    @if($seo['modified_time'])<meta property="article:modified_time" content="{{ $seo['modified_time'] }}">@endif
@endif

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['shortTitle'] }}">
<meta name="twitter:description" content="{{ $seo['description'] }}">
<meta name="twitter:image" content="{{ $seo['image'] }}">

{{-- Données structurées (JSON-LD). Encodage sûr : < > & ' " échappés par App\Support\Seo::json() --}}
<script type="application/ld+json">{!! \App\Support\Seo::json($seo['jsonld']) !!}</script>
