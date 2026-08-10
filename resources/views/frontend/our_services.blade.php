@extends('frontend.layouts.master')

@section('seo')
@php
$pageName = 'services';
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

@section('title', __('messages.services') . ' - ' . (app()->getLocale() == 'en' ? ($setting->name_en ?? $setting->name) : $setting->name))

@push('styles')
<style>
/* ===== Services page — full bleed hero + seamless gallery ===== */
body.enala-services-page #header-wrapper.header-top-absolute {
    position: absolute !important;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    width: 100%;
}
body.enala-services-page .inner-wrapper {
    overflow-x: clip;
}

.enala-svc-page {
    --enala-green: #365140;
    --enala-green-dark: #2b4234;
    --enala-lime: #D9EF82;
    --enala-cream: #fffaf6;
    --enala-ink: #161616;
    --header-h: var(--header-height, 110px);
    margin: 0;
    padding: 0;
}

/* Hero — يلتصق بالهيدر بدون فراغ */
.enala-svc-hero {
    position: relative;
    margin-top: 0;
    padding: calc(var(--header-h) + clamp(48px, 8vw, 72px)) clamp(20px, 5vw, 48px) 0;
    color: #fff;
    overflow: hidden;
    background:
        linear-gradient(180deg, rgba(22,34,28,.72) 0%, rgba(54,81,64,.88) 55%, var(--enala-cream) 100%),
        url('{{ asset('dashboard_files/img/saudi/15-service-landscape.jpg') }}') center/cover no-repeat;
    min-height: clamp(420px, 58vh, 560px);
}
.enala-svc-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 820px;
    margin: 0 auto;
    text-align: center;
    padding-bottom: clamp(32px, 5vw, 48px);
}
.enala-svc-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    border-radius: 999px;
    background: rgba(217,239,130,.2);
    border: 1px solid rgba(217,239,130,.4);
    color: var(--enala-lime);
    font-size: .9rem;
    font-weight: 600;
    margin-bottom: 18px;
}
.enala-svc-hero h1 {
    font-size: clamp(1.85rem, 4.5vw, 2.85rem);
    font-weight: 800;
    line-height: 1.3;
    margin: 0 0 14px;
}
.enala-svc-hero h1 span { color: var(--enala-lime); }
.enala-svc-hero > .enala-svc-hero-inner > p {
    font-size: clamp(.98rem, 1.7vw, 1.12rem);
    line-height: 1.85;
    color: rgba(255,255,255,.92);
    margin: 0;
}

.enala-svc-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    max-width: 680px;
    margin: 28px auto 0;
}
.enala-svc-stat {
    padding: 16px 10px;
    border-radius: 14px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.14);
    backdrop-filter: blur(8px);
}
.enala-svc-stat strong {
    display: block;
    font-size: 1.4rem;
    color: var(--enala-lime);
}
.enala-svc-stat span {
    font-size: .82rem;
    color: rgba(255,255,255,.88);
}

/* ===== معرض مستمر — صفّان بدون قطع ===== */
.enala-svc-showcase {
    position: relative;
    z-index: 3;
    margin-top: -1px;
    padding: clamp(28px, 4vw, 40px) 0 clamp(36px, 5vw, 56px);
    background: var(--enala-cream);
}
.enala-svc-showcase-head {
    text-align: center;
    max-width: 620px;
    margin: 0 auto clamp(24px, 3.5vw, 36px);
    padding-inline: 20px;
}
.enala-svc-showcase-head h2 {
    font-size: clamp(1.45rem, 2.8vw, 1.9rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 8px;
}
.enala-svc-showcase-head p {
    color: #666;
    margin: 0;
    line-height: 1.7;
    font-size: .95rem;
}

.enala-svc-marquee-zone {
    display: flex;
    flex-direction: column;
    gap: 14px;
    width: 100%;
    overflow: hidden;
}
.enala-svc-marquee-row {
    overflow: hidden;
    width: 100%;
    direction: ltr;
}
.enala-svc-marquee-track {
    display: flex;
    width: max-content;
    gap: 16px;
    will-change: transform;
}
.enala-svc-marquee-row--forward .enala-svc-marquee-track {
    animation: enalaMarqueeFwd 45s linear infinite;
}
.enala-svc-marquee-row--reverse .enala-svc-marquee-track {
    animation: enalaMarqueeRev 50s linear infinite;
}
.enala-svc-marquee-zone:hover .enala-svc-marquee-track {
    animation-play-state: paused;
}

.enala-svc-marquee-item {
    flex: 0 0 auto;
    width: clamp(220px, 22vw, 300px);
    height: clamp(150px, 16vw, 200px);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(54,81,64,.14);
    border: 2px solid rgba(255,255,255,.85);
}
.enala-svc-marquee-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .4s ease;
}
.enala-svc-marquee-item:hover img {
    transform: scale(1.06);
}

@keyframes enalaMarqueeFwd {
    from { transform: translate3d(0, 0, 0); }
    to   { transform: translate3d(-50%, 0, 0); }
}
@keyframes enalaMarqueeRev {
    from { transform: translate3d(-50%, 0, 0); }
    to   { transform: translate3d(0, 0, 0); }
}

/* ===== شبكة الخدمات ===== */
.enala-svc-grid-section {
    padding: clamp(20px, 3vw, 32px) clamp(16px, 4vw, 40px) clamp(56px, 8vw, 88px);
    background: var(--enala-cream);
}
.enala-svc-grid-head {
    text-align: center;
    max-width: 680px;
    margin: 0 auto clamp(32px, 4vw, 48px);
}
.enala-svc-grid-head h2 {
    font-size: clamp(1.55rem, 3vw, 2.1rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 10px;
}
.enala-svc-grid-head p {
    color: #555;
    line-height: 1.75;
    margin: 0;
}
.enala-svc-grid {
    display: flex;
    flex-direction: column;
    gap: clamp(14px, 2vw, 20px);
    max-width: 960px;
    margin: 0 auto;
}

.enala-svc-card {
    display: grid;
    grid-template-columns: minmax(200px, 280px) 1fr;
    align-items: stretch;
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 28px rgba(22,22,22,.06);
    border: 1px solid rgba(54,81,64,.08);
    text-decoration: none !important;
    color: inherit;
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.enala-svc-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(54,81,64,.14);
    border-color: rgba(54,81,64,.18);
}
.enala-svc-card-media {
    position: relative;
    min-height: 180px;
    overflow: hidden;
    background: var(--enala-green-dark);
}
.enala-svc-card-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}
.enala-svc-card:hover .enala-svc-card-media img { transform: scale(1.07); }
.enala-svc-card-media::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(22,34,28,.5), transparent 50%);
}
.enala-svc-card-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 2;
    width: 42px;
    height: 42px;
    border-radius: 11px;
    background: var(--enala-lime);
    color: var(--enala-green-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}
.enala-svc-card-body {
    padding: clamp(18px, 2.5vw, 26px) clamp(20px, 3vw, 28px);
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
}
.enala-svc-card-index {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: rgba(217,239,130,.35);
    color: var(--enala-green-dark);
    font-size: .78rem;
    font-weight: 800;
    flex-shrink: 0;
}
.enala-svc-card-head {
    display: flex;
    align-items: center;
    gap: 12px;
}
.enala-svc-card-body h3 {
    font-size: clamp(1.02rem, 1.8vw, 1.15rem);
    font-weight: 800;
    color: var(--enala-green);
    margin: 0;
    line-height: 1.45;
}
.enala-svc-card-body p {
    font-size: .92rem;
    color: #5a5a5a;
    line-height: 1.75;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.enala-svc-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 4px;
}
.enala-svc-card-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 999px;
    background: var(--enala-green);
    color: #fff !important;
    font-weight: 700;
    font-size: .86rem;
    flex-shrink: 0;
    transition: background .25s ease;
}
.enala-svc-card:hover .enala-svc-card-cta { background: var(--enala-green-dark); }

.enala-svc-cta {
    padding: clamp(52px, 7vw, 80px) 20px;
    background: linear-gradient(135deg, var(--enala-green), var(--enala-green-dark));
    text-align: center;
    color: #fff;
}
.enala-svc-cta h2 {
    font-size: clamp(1.45rem, 3vw, 1.95rem);
    font-weight: 800;
    margin: 0 0 10px;
}
.enala-svc-cta p {
    max-width: 540px;
    margin: 0 auto 22px;
    line-height: 1.75;
    color: rgba(255,255,255,.9);
}
.enala-svc-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 28px;
    border-radius: 999px;
    background: var(--enala-lime);
    color: var(--enala-ink) !important;
    font-weight: 800;
    text-decoration: none !important;
    transition: transform .25s ease, box-shadow .25s ease;
}
.enala-svc-cta-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(217,239,130,.35);
}

@media (max-width: 992px) {
    .enala-svc-stats { grid-template-columns: 1fr; max-width: 260px; }
}
@media (max-width: 640px) {
    .enala-svc-card {
        grid-template-columns: 1fr;
    }
    .enala-svc-card-media {
        min-height: 170px;
    }
    .enala-svc-card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
    .enala-svc-marquee-item {
        width: 200px;
        height: 140px;
    }
}
</style>
@endpush

@section('content')
<script>document.body.classList.add('enala-services-page');</script>

@php
    $galleryImages = collect();
    foreach ($services as $svc) {
        $galleryImages->push($svc->cover_image);
        foreach ($svc->images as $img) {
            $galleryImages->push($img->image);
        }
    }
    $galleryImages = $galleryImages->unique()->filter(fn ($p) => is_file(public_path($p)))->values();
    if ($galleryImages->isEmpty()) {
        $galleryImages = collect(['dashboard_files/img/saudi/15-service-landscape.jpg']);
    }
@endphp

<section class="enala-svc-page">
    <header class="enala-svc-hero">
        <div class="enala-svc-hero-inner">
            <div class="enala-svc-hero-badge">
                <i class="fa-solid fa-leaf"></i>
                {{ __('messages.Company_Services') }}
            </div>
            <h1>
                {{ __('messages.Company_Services') }}
                <span>{!! app()->getLocale() == 'en' ? $setting->name_en : $setting->name !!}</span>
            </h1>
            <p>{!! __('messages.about_paragraph', ['company' => app()->getLocale() == 'en' ? $setting->name_en : $setting->name]) !!}</p>
            <div class="enala-svc-stats">
                <div class="enala-svc-stat">
                    <strong>{{ $services->count() }}+</strong>
                    <span>{{ __('messages.services') }}</span>
                </div>
                <div class="enala-svc-stat">
                    <strong>100%</strong>
                    <span>{{ app()->getLocale() == 'en' ? 'Saudi quality' : 'جودة سعودية' }}</span>
                </div>
                <div class="enala-svc-stat">
                    <strong>24/7</strong>
                    <span>{{ app()->getLocale() == 'en' ? 'Support' : 'دعم مستمر' }}</span>
                </div>
            </div>
        </div>
    </header>

    <section class="enala-svc-showcase" aria-label="{{ __('messages.Our_portfolio') }}">
        <div class="enala-svc-showcase-head">
            <h2>{{ __('messages.Our_portfolio') }}</h2>
            <p>{{ __('messages.des_serveice') }}</p>
        </div>

        <div class="enala-svc-marquee-zone">
            {{-- صف أمامي — يتحرك لليسار --}}
            <div class="enala-svc-marquee-row enala-svc-marquee-row--forward">
                <div class="enala-svc-marquee-track">
                    @foreach($galleryImages->merge($galleryImages) as $path)
                        <div class="enala-svc-marquee-item">
                            <img src="{{ asset($path) }}" alt="{{ __('messages.Our_portfolio') }}" loading="lazy" decoding="async">
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- صف خلفي — عكس الاتجاه --}}
            <div class="enala-svc-marquee-row enala-svc-marquee-row--reverse">
                <div class="enala-svc-marquee-track">
                    @foreach($galleryImages->reverse()->merge($galleryImages->reverse()) as $path)
                        <div class="enala-svc-marquee-item">
                            <img src="{{ asset($path) }}" alt="{{ __('messages.Our_portfolio') }}" loading="lazy" decoding="async">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="enala-svc-grid-section">
        <div class="enala-svc-grid-head">
            <h2>{{ __('messages.Company_Services') }}</h2>
            <p>{{ __('messages.des_serveice') }}</p>
        </div>
        <div class="enala-svc-grid">
            @foreach($services as $index => $service)
                @php
                    $title = app()->getLocale() == 'en' ? ($service->title_en ?: $service->title) : $service->title;
                    $desc = app()->getLocale() == 'en'
                        ? ($service->short_description_en ?: $service->description_en ?: $service->description)
                        : ($service->short_description ?: $service->description);
                    $cover = $service->cover_image;
                @endphp
                <a href="{{ route('services.show', $service->slug) }}"
                   class="enala-svc-card"
                   aria-label="{{ $title }}">
                    <div class="enala-svc-card-media">
                        <img src="{{ asset($cover) }}"
                             alt="{{ $title }}"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('dashboard_files/img/saudi/15-service-landscape.jpg') }}';">
                        <span class="enala-svc-card-badge">
                            <i class="{{ $service->icon ?? 'fa-solid fa-leaf' }}"></i>
                        </span>
                    </div>
                    <div class="enala-svc-card-body">
                        <div class="enala-svc-card-head">
                            <span class="enala-svc-card-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $title }}</h3>
                        </div>
                        <p>{!! Str::limit(strip_tags($desc), 120) !!}</p>
                        <div class="enala-svc-card-footer">
                            <span class="enala-svc-card-cta">
                                {{ __('messages.View_details') }}
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="enala-svc-cta">
        <h2>{{ __('messages.contact_green') }} 🌿</h2>
        <p>{{ __('messages.contact_team') }}</p>
        <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->phone ?? '') }}" target="_blank" rel="noopener noreferrer" class="enala-svc-cta-btn">
            <i class="fa-brands fa-whatsapp"></i>
            {{ __('messages.Contact_via_WhatsApp') }}
        </a>
    </section>
</section>
@endsection
