@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', 'About me')->first(); @endphp
@if($seo)<title>{{ $seo->title }}</title>@else<title>{{ __('messages.about') }} | TreeLine</title>@endif
@endsection

@section('content')
@php
    $isEn = app()->getLocale() == 'en';
    $heroImage = ($about && $about->header_image && is_file(public_path($about->header_image)))
        ? asset($about->header_image) : asset('dashboard_files/img/saudi/02-about-neom-palms.jpg');

    $storyImage = ($whyus->image1 ?? false) && is_file(public_path($whyus->image1))
        ? asset($whyus->image1)
        : (($story->image1 ?? false) && is_file(public_path($story->image1))
            ? asset($story->image1)
            : asset('dashboard_files/img/saudi/03-story-garden.jpg'));

    $whyTitle = $isEn
        ? ($whyus->title_en ?? 'Why Us?')
        : ($whyus->title ?? 'لماذا نحن؟');

    $whyBody = $isEn
        ? ($story->description_en ?? $story->description ?? $whyus->description_en ?? $whyus->description ?? '')
        : ($story->description ?? $whyus->description ?? '');

    $intro = $isEn
        ? ($about->intro_en ?? $about->intro ?? '')
        : ($about->intro ?? '');

    $blocks = [
        [
            'label' => $isEn ? 'Our Vision' : 'رؤيتنا',
            'text'  => $isEn ? ($about->point1_en ?? $about->point1 ?? '') : ($about->point1 ?? ''),
        ],
        [
            'label' => $isEn ? 'Our Mission' : 'رسالتنا',
            'text'  => $isEn ? ($about->point2_en ?? $about->point2 ?? '') : ($about->point2 ?? ''),
        ],
        [
            'label' => $isEn ? 'Our Values' : 'قيمنا',
            'text'  => $isEn ? ($about->point3_en ?? $about->point3 ?? '') : ($about->point3 ?? ''),
        ],
        [
            'label' => $isEn ? 'Our Approach' : 'نهجنا',
            'text'  => $isEn ? ($about->point4_en ?? $about->point4 ?? '') : ($about->point4 ?? ''),
        ],
    ];
    $blocks = array_values(array_filter($blocks, fn ($b) => filled(trim(strip_tags((string) $b['text'])))));

    // إذا كان وصف "لماذا نحن" يحتوي الرؤية والرسالة، لا نكرر النقاط
    $whyHasStructured = $whyBody && (
        str_contains($whyBody, 'رؤيتنا') || str_contains($whyBody, 'رسالتنا') ||
        str_contains($whyBody, 'Our Vision') || str_contains($whyBody, 'Our Mission')
    );
    if ($whyHasStructured) {
        $blocks = [];
    }

    $c1 = ($counter->count1 ?? 0) ?: 500;
    $c2 = ($counter->count2 ?? 0) ?: 10;
    $c3 = ($counter->count3 ?? 0) ?: 10000;
    $t1 = $isEn ? ($counter->title1_en ?? 'Completed Projects') : ($counter->title1 ?? 'مشروع منجز');
    $t2 = $isEn ? ($counter->title2_en ?? 'Years of Experience') : ($counter->title2 ?? 'سنوات خبرة');
    $t3 = $isEn ? ($counter->title3_en ?? 'Satisfied Clients') : ($counter->title3 ?? 'عميل راضٍ');
@endphp

{{-- Hero --}}
<section class="rb-page-hero" style="background-image:url('{{ $heroImage }}')">
    <div class="container">
        <nav class="rb-breadcrumb">
            <a href="{{ route('frontend.home') }}">{{ __('messages.home') }}</a> /
            <span>{{ __('messages.about') }}</span>
        </nav>
        <h1>{{ $isEn ? ($about->title_en ?? 'About TreeLine') : ($about->title ?? 'من نحن') }}</h1>
        <p>{{ cms_plain($isEn ? ($about->subtitle_en ?? '') : ($about->subtitle ?? '')) }}</p>
    </div>
</section>

{{-- Intro --}}
<section class="rb-brand">
    <div class="container anim anim-up">
        <span class="rb-brand-label">TREELINE</span>
        <h2 class="fx-shimmer">{{ $isEn ? 'For Trading & Contracting' : 'للتجارة والمقاولات' }}</h2>
        @if($intro)
            <div class="rb-cms-content" style="max-width:820px;margin:0 auto;">
                {!! cms_html($intro) !!}
            </div>
        @endif
    </div>
</section>

{{-- لماذا نحن؟ --}}
<section class="rb-story rb-about-why">
    <div class="container rb-story-grid">
        <div class="rb-story-image anim anim-left">
            <img src="{{ $storyImage }}" alt="{{ $whyTitle }}" onerror="this.src='{{ $heroImage }}'">
        </div>
        <div class="rb-story-content anim anim-right">
            <span class="rb-label">{{ $isEn ? 'Our Story' : 'قصتنا' }}</span>
            <h2>{{ $whyTitle }}</h2>

            @if($whyBody)
                <div class="rb-cms-content rb-about-why-body">
                    {!! cms_html($whyBody) !!}
                </div>
            @endif

            @if(count($blocks))
                <div class="rb-about-blocks">
                    @foreach($blocks as $block)
                        <div class="rb-about-block anim anim-up">
                            <h3 class="rb-about-block-label">{{ $block['label'] }}</h3>
                            <div class="rb-cms-content">
                                {!! cms_html($block['text']) !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="rb-hero-btns" style="margin-top:28px;">
                <a href="{{ route('frontend.services') }}" class="rb-btn rb-btn-dark">{{ __('messages.explore_services') }}</a>
                <a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-gold">{{ __('messages.contact') }}</a>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="rb-trust">
    <div class="container rb-trust-inner">
        <p class="rb-trust-eyebrow anim anim-up">{{ $isEn ? 'Trust Us' : 'ثق بنا' }}</p>
        <h2 class="rb-trust-title anim anim-up">{{ $isEn ? 'WE ARE AUTHENTIC' : 'نحن أصيلون' }}</h2>
        <div class="rb-trust-stats anim-group">
            <div class="rb-trust-stat anim anim-zoom anim-child">
                <div class="rb-trust-stat-num"><span data-count="{{ $c2 }}" data-prefix="+">0</span></div>
                <div class="rb-trust-stat-label">{{ $t2 }}</div>
            </div>
            <div class="rb-trust-stat anim anim-zoom anim-child">
                <div class="rb-trust-stat-num"><span data-count="{{ $c1 }}" data-prefix="+">0</span></div>
                <div class="rb-trust-stat-label">{{ $t1 }}</div>
            </div>
            <div class="rb-trust-stat anim anim-zoom anim-child">
                <div class="rb-trust-stat-num"><span data-count="{{ $c3 }}" data-prefix="+">0</span></div>
                <div class="rb-trust-stat-label">{{ $t3 }}</div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="rb-cta-strip anim anim-flip">
    <h2>{{ $isEn ? 'Ready to partner with TreeLine?' : 'جاهز للشراكة مع TreeLine؟' }}</h2>
    <div class="rb-hero-btns">
        <a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-gold">{{ __('messages.contact') }}</a>
        <a href="{{ route('projects.items') }}" class="rb-btn rb-btn-outline">{{ $isEn ? 'Our Projects' : 'مشاريعنا' }}</a>
    </div>
</section>
@endsection
