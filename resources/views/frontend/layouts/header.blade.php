@php
    $isEn = app()->getLocale() == 'en';
    $siteName = $isEn ? ($setting->name_en ?? 'TreeLine') : ($setting->name ?? 'TreeLine');
    $currentRoute = request()->route()?->getName();
@endphp

<header class="tl-header">
    <div class="container tl-header-inner">
        <a href="{{ route('frontend.home') }}" class="tl-logo">
            @php $logoSrc = file_exists(public_path('images/treeline-logo.png')) ? 'images/treeline-logo.png' : ($setting->logo ?? null); @endphp
            @if($logoSrc)
                <img src="{{ asset($logoSrc) }}" alt="{{ $siteName }}" data-fallback="{{ media_fallback('hero') }}">
            @else
                <span class="tl-logo-text">TreeLine</span>
            @endif
        </a>

        <nav class="tl-nav">
            <a href="{{ route('frontend.home') }}" class="{{ $currentRoute === 'frontend.home' ? 'active' : '' }}">{{ __('messages.home') }}</a>
            <a href="{{ route('frontend.about-us') }}" class="{{ $currentRoute === 'frontend.about-us' ? 'active' : '' }}">{{ __('messages.about') }}</a>
            <a href="{{ route('frontend.services') }}" class="{{ in_array($currentRoute, ['frontend.services', 'services.show']) ? 'active' : '' }}">{{ __('messages.services') }}</a>
            <a href="{{ route('projects.items') }}" class="{{ in_array($currentRoute, ['projects.items', 'testimonials']) ? 'active' : '' }}">{{ __('messages.projects') }}</a>
            <a href="{{ route('pag.contact') }}" class="{{ $currentRoute === 'pag.contact' ? 'active' : '' }}">{{ __('messages.contact') }}</a>
        </nav>

        <div class="tl-header-actions">
            <a href="{{ route('pag.contact') }}" class="tl-lang-btn rb-header-cta">{{ $isEn ? 'Contact Us' : 'تواصل معنا' }}</a>
            <a href="{{ route('switch.language', $isEn ? 'ar' : 'en') }}" class="tl-lang-btn">{{ $isEn ? 'AR' : 'EN' }}</a>
            <button class="tl-menu-toggle" aria-label="Menu"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
