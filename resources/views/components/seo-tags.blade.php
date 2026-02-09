@props(['model' => null, 'title' => null, 'description' => null])

@php
    $seoMeta = $model?->seoMeta;
    
    $pageTitle = $title ?? $seoMeta?->title ?? config('app.name');
    $pageDescription = $description ?? $seoMeta?->description ?? config('seo.default_description', '');
    $pageKeywords = $seoMeta?->keywords;
    $canonicalUrl = $seoMeta?->canonical_url ?? url()->current();
    $robots = $seoMeta?->robots ?? 'index, follow';
    
    $ogTitle = $seoMeta?->og_title_value ?? $pageTitle;
    $ogDescription = $seoMeta?->og_description_value ?? $pageDescription;
    $ogImage = $seoMeta?->og_image ?? asset(config('seo.default_og_image', 'images/og-default.jpg'));
    $ogType = $seoMeta?->og_type ?? 'website';
    
    $twitterCard = $seoMeta?->twitter_card ?? 'summary_large_image';
    $twitterTitle = $seoMeta?->twitter_title_value ?? $ogTitle;
    $twitterDescription = $seoMeta?->twitter_description_value ?? $ogDescription;
    $twitterImage = $seoMeta?->twitter_image_value ?? $ogImage;
@endphp

<title>{{ $pageTitle }}</title>

@if($pageDescription)
    <meta name="description" content="{{ $pageDescription }}">
@endif

@if($pageKeywords)
    <meta name="keywords" content="{{ $pageKeywords }}">
@endif

<link rel="canonical" href="{{ $canonicalUrl }}">
<meta name="robots" content="{{ $robots }}">

<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:locale" content="{{ app()->getLocale() }}">

<meta name="twitter:card" content="{{ $twitterCard }}">
<meta name="twitter:title" content="{{ $twitterTitle }}">
<meta name="twitter:description" content="{{ $twitterDescription }}">
<meta name="twitter:image" content="{{ $twitterImage }}">
@if(config('seo.twitter_site'))
    <meta name="twitter:site" content="{{ config('seo.twitter_site') }}">
@endif
@if(config('seo.twitter_creator'))
    <meta name="twitter:creator" content="{{ config('seo.twitter_creator') }}">
@endif

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">