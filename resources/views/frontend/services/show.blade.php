@extends('frontend.layouts.master')

@section('seo')
@php
$pageName = $service->title_en;
$seo = \App\Models\SeoSetting::where('page', $pageName)->first();
@endphp
@if($seo)
    <title>{{ $seo->title }}</title>
    <meta name="description" content="{{ $seo->description }}">
    <meta name="keywords" content="{{ $seo->keywords }}">
    @if($seo->canonical)
        <link rel="canonical" href="{{ $seo->canonical }}">
    @endif
    <meta property="og:title" content="{{ $seo->title }}">
    <meta property="og:description" content="{{ $seo->description }}">
    <meta property="og:image" content="{{ asset($service->cover_image) }}">
@endif
@endsection

@section('title', (app()->getLocale() == 'en' ? ($service->title_en ?: $service->title) : $service->title) . ' - ' . ($setting->name ?? 'مضياف'))

@push('styles')
<style>
/* الهيدر فوق الهيرو مباشرة — بدون فراغ أبيض */
body.enala-service-detail-page #header-wrapper.header-top-absolute {
    position: absolute !important;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    width: 100%;
}
body.enala-service-detail-page .enala-sticky-placeholder {
    display: none !important;
    height: 0 !important;
}
body.enala-service-detail-page .inner-wrapper {
    overflow-x: clip;
}

.enala-svc-detail {
    --enala-green: #365140;
    --enala-green-dark: #2b4234;
    --enala-lime: #D9EF82;
    --enala-cream: #fffaf6;
    --header-h: var(--header-height, 110px);
    margin: 0;
    padding: 0;
}

.enala-svc-detail-hero {
    position: relative;
    margin-top: 0;
    min-height: clamp(360px, 48vh, 520px);
    display: flex;
    align-items: flex-end;
    padding: calc(var(--header-h) + clamp(24px, 4vw, 40px)) clamp(20px, 5vw, 48px) clamp(36px, 5vw, 56px);
    color: #fff;
    background: linear-gradient(to top, rgba(22,34,28,.92) 0%, rgba(22,34,28,.5) 55%, rgba(22,34,28,.35) 100%),
        url('{{ $service->cover_image_url }}') center/cover no-repeat;
}
.enala-svc-detail-hero-inner {
    position: relative;
    z-index: 1;
    max-width: 900px;
    width: 100%;
    margin: 0 auto;
}
.enala-svc-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    font-size: .88rem;
    margin-bottom: 16px;
    color: rgba(255,255,255,.8);
}
.enala-svc-breadcrumb a {
    color: var(--enala-lime);
    text-decoration: none;
}
.enala-svc-breadcrumb a:hover { text-decoration: underline; }
.enala-svc-detail-hero h1 {
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    font-weight: 800;
    line-height: 1.3;
    margin: 0 0 12px;
}
.enala-svc-detail-hero p {
    font-size: clamp(1rem, 1.7vw, 1.12rem);
    line-height: 1.8;
    color: rgba(255,255,255,.9);
    margin: 0;
    max-width: 640px;
}
.enala-svc-hero-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: var(--enala-lime);
    color: var(--enala-green-dark);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    margin-bottom: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,.2);
}

.enala-svc-detail-main {
    padding: clamp(48px, 7vw, 80px) clamp(16px, 4vw, 40px);
    background: var(--enala-cream);
}
.enala-svc-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    gap: clamp(24px, 3.5vw, 36px);
    max-width: 1140px;
    margin: 0 auto;
    align-items: start;
}
.enala-svc-detail-gallery-col {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(120px, 0.35fr);
    gap: 14px;
    min-height: 320px;
}
.enala-svc-detail-gallery-col--single {
    grid-template-columns: 1fr;
}
.enala-svc-detail-gallery-main {
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 14px 36px rgba(54,81,64,.14);
    background: #eee;
}
.enala-svc-detail-gallery-main img {
    width: 100%;
    height: 100%;
    min-height: 280px;
    object-fit: cover;
    display: block;
    cursor: zoom-in;
    transition: transform .35s ease;
}
.enala-svc-detail-gallery-main img:hover { transform: scale(1.02); }
.enala-svc-detail-gallery-thumbs {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.enala-svc-detail-gallery-thumbs img {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    border-radius: 12px;
    cursor: zoom-in;
    box-shadow: 0 6px 18px rgba(54,81,64,.1);
    border: 2px solid transparent;
    transition: border-color .25s ease, transform .25s ease;
}
.enala-svc-detail-gallery-thumbs img:hover,
.enala-svc-detail-gallery-thumbs img.is-active {
    border-color: var(--enala-lime);
    transform: scale(1.03);
}
.enala-svc-detail-desc {
    margin-top: clamp(28px, 4vw, 40px);
    max-width: 1140px;
    margin-inline: auto;
    background: #fff;
    border-radius: 20px;
    padding: clamp(24px, 3.5vw, 36px);
    box-shadow: 0 10px 32px rgba(22,22,22,.06);
    border: 1px solid rgba(54,81,64,.08);
}
.enala-svc-detail-desc h2 {
    font-size: clamp(1.35rem, 2.2vw, 1.75rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 16px;
}
.enala-svc-detail-desc .enala-svc-detail-prose {
    font-size: 1.05rem;
    line-height: 1.95;
    color: #444;
}
.enala-svc-detail-desc .enala-svc-detail-prose p { margin: 0 0 1em; }

.enala-svc-sidebar {
    position: sticky;
    top: 100px;
    background: #fff;
    border-radius: 20px;
    padding: 28px 24px;
    box-shadow: 0 16px 40px rgba(22,22,22,.08);
    border: 1px solid rgba(54,81,64,.08);
}
.enala-svc-sidebar h3 {
    font-size: 1.1rem;
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 16px;
}
.enala-svc-sidebar-list {
    list-style: none;
    padding: 0;
    margin: 0 0 20px;
}
.enala-svc-sidebar-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: .92rem;
    color: #555;
}
.enala-svc-sidebar-list li i {
    color: var(--enala-green);
    width: 20px;
    text-align: center;
}
.enala-svc-sidebar-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 14px 20px;
    border-radius: 999px;
    background: var(--enala-green);
    color: #fff !important;
    font-weight: 700;
    text-decoration: none !important;
    transition: background .25s ease;
    margin-bottom: 10px;
}
.enala-svc-sidebar-btn:hover { background: var(--enala-green-dark); }
.enala-svc-sidebar-btn.secondary {
    background: var(--enala-lime);
    color: var(--enala-green-dark) !important;
}
.enala-svc-sidebar-btn.secondary:hover {
    background: #c8e06e;
}

.enala-svc-features {
    padding: clamp(48px, 7vw, 72px) clamp(16px, 4vw, 40px);
    background: #fff;
}
.enala-svc-features-head {
    text-align: center;
    max-width: 560px;
    margin: 0 auto clamp(36px, 5vw, 48px);
}
.enala-svc-features-head h2 {
    font-size: clamp(1.5rem, 3vw, 2rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 10px;
}
.enala-svc-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    max-width: 1000px;
    margin: 0 auto;
}
.enala-svc-feature {
    text-align: center;
    padding: 28px 22px;
    border-radius: 18px;
    background: var(--enala-cream);
    border: 1px solid rgba(54,81,64,.08);
    transition: transform .3s ease, box-shadow .3s ease;
}
.enala-svc-feature:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(54,81,64,.12);
}
.enala-svc-feature-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--enala-lime), #a8d84a);
    color: var(--enala-green-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
}
.enala-svc-feature h5 {
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 8px;
    font-size: 1.05rem;
}
.enala-svc-feature p {
    color: #666;
    font-size: .92rem;
    line-height: 1.7;
    margin: 0;
}

.enala-svc-related {
    padding: clamp(48px, 7vw, 72px) clamp(16px, 4vw, 40px);
    background: var(--enala-cream);
}
.enala-svc-related h2 {
    text-align: center;
    font-size: clamp(1.4rem, 2.8vw, 1.9rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 clamp(28px, 4vw, 40px);
}
.enala-svc-related-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
    max-width: 1000px;
    margin: 0 auto;
}
.enala-svc-related-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(22,22,22,.07);
    text-decoration: none !important;
    color: inherit;
    transition: transform .3s ease;
}
.enala-svc-related-card:hover { transform: translateY(-6px); }
.enala-svc-related-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.enala-svc-related-card div {
    padding: 16px 18px 20px;
}
.enala-svc-related-card h4 {
    font-size: 1rem;
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 8px;
}
.enala-svc-related-card span {
    font-size: .85rem;
    color: var(--enala-green);
    font-weight: 700;
}

.enala-svc-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(0,0,0,.92);
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.enala-svc-lightbox.is-open { display: flex; }
.enala-svc-lightbox img {
    max-width: min(92vw, 1100px);
    max-height: 88vh;
    border-radius: 12px;
    object-fit: contain;
}
.enala-svc-lightbox-close {
    position: absolute;
    top: 20px;
    right: 24px;
    color: #fff;
    font-size: 2.2rem;
    cursor: pointer;
    line-height: 1;
}

@media (max-width: 992px) {
    .enala-svc-detail-layout { grid-template-columns: 1fr; }
    .enala-svc-detail-gallery-col {
        grid-template-columns: 1fr;
        min-height: auto;
    }
    .enala-svc-detail-gallery-thumbs {
        flex-direction: row;
        overflow-x: auto;
        padding-bottom: 4px;
    }
    .enala-svc-detail-gallery-thumbs img {
        flex: 0 0 100px;
        width: 100px;
    }
    .enala-svc-sidebar { position: static; }
    .enala-svc-related-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .enala-svc-related-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<script>document.body.classList.add('enala-service-detail-page');</script>
@php
    $title = app()->getLocale() == 'en' ? ($service->title_en ?: $service->title) : $service->title;
    $description = app()->getLocale() == 'en' ? ($service->description_en ?: $service->description) : $service->description;
    $gallery = $service->images->pluck('image')->filter(fn ($p) => is_file(public_path($p)))->values();
    if ($gallery->isEmpty()) {
        $gallery = collect([$service->cover_image]);
    }
@endphp

<section class="enala-svc-detail">
    <header class="enala-svc-detail-hero">
        <div class="enala-svc-detail-hero-inner">
            <nav class="enala-svc-breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('frontend.home') }}">{{ __('messages.home') ?? 'الرئيسية' }}</a>
                <span>/</span>
                <a href="{{ route('servicepag.show') }}">{{ __('messages.services') }}</a>
                <span>/</span>
                <span>{{ $title }}</span>
            </nav>
            <div class="enala-svc-hero-icon">
                <i class="{{ $service->icon ?? 'fa-solid fa-leaf' }}"></i>
            </div>
            <h1>{{ $title }}</h1>
            <p>{{ __('messages.service_offered') }} <strong>{!! app()->getLocale() == 'en' ? $setting->name_en : $setting->name !!}</strong> {{ __('messages.service_professionalism') }}</p>
        </div>
    </header>

    <div class="enala-svc-detail-main">
        <div class="enala-svc-detail-layout">
            <div class="enala-svc-detail-gallery-col{{ $gallery->count() <= 1 ? ' enala-svc-detail-gallery-col--single' : '' }}">
                <div class="enala-svc-detail-gallery-main">
                    <img id="enalaSvcMainImg"
                         src="{{ asset($gallery->first()) }}"
                         alt="{{ $title }}"
                         data-lightbox
                         loading="eager">
                </div>
                @if($gallery->count() > 1)
                <div class="enala-svc-detail-gallery-thumbs">
                    @foreach($gallery as $i => $path)
                        <img src="{{ asset($path) }}"
                             alt="{{ $title }}"
                             class="{{ $i === 0 ? 'is-active' : '' }}"
                             loading="lazy"
                             data-thumb
                             data-full="{{ asset($path) }}"
                             data-lightbox>
                    @endforeach
                </div>
                @endif
            </div>

            <aside class="enala-svc-sidebar">
                <h3>{{ app()->getLocale() == 'en' ? 'Service highlights' : 'مميزات الخدمة' }}</h3>
                <ul class="enala-svc-sidebar-list">
                    <li><i class="fa-solid fa-location-dot"></i> {{ app()->getLocale() == 'en' ? 'Saudi Arabia' : 'المملكة العربية السعودية' }}</li>
                    <li><i class="fa-solid fa-award"></i> {{ app()->getLocale() == 'en' ? 'Premium quality' : 'جودة عالية' }}</li>
                    <li><i class="fa-solid fa-users"></i> {{ app()->getLocale() == 'en' ? 'Expert team' : 'فريق متخصص' }}</li>
                    <li><i class="fa-solid fa-leaf"></i> {{ app()->getLocale() == 'en' ? 'Eco-friendly' : 'حلول مستدامة' }}</li>
                </ul>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->phone ?? '') }}" target="_blank" rel="noopener noreferrer" class="enala-svc-sidebar-btn secondary">
                    <i class="fa-brands fa-whatsapp"></i>
                    {{ __('messages.Contact_via_WhatsApp') }}
                </a>
                <a href="{{ route('pag.contact') }}" class="enala-svc-sidebar-btn">
                    <i class="fa-solid fa-envelope"></i>
                    {{ __('messages.contact') }}
                </a>
            </aside>
        </div>

        <div class="enala-svc-detail-desc">
            <h2>{{ __('messages.about') ?? 'عن الخدمة' }} — {{ $title }}</h2>
            <div class="enala-svc-detail-prose">{!! $description !!}</div>
        </div>
    </div>

    @if($service->features && $service->features->count())
    <section class="enala-svc-features">
        <div class="enala-svc-features-head">
            <h2>{{ __('messages.Features_of_our_service') }} 🌿</h2>
        </div>
        <div class="enala-svc-features-grid">
            @foreach($service->features as $feature)
                <div class="enala-svc-feature">
                    <div class="enala-svc-feature-icon">
                        <i class="{{ $feature->icon ?? 'fa-solid fa-circle-check' }}"></i>
                    </div>
                    <h5>{!! app()->getLocale() == 'en' ? ($feature->title_en ?: $feature->title) : $feature->title !!}</h5>
                    @if($feature->description)
                        <p>{!! app()->getLocale() == 'en' ? ($feature->description_en ?: $feature->description) : $feature->description !!}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    @endif

    @if(isset($related) && $related->count())
    <section class="enala-svc-related">
        <h2>{{ __('messages.Other_services') }} — {{ app()->getLocale() == 'en' ? $setting->name_en : $setting->name }}</h2>
        <div class="enala-svc-related-grid">
            @foreach($related->take(3) as $item)
                @php $itemTitle = app()->getLocale() == 'en' ? ($item->title_en ?: $item->title) : $item->title; @endphp
                <a href="{{ route('services.show', $item->slug) }}" class="enala-svc-related-card">
                    <img src="{{ asset($item->cover_image) }}" alt="{{ $itemTitle }}" loading="lazy">
                    <div>
                        <h4>{{ $itemTitle }}</h4>
                        <span>{{ __('messages.View_details') }} ←</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif
</section>

<div id="enalaSvcLightbox" class="enala-svc-lightbox" role="dialog" aria-modal="true">
    <span class="enala-svc-lightbox-close" aria-label="Close">&times;</span>
    <img src="" alt="">
</div>

<script>
(function () {
    const mainImg = document.getElementById('enalaSvcMainImg');
    document.querySelectorAll('[data-thumb]').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            if (mainImg) {
                mainImg.src = this.dataset.full || this.src;
            }
            document.querySelectorAll('[data-thumb]').forEach(function (t) { t.classList.remove('is-active'); });
            this.classList.add('is-active');
        });
    });

    const box = document.getElementById('enalaSvcLightbox');
    const boxImg = box.querySelector('img');
    const close = box.querySelector('.enala-svc-lightbox-close');
    document.querySelectorAll('[data-lightbox]').forEach(function (img) {
        img.addEventListener('click', function () {
            boxImg.src = this.dataset.full || this.src;
            box.classList.add('is-open');
        });
    });
    close.addEventListener('click', function () { box.classList.remove('is-open'); });
    box.addEventListener('click', function (e) {
        if (e.target === box) box.classList.remove('is-open');
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') box.classList.remove('is-open');
    });
})();
</script>
@endsection
