<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    @yield('seo')
    @hasSection('seo') @else
        <title>{{ app()->getLocale() == 'en' ? ($setting->name_en ?? 'TreeLine') : ($setting->name ?? 'TreeLine') }}</title>
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/treeline.css') }}?v=9">
    <link rel="stylesheet" href="{{ asset('css/rabiah-theme.css') }}?v=9">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}?v=9">
    @stack('styles')
    @if($setting->logo ?? false)<link rel="icon" href="{{ asset($setting->logo) }}">@endif
</head>
<body class="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }} @yield('body_class')">

<div class="tl-scroll-progress"></div>
<div class="tl-loader">
    @if($setting->logo ?? false)
        <img src="{{ asset($setting->logo) }}" alt="TreeLine" style="height:56px;filter:brightness(0) invert(1);">
    @else
        <span class="tl-loader-logo">TreeLine</span>
    @endif
    <div class="tl-loader-bar"><span></span></div>
</div>

@include('frontend.layouts.topbar')
@include('frontend.layouts.header')

<main>@yield('content')</main>
@include('frontend.layouts.footer')

<button class="tl-back-top" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>
<script src="{{ asset('js/treeline.js') }}?v=9" defer></script>
@stack('scripts')
</body>
</html>
