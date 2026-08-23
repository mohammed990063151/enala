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
    $storyPoints = [];
    for ($i = 1; $i <= 4; $i++) {
        $pt = $isEn ? ($about?->{'point'.$i.'_en'} ?? $about?->{'point'.$i}) : ($about?->{'point'.$i});
        if ($pt) $storyPoints[] = strip_tags($pt);
    }
@endphp

<section class="rb-page-hero" style="background-image:url('{{ $heroImage }}')">
    <div class="container">
        <nav class="rb-breadcrumb"><a href="{{ route('frontend.home') }}">{{ __('messages.home') }}</a> / <span>{{ __('messages.about') }}</span></nav>
        <h1>{{ $isEn ? ($about->title_en ?? 'About TreeLine') : ($about->title ?? 'من نحن') }}</h1>
        <p>{{ cms_plain($isEn ? ($about->subtitle_en ?? '') : ($about->subtitle ?? '')) }}</p>
    </div>
</section>

<section class="rb-brand">
    <div class="container anim anim-up">
        <span class="rb-brand-label">TREELINE</span>
        <h2 class="fx-shimmer">{{ $isEn ? 'For Trading & Contracting' : 'للتجارة والمقاولات' }}</h2>
        <div class="rb-cms-content">
            {!! cms_html($isEn ? ($about->intro_en ?? $about->intro ?? '') : ($about->intro ?? '')) !!}
        </div>
    </div>
</section>

<section class="rb-trust">
    <div class="container rb-trust-inner">
        <p class="rb-trust-eyebrow anim anim-up">{{ $isEn ? 'Trust Us' : 'ثق بنا' }}</p>
        <h2 class="rb-trust-title anim anim-up">{{ $isEn ? 'WE ARE AUTHENTIC' : 'نحن أصيلون' }}</h2>
        <div class="rb-trust-stats anim-group">
            <div class="rb-trust-stat anim anim-zoom anim-child"><div class="rb-trust-stat-num"><span data-count="10" data-prefix="+">0</span></div><div class="rb-trust-stat-label">{{ $isEn ? 'Years' : 'سنوات خبرة' }}</div></div>
            <div class="rb-trust-stat anim anim-zoom anim-child"><div class="rb-trust-stat-num"><span data-count="500" data-prefix="+">0</span></div><div class="rb-trust-stat-label">{{ $isEn ? 'Projects' : 'مشروع' }}</div></div>
            <div class="rb-trust-stat anim anim-zoom anim-child"><div class="rb-trust-stat-num"><span data-count="10000" data-prefix="+">0</span></div><div class="rb-trust-stat-label">{{ $isEn ? 'Clients' : 'عميل' }}</div></div>
        </div>
    </div>
</section>

<section class="rb-story">
    <div class="container rb-story-grid">
        <div class="rb-story-image anim anim-left"><img src="{{ asset('dashboard_files/img/saudi/03-story-garden.jpg') }}" alt="" onerror="this.src='{{ $heroImage }}'"></div>
        <div class="rb-story-content anim anim-right">
            <span class="rb-label">{{ $isEn ? 'Vision & Mission' : 'الرؤية والرسالة' }}</span>
            <h2>{{ $isEn ? 'Our Qualifications' : 'مؤهلاتنا ونهجنا' }}</h2>
            <div class="rb-cms-content">
                {!! cms_html($isEn ? ($about->point1_en ?? $about->point1 ?? '') : ($about->point1 ?? '')) !!}
            </div>
            <ul class="rb-checklist">
                @foreach($storyPoints as $pt)<li><i class="fas fa-check"></i> {{ $pt }}</li>@endforeach
            </ul>
            <a href="{{ route('frontend.services') }}" class="rb-btn rb-btn-dark">{{ __('messages.explore_services') }}</a>
        </div>
    </div>
</section>

<section class="rb-cta-strip anim anim-flip">
    <h2>{{ $isEn ? 'Ready to partner with TreeLine?' : 'جاهز للشراكة مع TreeLine؟' }}</h2>
    <div class="rb-hero-btns"><a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-gold">{{ __('messages.contact') }}</a></div>
</section>
@endsection
