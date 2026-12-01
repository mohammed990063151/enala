@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', 'services')->first(); @endphp
@if($seo)<title>{{ $seo->title }}</title>@else<title>{{ __('messages.services') }} | TreeLine</title>@endif
@endsection

@section('content')
@php
    $isEn = app()->getLocale() == 'en';
    $relatedProjects = \App\Models\Project::latest()->take(9)->get();
@endphp

@php
    $svcHero = media_fallback('service');
    $projectFallback = media_fallback('project');
@endphp
<section class="rb-page-hero" style="background-image:url('{{ $svcHero }}')">
    <div class="container">
        <nav class="rb-breadcrumb">
            <a href="{{ route('frontend.home') }}">{{ __('messages.home') }}</a> / <span>{{ __('messages.services') }}</span>
        </nav>
        <h1>{{ $isEn ? 'Landscape Design & Green Space Services' : 'أعمال تصميم لاندسكيب وتنسيق حدائق' }}</h1>
        <p>{{ $isEn ? 'Professional design, execution and maintenance — integrated solutions for every project.' : 'تصميم وتنفيذ وصيانة احترافية — حلول متكاملة لكل مشروع.' }}</p>
    </div>
</section>

<section class="rb-content-block">
    <div class="container rb-prose anim anim-up fx-line-draw">
        <h2>{{ $isEn ? 'Our Design Approach' : 'منهجيتنا في التصميم' }}</h2>
        <p>{{ $isEn
            ? 'We deliver professional landscape design services that transform creative visions into tangible reality — making outdoor spaces functional, aesthetic and alive.'
            : 'نقدم خدمات تصميم لاندسكيب احترافية تحوّل الرؤى الإبداعية إلى واقع ملموس — جاعلين من المواقع الخارجية بيئات وظيفية وجمالية نابضة بالحياة.' }}</p>
        <ul>
            <li>{{ $isEn ? 'Integrated technical plans for irrigation and smart planting systems.' : 'إعداد مخططات فنية متكاملة لأنظمة الزراعة والري الذكي.' }}</li>
            <li>{{ $isEn ? 'Artistic plant arrangement and pathway planning.' : 'تنسيق النباتات وتخطيط المسارات والممرات بلمسات فنية.' }}</li>
            <li>{{ $isEn ? 'Blending natural and structural elements for comfort and beauty.' : 'دمج العناصر الطبيعية والإنشائية لتعزيز راحة وجمال المكان.' }}</li>
        </ul>
    </div>
</section>

<section class="rb-services">
    <div class="container">
        <div class="rb-section-head anim anim-up fx-line-draw">
            <span class="rb-label">{{ __('messages.services') }}</span>
            <h2>{{ $isEn ? 'Our Work in Design' : 'أعمالنا في التصميم' }}</h2>
        </div>
        <div class="rb-svc-pillars anim-group">
            @forelse($pagservices as $idx => $svc)
                <div class="rb-svc-pillar anim anim-up anim-child">
                    <div class="rb-svc-pillar-bg" style="background-image:url('{{ $svc->cover_image_url }}'), url('{{ $svcHero }}')"></div>
                    <div class="rb-svc-pillar-body">
                        <div class="rb-svc-pillar-num">0{{ $idx + 1 }}</div>
                        <h3>{{ $isEn ? ($svc->title_en ?: $svc->title) : $svc->title }}</h3>
                        <p>{{ cms_plain($isEn ? ($svc->short_description_en ?: $svc->description) : ($svc->short_description ?: $svc->description), 90) }}</p>
                        <a href="{{ route('services.show', $svc->slug) }}" class="rb-read-more">{{ $isEn ? 'Read More' : 'اقرأ المزيد' }} <i class="fas fa-arrow-{{ $isEn ? 'right' : 'left' }}"></i></a>
                    </div>
                </div>
            @empty
                <p class="tl-text-center">{{ $isEn ? 'Services coming soon.' : 'الخدمات قريباً.' }}</p>
            @endforelse
        </div>
    </div>
</section>

@if($relatedProjects->count())
<section class="rb-content-block" style="background:var(--rb-cream);">
    <div class="container">
        <div class="rb-section-head anim anim-blur fx-line-draw">
            <h2>{{ $isEn ? 'Related Projects' : 'مشاريع ذات صلة' }}</h2>
        </div>
        <div class="rb-portfolio-grid anim-group">
            @foreach($relatedProjects as $project)
                <a href="{{ route('testimonials', $project->slug) }}" class="rb-portfolio-item anim anim-zoom anim-child">
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" loading="lazy" data-fallback="{{ $projectFallback }}">
                    <div class="rb-portfolio-overlay">
                        <h4>{{ $isEn ? ($project->title_en ?: $project->title) : $project->title }}</h4>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="rb-cta-strip anim anim-flip">
    <h2>{{ $isEn ? 'Ready to start your green project?' : 'جاهز تبدأ مشروعك الأخضر؟' }}</h2>
    <div class="rb-hero-btns">
        <a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-gold">{{ __('messages.contact') }}</a>
    </div>
</section>
@endsection
