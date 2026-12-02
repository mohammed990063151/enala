@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', 'Project')->first(); @endphp
@if($seo)<title>{{ $seo->title }}</title>@else<title>{{ __('messages.projects') }} | TreeLine</title>@endif
@endsection

@section('content')
@php
    $isEn = app()->getLocale() == 'en';
    $projectFallback = media_fallback('project');
    $cities = $projects->map(fn ($p) => $p->city ?: $p->location)->filter()->unique()->values();
@endphp

<section class="rb-page-hero" style="background-image:url('{{ $projectFallback }}')">
    <div class="container">
        <nav class="rb-breadcrumb"><a href="{{ route('frontend.home') }}">{{ __('messages.home') }}</a> / <span>{{ __('messages.projects') }}</span></nav>
        <h1>{{ __('messages.Our_Projects_Showcase') }}</h1>
        <p>{{ __('messages.des_project') }}</p>
    </div>
</section>

<section class="rb-content-block">
    <div class="container">
        <div class="tl-filters">
            <button class="tl-filter-btn active" data-filter="all">{{ $isEn ? 'All' : 'الكل' }}</button>
            <button class="tl-filter-btn" data-filter="residential">{{ $isEn ? 'Residential' : 'سكني' }}</button>
            <button class="tl-filter-btn" data-filter="hotel">{{ $isEn ? 'Hotels & Resorts' : 'فندقي' }}</button>
            <button class="tl-filter-btn" data-filter="government">{{ $isEn ? 'Government' : 'حكومي' }}</button>
            <select id="filter-city" class="tl-filter-select">
                <option value="all">{{ $isEn ? 'All Cities' : 'كل المدن' }}</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}">{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="rb-portfolio-grid">
            @forelse($projects as $project)
                @php
                    $title = $isEn ? ($project->title_en ?: $project->title) : $project->title;
                    $place = $isEn
                        ? (($project->location_en ?: $project->location) ?: $project->city)
                        : ($project->location ?: $project->city);
                    $cityVal = $project->city ?: $project->location;
                @endphp
                <a href="{{ route('testimonials', $project->slug) }}"
                   class="rb-portfolio-item tl-project-card is-revealed"
                   data-category="{{ $project->category ?: 'residential' }}"
                   data-city="{{ $cityVal }}"
                   data-service="{{ $project->service_type ?? '' }}">
                    <img src="{{ $project->image_url }}"
                         alt="{{ $title }}"
                         loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}"
                         decoding="async"
                         data-fallback="{{ $projectFallback }}">
                    <div class="rb-portfolio-overlay">
                        <h4>{{ $title }}</h4>
                        @if($place)
                            <p style="font-size:0.85rem;opacity:0.8;">{{ $place }}</p>
                        @endif
                        @if($project->completion_date)
                            <p style="font-size:0.8rem;opacity:0.75;">{{ $project->completion_date->format('Y-m-d') }}</p>
                        @endif
                    </div>
                </a>
            @empty
                <p style="grid-column:1/-1;text-align:center;color:var(--rb-muted);">{{ $isEn ? 'No projects yet.' : 'لا توجد مشاريع.' }}</p>
            @endforelse
        </div>
    </div>
</section>

<section class="rb-cta-strip anim anim-flip">
    <h2>{{ __('messages.Start_your_project_with_us_today') }}</h2>
    <div class="rb-hero-btns">
        <a href="{{ route('pag.contact') }}#quote-form" class="rb-btn rb-btn-gold">{{ __('messages.request_quote') }}</a>
    </div>
</section>
@endsection
