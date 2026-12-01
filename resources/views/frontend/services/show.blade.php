@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', $service->title_en)->first(); @endphp
@if($seo)<title>{{ $seo->title }}</title>@else<title>{{ app()->getLocale() == 'en' ? ($service->title_en ?: $service->title) : $service->title }} | TreeLine</title>@endif
@endsection

@section('content')
@php
    $isEn = app()->getLocale() == 'en';
    $svcTitle = $isEn ? ($service->title_en ?: $service->title) : $service->title;
    $svcSubtitle = $isEn
        ? ($service->short_description_en ?: 'Integrated Implementation Services')
        : ($service->short_description ?: 'خدمات تنفيذ متكاملة');

    $introHtml = cms_html($isEn ? ($service->description_en ?: $service->description) : $service->description);
    if ($introHtml === '') {
        $introHtml = cms_html($isEn
            ? 'We deliver professional landscape design services that transform creative visions into tangible reality — making outdoor spaces functional, aesthetic and alive.'
            : 'نقدم خدمات تصميم لاندسكيب احترافية تحوّل الرؤى الإبداعية إلى واقع ملموس، مع تصميمات وظيفية وجمالية تجعل من المواقع الخارجية بيئات نابضة بالحياة.');
    }

    $partnerIntro = $isEn
        ? 'Our design team collaborates with engineering consultants and technical specialists to deliver integrated landscape solutions — from concept and 3D modeling to detailed construction drawings ready for execution.'
        : 'يتعاون فريق التصميم لدينا مع استشاريي الهندسة والمتخصصين الفنيين لتقديم حلول لاندسكيب متكاملة — من الفكرة والنمذجة ثلاثية الأبعاد إلى المخططات التفصيلية الجاهزة للتنفيذ.';

    $partnerClosing = $isEn
        ? 'This integrated approach ensures every project is delivered with engineering precision, aesthetic excellence and full compliance with local standards — from initial sketches to final implementation.'
        : 'يضمن هذا النهج المتكامل تنفيذ كل مشروع بدقة هندسية وتميز جمالي ومطابقة كاملة للمعايير المحلية — من المسودات الأولية إلى التنفيذ النهائي.';

    $defaultBullets = $isEn ? [
        ['ar' => '3D modeling & drawing production', 'en' => 'BIM Modeling and Drawing Production'],
        ['ar' => 'BIM drawings & plans preparation', 'en' => 'Preparation of BIM Drawings and Plans'],
        ['ar' => 'Planting & irrigation drawings', 'en' => 'Preparation of Planting and Irrigation Drawings'],
        ['ar' => 'Lighting & electrical works drawings', 'en' => 'Preparation of Lighting and Electrical Works Drawings'],
        ['ar' => 'Mechanical works drawings', 'en' => 'Preparation of Mechanical Works Drawings'],
        ['ar' => 'Infrastructure works drawings', 'en' => 'Preparation of Infrastructure Works Drawings'],
    ] : [
        ['ar' => 'تصميم النماذج ثلاثية الأبعاد وإنتاج المخططات', 'en' => 'BIM Modeling and Drawing Production'],
        ['ar' => 'إعداد مخططات ورسومات BIM', 'en' => 'Preparation of BIM Drawings and Plans'],
        ['ar' => 'إعداد مخططات الزراعة والري', 'en' => 'Preparation of Planting and Irrigation Drawings'],
        ['ar' => 'إعداد مخططات الإنارة والأعمال الكهربائية', 'en' => 'Preparation of Lighting and Electrical Works Drawings'],
        ['ar' => 'إعداد مخططات الأعمال الميكانيكية', 'en' => 'Preparation of Mechanical Works Drawings'],
        ['ar' => 'إعداد مخططات أعمال البنية التحتية', 'en' => 'Preparation of Infrastructure Works Drawings'],
    ];
@endphp

@php
    $svcFallback = media_fallback('service');
    $partnerFallback = media_fallback('partner');
    $projectFallback = media_fallback('project');
@endphp

{{-- Hero — صورة كاملة مثل Rabiah --}}
<section class="rb-page-hero rb-svc-hero" style="background-image:url('{{ $service->cover_image_url }}'), url('{{ $svcFallback }}')">
    <div class="container">
        <nav class="rb-breadcrumb">
            <a href="{{ route('frontend.home') }}">{{ __('messages.home') }}</a> /
            <a href="{{ route('frontend.services') }}">{{ __('messages.services') }}</a> /
            <span>{{ $svcTitle }}</span>
        </nav>
    </div>
</section>

{{-- مقدمة: صورة + عنوان | وصف --}}
<section class="rb-svc-detail-intro">
    <div class="container rb-svc-split">
        <div class="rb-svc-split-media anim anim-left">
            <img src="{{ $introImage }}" alt="{{ $svcTitle }}" loading="lazy" data-fallback="{{ $svcFallback }}">
        </div>
        <div class="rb-svc-split-body anim anim-right">
            <h1 class="rb-svc-detail-title">{{ $svcTitle }} <span class="rb-svc-pipe">|</span> {{ cms_plain($svcSubtitle) }}</h1>
            <div class="rb-cms-content">
                {!! $introHtml !!}
            </div>
        </div>
    </div>
</section>

{{-- شراكتنا في التصميم --}}
<section class="rb-svc-partner">
    <div class="container rb-svc-split rb-svc-split--reverse">
        <div class="rb-svc-split-media anim anim-right">
            <img src="{{ $partnerImage }}" alt="{{ $isEn ? 'Design partnership' : 'شراكتنا في التصميم' }}" loading="lazy" data-fallback="{{ $partnerFallback }}">
        </div>
        <div class="rb-svc-split-body anim anim-left">
            <h2 class="rb-svc-section-title">{{ $isEn ? 'Our Design Partnership' : 'شراكتنا في التصميم' }}</h2>
            <div class="rb-svc-partner-badge">TreeLine</div>
            <p>{{ $partnerIntro }}</p>
            <ul class="rb-svc-bullets">
                @if($service->features->count())
                    @foreach($service->features as $f)
                        <li>
                            {{ $isEn ? ($f->title_en ?: $f->title) : $f->title }}
                            @if(!$isEn && $f->title_en)
                                <span class="rb-svc-bullet-en">({{ $f->title_en }})</span>
                            @elseif($isEn && $f->title && $f->title !== ($f->title_en ?: $f->title))
                                <span class="rb-svc-bullet-en">({{ $f->title }})</span>
                            @endif
                        </li>
                    @endforeach
                @else
                    @foreach($defaultBullets as $bullet)
                        <li>
                            {{ $isEn ? $bullet['en'] : $bullet['ar'] }}
                            @if(!$isEn)
                                <span class="rb-svc-bullet-en">({{ $bullet['en'] }})</span>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>
            <p>{{ $partnerClosing }}</p>
        </div>
    </div>
</section>

{{-- أعمالنا في التصميم — شبكة مشاريع --}}
@if($relatedProjects->count())
<section class="rb-svc-works">
    <div class="container">
        <h2 class="rb-svc-section-title rb-svc-section-title--center anim anim-up fx-line-draw">
            {{ $isEn ? 'Our Work in Design' : 'أعمالنا في التصميم' }}
        </h2>
        <div class="rb-svc-works-grid">
            @foreach($relatedProjects as $project)
                <a href="{{ route('testimonials', $project->slug) }}" class="rb-svc-works-card">
                    <div class="rb-svc-works-img">
                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}" decoding="async" data-fallback="{{ $projectFallback }}">
                    </div>
                    <h3>{{ $isEn ? ($project->title_en ?: $project->title) : $project->title }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- مهام المكتب الفني --}}
@if($techImages->count())
<section class="rb-svc-tech">
    <div class="container">
        <h2 class="rb-svc-section-title rb-svc-section-title--center anim anim-up fx-line-draw">
            {{ $isEn ? 'Technical Office Tasks' : 'مهام المكتب الفني' }}
        </h2>
        <div class="rb-svc-tech-grid">
            @foreach($techImages as $img)
                <div class="rb-svc-tech-item">
                    <img src="{{ media_url($img->image, 'gallery') }}" alt="{{ $isEn ? 'Technical drawing' : 'مخطط فني' }}" loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}" decoding="async" data-fallback="{{ media_fallback('gallery') }}">
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="rb-cta-strip anim anim-flip">
    <h2>{{ $isEn ? 'Request a consultation for this service' : 'اطلب استشارة لهذه الخدمة' }}</h2>
    <div class="rb-hero-btns">
        <a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-gold">{{ __('messages.contact') }}</a>
        <a href="{{ route('frontend.services') }}" class="rb-btn rb-btn-outline">{{ $isEn ? 'All Services' : 'كل الخدمات' }}</a>
    </div>
</section>
@endsection
