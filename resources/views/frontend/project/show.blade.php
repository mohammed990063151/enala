@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', $project->title_en)->first(); @endphp
@if($seo)<title>{{ $seo->title }}</title>@else<title>{{ app()->getLocale() == 'en' ? ($project->title_en ?: $project->title) : $project->title }} | TreeLine</title>@endif
@endsection

@section('content')
@php $isEn = app()->getLocale() == 'en'; @endphp

@php $projectFallback = media_fallback('project'); @endphp
<section class="rb-page-hero" style="background-image:url('{{ $project->image_url }}'), url('{{ $projectFallback }}')">
    <div class="container">
        <nav class="rb-breadcrumb"><a href="{{ route('projects.items') }}">{{ __('messages.projects') }}</a> / <span>{{ $isEn ? ($project->title_en ?: $project->title) : $project->title }}</span></nav>
        <h1>{{ $isEn ? ($project->title_en ?: $project->title) : $project->title }}</h1>
        @php
            $short = $isEn
                ? ($project->short_description_en ?: $project->short_description)
                : ($project->short_description ?: $project->short_description_en);
            $place = $isEn
                ? (($project->location_en ?: $project->location) ?: $project->city)
                : ($project->location ?: $project->city);
        @endphp
        @if($short)<p>{{ $short }}</p>@endif
        <div class="tl-project-meta" style="margin-top:20px;">
            @if($place)<span class="tl-project-meta-item"><i class="fas fa-map-marker-alt"></i> {{ $place }}</span>@endif
            @if($project->completion_date)<span class="tl-project-meta-item"><i class="fas fa-calendar-check"></i> {{ $project->completion_date->format('Y-m-d') }}</span>@endif
            @if($project->area)<span class="tl-project-meta-item"><i class="fas fa-ruler-combined"></i> {{ $project->area }}</span>@endif
            @if($project->client_name)<span class="tl-project-meta-item"><i class="fas fa-building"></i> {{ $project->client_name }}</span>@endif
            @if($project->service_type)<span class="tl-project-meta-item"><i class="fas fa-leaf"></i> {{ $project->service_type }}</span>@endif
        </div>
    </div>
</section>

@if($project->images->count())
<section class="rb-content-block">
    <div class="container">
        <div class="rb-section-head anim anim-up fx-line-draw"><h2>{{ __('messages.Project_photos') }}</h2></div>
        <div class="rb-portfolio-grid">
            @foreach($project->images as $img)
                <div class="rb-portfolio-item is-revealed"><img src="{{ media_url($img->image, 'gallery') }}" alt="{{ $isEn ? ($project->title_en ?: $project->title) : $project->title }}" loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}" decoding="async" data-fallback="{{ media_fallback('gallery') }}"></div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($project->description)
<section class="rb-content-block" style="background:var(--rb-cream);">
    <div class="container rb-prose rb-cms-content anim anim-up">
        <h2>{{ $isEn ? 'Project Details' : 'تفاصيل المشروع' }}</h2>
        {!! cms_html($isEn ? ($project->description_en ?: $project->description) : $project->description) !!}
    </div>
</section>
@endif

@if($project->features->count())
<section class="rb-content-block">
    <div class="container rb-prose anim anim-left">
        <h2>{{ __('messages.Project_Features') }}</h2>
        <ul>@foreach($project->features as $f)<li>{{ $isEn ? ($f->title_en ?: $f->title) : $f->title }}</li>@endforeach</ul>
    </div>
</section>
@endif

<section class="rb-cta-strip anim anim-flip">
    <h2>{{ $isEn ? 'Want a similar project?' : 'تريد مشروعاً مشابهاً؟' }}</h2>
    <div class="rb-hero-btns">
        <a href="{{ route('pag.contact') }}#quote-form" class="rb-btn rb-btn-gold">{{ __('messages.request_quote') }}</a>
        <a href="{{ route('projects.items') }}" class="rb-btn rb-btn-outline">{{ $isEn ? 'More Projects' : 'المزيد من المشاريع' }}</a>
    </div>
</section>
@endsection
