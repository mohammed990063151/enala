@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', 'Project')->first(); @endphp
@if($seo)<title>{{ $seo->title }}</title>@else<title>{{ __('messages.projects') }} | TreeLine</title>@endif
@endsection

@section('content')
@php $isEn = app()->getLocale() == 'en'; @endphp

@php $projectFallback = media_fallback('project'); @endphp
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
            <select id="filter-city" class="tl-filter-select"><option value="all">{{ $isEn ? 'All Cities' : 'كل المدن' }}</option>@foreach($projects->pluck('city')->filter()->unique() as $city)<option value="{{ $city }}">{{ $city }}</option>@endforeach</select>
        </div>
        <div class="rb-portfolio-grid">
            @forelse($projects as $project)
                <a href="{{ route('testimonials', $project->slug) }}"
                   class="rb-portfolio-item tl-project-card is-revealed"
                   data-category="{{ $project->category ?? 'residential' }}"
                   data-city="{{ $project->city ?? '' }}"
                   data-service="{{ $project->service_type ?? '' }}">
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}" decoding="async" data-fallback="{{ $projectFallback }}">
                    <div class="rb-portfolio-overlay">
                        <h4>{{ $isEn ? ($project->title_en ?: $project->title) : $project->title }}</h4>
                        @if($project->location)<p style="font-size:0.85rem;opacity:0.8;">{{ $project->location }}</p>@endif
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
