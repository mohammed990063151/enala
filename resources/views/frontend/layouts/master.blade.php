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
    @include('frontend.partials.css-treeline')
    @include('frontend.partials.css-rabiah')
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}?v=13">
    @stack('styles')
    @include('frontend.partials.frontend-overrides')
    @php $siteLogo = file_exists(public_path('images/treeline-logo.png')) ? 'images/treeline-logo.png' : ($setting->logo ?? null); @endphp
    @if($siteLogo)<link rel="icon" href="{{ asset($siteLogo) }}">@endif
</head>
<body class="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }} @yield('body_class')">

<div class="tl-scroll-progress"></div>
<div class="tl-loader">
    @if($siteLogo)
        <img src="{{ asset($siteLogo) }}" alt="TreeLine" class="tl-loader-logo-img" data-fallback="{{ media_fallback('hero') }}">
    @else
        <span class="tl-loader-logo">TreeLine</span>
    @endif
    <div class="tl-loader-bar"><span></span></div>
</div>

@include('frontend.layouts.header')

<main>@yield('content')</main>
@include('frontend.layouts.footer')

<button class="tl-back-top" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>
<script src="{{ asset('js/treeline.js') }}?v=12" defer></script>
@stack('scripts')
</body>
</html>
