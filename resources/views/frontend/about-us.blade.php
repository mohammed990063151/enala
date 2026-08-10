@extends('frontend.layouts.master')

@section('seo')
@php
$pageName = 'About me';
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
    <meta property="og:image" content="{{ asset($seo->og_image) }}">
@endif
@endsection

@section('title', __('messages.about') . ' - ' . (app()->getLocale() == 'en'
    ? ($setting->name_en ?? $setting->name)
    : $setting->name
))

@php
    $heroImage = ($about && $about->header_image && is_file(public_path($about->header_image)))
        ? asset($about->header_image)
        : asset('dashboard_files/img/saudi/02-about-neom-palms.jpg');
@endphp

@push('styles')
<style>
body.enala-about-page #header-wrapper.header-top-absolute {
    position: absolute !important;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    width: 100%;
}
body.enala-about-page #header-wrapper .enala-main-nav.is-sticky {
    position: fixed !important;
}
@media (max-width: 1024px) {
    body.enala-about-page #header-wrapper.header-top-absolute {
        position: relative !important;
        background: #365140;
    }
    body.enala-about-page .enala-about-hero {
        padding-top: clamp(40px, 8vw, 64px);
        min-height: auto;
    }
}
body.enala-about-page .inner-wrapper { overflow-x: clip; }

.enala-about {
    --enala-green: #365140;
    --enala-green-dark: #2b4234;
    --enala-lime: #D9EF82;
    --enala-cream: #fffaf6;
    --header-h: var(--header-height, 110px);
}

.enala-about-hero {
    position: relative;
    padding: calc(var(--header-h) + clamp(48px, 8vw, 72px)) clamp(20px, 5vw, 48px) clamp(40px, 6vw, 64px);
    color: #fff;
    overflow: hidden;
    min-height: clamp(380px, 52vh, 520px);
    display: flex;
    align-items: flex-end;
    background:
        linear-gradient(135deg, rgba(22,34,28,.78) 0%, rgba(54,81,64,.85) 100%),
        url('{{ $heroImage }}') center/cover no-repeat;
}
.enala-about-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 720px;
    margin: 0 auto;
    text-align: center;
    width: 100%;
}
.enala-about-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    border-radius: 999px;
    background: rgba(217,239,130,.18);
    border: 1px solid rgba(217,239,130,.35);
    color: var(--enala-lime);
    font-size: .9rem;
    font-weight: 600;
    margin-bottom: 16px;
}
.enala-about-hero h1 {
    font-size: clamp(1.9rem, 4.5vw, 3rem);
    font-weight: 800;
    line-height: 1.25;
    margin: 0 0 14px;
    color: #fff;
}
.enala-about-hero h1 span { color: var(--enala-lime); }
.enala-about-hero p {
    font-size: clamp(.98rem, 1.7vw, 1.12rem);
    line-height: 1.85;
    color: rgba(255,255,255,.92);
    margin: 0;
}

.enala-about-story {
    padding: clamp(56px, 8vw, 88px) clamp(16px, 4vw, 40px);
    background: var(--enala-cream);
}
.enala-about-story-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: clamp(28px, 4vw, 48px);
    max-width: 1140px;
    margin: 0 auto;
    align-items: center;
}
.enala-about-visual {
    position: relative;
    min-height: 360px;
}
.enala-about-visual-main {
    width: 78%;
    aspect-ratio: 4/5;
    object-fit: cover;
    border-radius: 22px;
    box-shadow: 0 20px 48px rgba(54,81,64,.2);
    display: block;
}
.enala-about-visual-accent {
    position: absolute;
    bottom: -16px;
    inset-inline-start: 42%;
    width: 52%;
    aspect-ratio: 4/3;
    object-fit: cover;
    border-radius: 18px;
    border: 5px solid var(--enala-cream);
    box-shadow: 0 16px 40px rgba(54,81,64,.18);
}
.enala-about-visual-badge {
    position: absolute;
    top: 20px;
    inset-inline-end: 0;
    background: var(--enala-lime);
    color: var(--enala-green-dark);
    padding: 14px 18px;
    border-radius: 16px;
    font-weight: 800;
    font-size: .92rem;
    box-shadow: 0 10px 28px rgba(217,239,130,.4);
    text-align: center;
    line-height: 1.4;
}
.enala-about-visual-badge strong {
    display: block;
    font-size: 1.5rem;
    line-height: 1.1;
}
.enala-about-text h2 {
    font-size: clamp(1.5rem, 2.8vw, 2rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 16px;
    line-height: 1.35;
}
.enala-about-text .enala-about-intro {
    font-size: 1.05rem;
    line-height: 1.95;
    color: #444;
    margin: 0 0 24px;
}
.enala-about-text .enala-about-company {
    font-size: .98rem;
    line-height: 1.9;
    color: #555;
    padding: 18px 20px;
    background: #fff;
    border-radius: 16px;
    border-inline-start: 4px solid var(--enala-lime);
    box-shadow: 0 8px 24px rgba(22,22,22,.05);
}

.enala-about-values {
    padding: clamp(48px, 7vw, 72px) clamp(16px, 4vw, 40px);
    background: linear-gradient(180deg, #fff 0%, var(--enala-cream) 100%);
}
.enala-about-values-head {
    text-align: center;
    max-width: 620px;
    margin: 0 auto clamp(32px, 4vw, 48px);
}
.enala-about-values-head h2 {
    font-size: clamp(1.45rem, 2.8vw, 1.95rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 10px;
}
.enala-about-values-head p {
    color: #666;
    margin: 0;
    line-height: 1.75;
}
.enala-about-points {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: clamp(14px, 2vw, 22px);
    max-width: 1100px;
    margin: 0 auto;
}
.enala-about-point {
    background: #fff;
    border-radius: 18px;
    padding: 24px 20px;
    text-align: center;
    border: 1px solid rgba(54,81,64,.08);
    box-shadow: 0 10px 28px rgba(22,22,22,.05);
    transition: transform .3s ease, box-shadow .3s ease;
}
.enala-about-point:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(54,81,64,.12);
}
.enala-about-point-icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--enala-lime), #b8d96a);
    color: var(--enala-green-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}
.enala-about-point h3 {
    font-size: 1rem;
    font-weight: 800;
    color: var(--enala-green);
    margin: 0;
    line-height: 1.5;
}

.enala-about-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    max-width: 760px;
    margin: clamp(36px, 5vw, 52px) auto 0;
}
.enala-about-stat {
    text-align: center;
    padding: 20px 14px;
    background: var(--enala-green);
    color: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 28px rgba(54,81,64,.2);
}
.enala-about-stat strong {
    display: block;
    font-size: 1.6rem;
    color: var(--enala-lime);
    margin-bottom: 4px;
}
.enala-about-stat span {
    font-size: .85rem;
    opacity: .9;
}

.enala-about-cta {
    padding: clamp(52px, 7vw, 80px) 20px;
    background: linear-gradient(135deg, var(--enala-green), var(--enala-green-dark));
    text-align: center;
    color: #fff;
}
.enala-about-cta h2 {
    font-size: clamp(1.45rem, 3vw, 1.95rem);
    font-weight: 800;
    margin: 0 0 10px;
}
.enala-about-cta p {
    max-width: 520px;
    margin: 0 auto 22px;
    line-height: 1.75;
    color: rgba(255,255,255,.9);
}
.enala-about-cta-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
}
.enala-about-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 26px;
    border-radius: 999px;
    font-weight: 700;
    text-decoration: none !important;
    transition: transform .25s ease, box-shadow .25s ease;
}
.enala-about-cta-btn.primary {
    background: var(--enala-lime);
    color: #161616 !important;
}
.enala-about-cta-btn.secondary {
    background: rgba(255,255,255,.12);
    color: #fff !important;
    border: 1px solid rgba(255,255,255,.25);
}
.enala-about-cta-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(0,0,0,.15);
}

@media (max-width: 992px) {
    .enala-about-story-grid { grid-template-columns: 1fr; }
    .enala-about-visual { min-height: 300px; max-width: 480px; margin: 0 auto; }
    .enala-about-points { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .enala-about-points,
    .enala-about-stats { grid-template-columns: 1fr; }
    .enala-about-visual-main { width: 100%; }
    .enala-about-visual-accent {
        position: relative;
        inset: auto;
        width: 85%;
        margin: -40px auto 0;
        display: block;
    }
}
</style>
@endpush

@section('content')
<script>document.body.classList.add('enala-about-page');</script>

@php
    $isEn = app()->getLocale() == 'en';
    $companyName = $isEn ? ($setting->name_en ?? $setting->name) : $setting->name;
    $imgMain = asset('dashboard_files/img/saudi/02-about-neom-palms.jpg');
    $imgAccent = asset('dashboard_files/img/saudi/03-about-jeddah-palms.jpg');
    $title = $isEn ? ($about->title_en ?: $about->title) : $about->title;
    $subtitle = $isEn ? ($about->subtitle_en ?: $about->subtitle) : $about->subtitle;
    $intro = $isEn ? ($about->intro_en ?: $about->intro) : $about->intro;
    $pointIcons = ['fa-solid fa-award', 'fa-solid fa-gem', 'fa-solid fa-headset', 'fa-solid fa-truck-fast'];
    $points = [];
    foreach (['point1','point2','point3','point4'] as $i => $p) {
        if ($about->$p) {
            $points[] = [
                'text' => $isEn ? ($about->{$p . '_en'} ?: $about->$p) : $about->$p,
                'icon' => $pointIcons[$i] ?? 'fa-solid fa-circle-check',
            ];
        }
    }
@endphp

<section class="enala-about">
    <header class="enala-about-hero" style="background-image: linear-gradient(135deg, rgba(22,34,28,.78) 0%, rgba(54,81,64,.85) 100%), url('{{ $heroImage }}');">
        <div class="enala-about-hero-inner">
            <span class="enala-about-hero-badge">🌿 {{ $companyName }}</span>
            <h1>{!! $title !!}</h1>
            @if($subtitle)
                <p>{!! $subtitle !!}</p>
            @endif
        </div>
    </header>

    <section class="enala-about-story">
        <div class="enala-about-story-grid">
            <div class="enala-about-visual">
                <img src="{{ $imgMain }}" alt="{{ strip_tags($title) }}" class="enala-about-visual-main" loading="lazy">
                <img src="{{ $imgAccent }}" alt="{{ strip_tags($title) }}" class="enala-about-visual-accent" loading="lazy">
                <div class="enala-about-visual-badge">
                    <strong>+10</strong>
                    {{ $isEn ? 'Years of experience' : 'سنوات خبرة' }}
                </div>
            </div>
            <div class="enala-about-text">
                <h2>{{ $isEn ? 'Our story' : 'قصتنا' }}</h2>
                @if($intro)
                    <p class="enala-about-intro">{!! $intro !!}</p>
                @endif
                <div class="enala-about-company">
                    {!! __('messages.about_paragraph', ['company' => $companyName]) !!}
                </div>
                <div class="enala-about-stats">
                    <div class="enala-about-stat">
                        <strong>500+</strong>
                        <span>{{ $isEn ? 'Completed projects' : 'مشروع منجز' }}</span>
                    </div>
                    <div class="enala-about-stat">
                        <strong>11+</strong>
                        <span>{{ $isEn ? 'Specialized services' : 'خدمة متخصصة' }}</span>
                    </div>
                    <div class="enala-about-stat">
                        <strong>24/7</strong>
                        <span>{{ $isEn ? 'Customer support' : 'دعم العملاء' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(count($points))
    <section class="enala-about-values">
        <div class="enala-about-values-head">
            <h2>{{ $isEn ? 'Why choose us?' : 'لماذا تختارنا؟' }}</h2>
            <p>{{ $isEn ? 'We combine expertise, quality, and commitment in every project we deliver across the Kingdom.' : 'نجمع بين الخبرة والجودة والالتزام في كل مشروع ننفّذه في أنحاء المملكة.' }}</p>
        </div>
        <div class="enala-about-points">
            @foreach($points as $point)
                <div class="enala-about-point">
                    <div class="enala-about-point-icon">
                        <i class="{{ $point['icon'] }}"></i>
                    </div>
                    <h3>{!! $point['text'] !!}</h3>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <section class="enala-about-cta">
        <h2>{{ __('messages.contact_green') }} 🌿</h2>
        <p>{{ __('messages.contact_team') }}</p>
        <div class="enala-about-cta-btns">
            <a href="{{ route('servicepag.show') }}" class="enala-about-cta-btn primary">
                <i class="fa-solid fa-leaf"></i>
                {{ __('messages.Explore_our_service') }}
            </a>
            <a href="{{ route('pag.contact') }}" class="enala-about-cta-btn secondary">
                <i class="fa-solid fa-envelope"></i>
                {{ __('messages.contact') }}
            </a>
        </div>
    </section>
</section>
@endsection
