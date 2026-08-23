@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', 'Home')->first(); @endphp
@if($seo)
    <title>{{ $seo->title }}</title>
    <meta name="description" content="{{ $seo->description }}">
@else
    <title>TreeLine | {{ app()->getLocale() == 'en' ? 'Nurturing The Nature' : 'نحتضن الطبيعة' }}</title>
@endif
@endsection

@section('content')
@php
    $isEn = app()->getLocale() == 'en';
    $siteName = $isEn ? ($setting->name_en ?? 'TreeLine') : ($setting->name ?? 'TreeLine');
    $heroBg = ($section->image ?? false) ? asset($section->image) : asset('dashboard_files/img/saudi/01-hero-garden.jpg');

    $slideTaglines = $isEn
        ? ['Nurturing The Nature', 'Designing Green Spaces of Tomorrow', 'Transforming Landscapes Sustainably']
        : ['نحتضن الطبيعة', 'نصمّم مساحات الغد الخضراء', 'نحوّل المناظر الطبيعية باستدامة'];

    $heroSlides = collect([['image' => $heroBg, 'title' => $slideTaglines[0]]]);
    foreach ($gallery->take(2) as $i => $item) {
        $heroSlides->push(['image' => asset($item->image), 'title' => $slideTaglines[$i + 1] ?? $slideTaglines[0]]);
    }
    if ($heroSlides->count() < 3) {
        $heroSlides->push(['image' => asset('dashboard_files/img/saudi/02-about-neom-palms.jpg'), 'title' => $slideTaglines[2] ?? $slideTaglines[0]]);
    }

    $featuredServices = \App\Models\Pagservice::orderBy('sort_order')->take(3)->get();
    $allServices = \App\Models\Pagservice::orderBy('sort_order')->get();
    $featuredProjects = \App\Models\Project::with('images')->latest()->take(8)->get();

    $c1 = ($counter->count1 ?? 0) ?: 500;
    $c2 = ($counter->count2 ?? 0) ?: 10;
    $c3 = ($counter->count3 ?? 0) ?: 10000;
    $t1 = $isEn ? ($counter->title1_en ?? 'Completed Projects') : ($counter->title1 ?? 'مشروع منجز');
    $t2 = $isEn ? ($counter->title2_en ?? 'Years of Experience') : ($counter->title2 ?? 'سنوات خبرة');
    $t3 = $isEn ? ($counter->title3_en ?? 'Satisfied Clients') : ($counter->title3 ?? 'عميل راضٍ');

    $brandText = $isEn
        ? ($section->description_en ?? $section->description ?? '')
        : ($section->description ?? '');

    $storyPoints = [];
    for ($i = 1; $i <= 4; $i++) {
        $pt = $isEn ? ($about?->{'point'.$i.'_en'} ?? $about?->{'point'.$i}) : ($about?->{'point'.$i});
        if ($pt) $storyPoints[] = strip_tags($pt);
    }
    if (empty($storyPoints)) {
        $storyPoints = $isEn
            ? ['Sustainable Practices', 'Client-Centered Solutions', 'Experienced & Qualified Team', 'Comprehensive Project Management']
            : ['ممارسات مستدامة', 'حلول تركز على العميل', 'فريق ذو خبرة ومؤهل', 'إدارة مشاريع شاملة'];
    }

    $partners = $isEn
        ? ['InterContinental', 'Ministry of Health', 'Bupa', 'Al Sulaiman Real Estate', 'Rawajeh Holding']
        : ['إنتركونتيننتال', 'وزارة الصحة', 'بوبا', 'السليمان العقارية', 'رواجح القابضة'];

    $marqueeItems = $isEn
        ? ['Designing The Green Spaces Of Tomorrow', 'Nurturing Nature, Creating Beauty', 'Transforming Landscapes for a Sustainable Future']
        : ['نصمّم مساحات الغد الخضراء', 'نحتضن الطبيعة ونصنع الجمال', 'نحوّل المناظر الطبيعية لمستقبل مستدام'];

    $faqs = $isEn ? [
        ['q' => 'How can I request a consultation?', 'a' => 'Fill out the contact form on our website or reach us via phone or WhatsApp for a free consultation.'],
        ['q' => 'What areas do you serve?', 'a' => 'We provide services across Saudi Arabia — residential, commercial, hospitality, and government sectors.'],
        ['q' => 'Do you offer sustainable solutions?', 'a' => 'Yes — smart irrigation, native plants, and eco-friendly materials are core to our approach.'],
        ['q' => 'What types of projects do you handle?', 'a' => 'From home gardens to hotel resorts, green walls, roof gardens, and mega landscape projects.'],
    ] : [
        ['q' => 'كيف أطلب استشارة؟', 'a' => 'عبّئ نموذج التواصل في موقعنا أو تواصل معنا عبر الهاتف أو واتساب للحصول على استشارة مجانية.'],
        ['q' => 'ما المناطق التي تخدمونها؟', 'a' => 'نقدم خدماتنا في جميع أنحاء المملكة — سكني، تجاري، فندقي، وحكومي.'],
        ['q' => 'هل تقدمون حلولاً مستدامة؟', 'a' => 'نعم — الري الذكي والنباتات المحلية والمواد الصديقة للبيئة جزء أساسي من نهجنا.'],
        ['q' => 'ما أنواع المشاريع التي تنفّذونها؟', 'a' => 'من حدائق المنازل إلى منتجعات الفنادق والجدران الخضراء وحدائق الأسطح والمشاريع الضخمة.'],
    ];
@endphp

{{-- HERO SLIDER --}}
<section class="rb-hero-slider" id="rbHeroSlider">
    @foreach($heroSlides as $i => $slide)
        <div class="rb-slide {{ $i === 0 ? 'active' : '' }}" style="background-image:url('{{ $slide['image'] }}')">
            <div class="rb-slide-content">
                <h2>{{ $slide['title'] }}</h2>
                <div class="rb-hero-btns">
                    <a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-gold">{{ $isEn ? 'Contact Us Now' : 'تواصل معنا الآن' }}</a>
                    <a href="{{ route('projects.items') }}" class="rb-btn rb-btn-outline">{{ $isEn ? 'Our Projects' : 'مشاريعنا' }}</a>
                </div>
            </div>
        </div>
    @endforeach
    <button class="rb-slider-arrow rb-slider-prev" aria-label="Previous"><i class="fas fa-chevron-{{ $isEn ? 'left' : 'right' }}"></i></button>
    <button class="rb-slider-arrow rb-slider-next" aria-label="Next"><i class="fas fa-chevron-{{ $isEn ? 'right' : 'left' }}"></i></button>
    <div class="rb-slider-dots">
        @foreach($heroSlides as $i => $slide)
            <button type="button" class="{{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></button>
        @endforeach
    </div>
</section>

{{-- MARQUEE --}}
<div class="rb-marquee">
    <div class="rb-marquee-track">
        @foreach(array_merge($marqueeItems, $marqueeItems) as $item)
            <span class="rb-marquee-item">{{ $item }}</span>
        @endforeach
    </div>
</div>

{{-- BRAND INTRO --}}
<section class="rb-brand">
    <div class="container anim anim-up">
        <span class="rb-brand-label">{{ $siteName }}</span>
        <h2 class="fx-shimmer">TREELINE</h2>
        <div class="rb-cms-content">
            {!! cms_html($brandText ?: ($isEn
            ? 'TreeLine is a Saudi company specializing in landscape design, implementation and maintenance — restoring nature and beauty to our clients\' environments across residential, commercial, hospitality and government sectors.'
            : 'TreeLine شركة سعودية متخصصة في تصميم وتنفيذ وصيانة المناظر الطبيعية — نعيد الطابع الطبيعي والجمال إلى بيئات عملائنا في القطاعات السكنية والتجارية والفندقية والحكومية.')) !!}
        </div>
    </div>
</section>

{{-- TRUST / AUTHENTIC --}}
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

{{-- OUR STORY --}}
<section class="rb-story">
    <div class="container rb-story-grid">
        <div class="rb-story-image anim anim-left">
            <img src="{{ asset($about->image1 ?? 'dashboard_files/img/saudi/02-about-neom-palms.jpg') }}" alt="TreeLine">
        </div>
        <div class="rb-story-content anim anim-right anim-group">
            <span class="rb-label">{{ $isEn ? 'Our Story' : 'قصتنا' }}</span>
            <h2>{{ $isEn ? ($whyus->title_en ?? 'TreeLine For Trading & Contracting') : ($whyus->title ?? 'TreeLine للتجارة والمقاولات') }}</h2>
            <div class="rb-cms-content">
                {!! cms_html($isEn ? ($about->description_en ?? $about->description ?? '') : ($about->description ?? '')) !!}
            </div>
            <ul class="rb-checklist">
                @foreach($storyPoints as $point)
                    <li><i class="fas fa-check"></i> {{ $point }}</li>
                @endforeach
            </ul>
            <div class="rb-hero-btns">
                <a href="{{ route('frontend.about-us') }}" class="rb-btn rb-btn-dark">{{ $isEn ? 'More About Us' : 'المزيد عنا' }}</a>
                <a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-gold">{{ $isEn ? 'Contact Us Now' : 'تواصل الآن' }}</a>
            </div>
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section class="rb-services">
    <div class="container">
        <div class="rb-section-head anim anim-up fx-line-draw">
            <span class="rb-label">{{ $isEn ? 'Why Choose Us' : 'ليش تختارونا' }}</span>
            <h2>{{ __('messages.services') }}</h2>
            <div class="rb-cms-content">
                {!! cms_html($isEn ? ($whyus->description_en ?? '') : ($whyus->description ?? '')) !!}
            </div>
        </div>
        <div class="rb-svc-pillars anim-group">
            @forelse($featuredServices as $idx => $svc)
                <div class="rb-svc-pillar anim anim-up anim-child">
                    <div class="rb-svc-pillar-bg" style="background-image:url('{{ $svc->cover_image_url }}')"></div>
                    <div class="rb-svc-pillar-body">
                        <div class="rb-svc-pillar-num">0{{ $idx + 1 }}</div>
                        <h3>{{ $isEn ? ($svc->title_en ?: $svc->title) : $svc->title }}</h3>
                        <p>{{ cms_plain($isEn ? ($svc->short_description_en ?: $svc->description) : ($svc->short_description ?: $svc->description), 100) }}</p>
                        <a href="{{ route('services.show', $svc->slug) }}" class="rb-read-more">{{ $isEn ? 'Read More' : 'اقرأ المزيد' }} <i class="fas fa-arrow-{{ $isEn ? 'right' : 'left' }}"></i></a>
                    </div>
                </div>
            @empty
                @foreach([
                    [$isEn ? 'Design Works' : 'أعمال التصميم', $isEn ? 'Innovative sustainable designs for every project.' : 'تصاميم مستدامة مبتكرة لكل مشروع.'],
                    [$isEn ? 'Execution Works' : 'أعمال التنفيذ', $isEn ? 'Seamless execution bringing visions to life.' : 'تنفيذ سلس يحوّل الرؤى إلى واقع.'],
                    [$isEn ? 'Maintenance Works' : 'أعمال الصيانة', $isEn ? 'Reliable maintenance preserving project quality.' : 'صيانة موثوقة تحافظ على جودة المشروع.'],
                ] as $idx => $item)
                    <div class="rb-svc-pillar tl-stagger-item">
                        <div class="rb-svc-pillar-bg" style="background-image:url('{{ asset('dashboard_files/img/saudi/15-service-landscape.jpg') }}')"></div>
                        <div class="rb-svc-pillar-body">
                            <div class="rb-svc-pillar-num">0{{ $idx + 1 }}</div>
                            <h3>{{ $item[0] }}</h3>
                            <p>{{ $item[1] }}</p>
                            <a href="{{ route('frontend.services') }}" class="rb-read-more">{{ $isEn ? 'Read More' : 'اقرأ المزيد' }}</a>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
        @if($allServices->count() > 3)
            <div class="tl-text-center tl-mt-4">
                <a href="{{ route('frontend.services') }}" class="rb-btn rb-btn-dark rb-btn--inline">{{ __('messages.view_all_services') }} (+{{ $allServices->count() }})</a>
            </div>
        @endif
    </div>
</section>

{{-- CALL BANNER --}}
@if($setting->phone ?? false)
<section class="rb-call-banner anim anim-zoom">
    <h3>{{ $isEn ? 'Call Us Today' : 'اتصل بنا اليوم' }}</h3>
    <a href="tel:{{ $setting->phone }}" class="phone">{{ $setting->phone }}</a>
</section>
@endif

{{-- PROJECTS CAROUSEL --}}
@if($featuredProjects->count())
<section class="rb-projects">
    <div class="container">
        <div class="rb-section-head anim anim-blur fx-line-draw">
            <span class="rb-label">{{ $isEn ? 'Portfolio' : 'معرض الأعمال' }}</span>
            <h2>{{ $isEn ? 'Latest Projects' : 'أحدث المشاريع' }}</h2>
            <p>{{ __('messages.des_project') }}</p>
        </div>
        <div class="rb-carousel-wrap">
            <div class="rb-carousel" id="rbProjectsCarousel">
                @foreach($featuredProjects as $project)
                    <a href="{{ route('testimonials', $project->slug) }}" class="rb-project-card">
                        <div class="rb-project-card-bg" style="background-image:url('{{ $project->image_url }}')"></div>
                        <div class="rb-project-card-body">
                            @if($project->category)
                                <span class="rb-project-tag">{{ $project->category }}</span>
                            @endif
                            <h4>{{ $isEn ? ($project->title_en ?: $project->title) : $project->title }}</h4>
                            <p>{{ Str::limit($isEn ? ($project->short_description_en ?: $project->short_description) : ($project->short_description ?: $project->location), 80) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="rb-carousel-nav">
                <button type="button" class="rb-slider-arrow rb-carousel-prev" data-target="rbProjectsCarousel"><i class="fas fa-chevron-{{ $isEn ? 'left' : 'right' }}"></i></button>
                <a href="{{ route('projects.items') }}" class="rb-btn rb-btn-dark">{{ $isEn ? 'Discover All Projects' : 'اكتشف كل المشاريع' }}</a>
                <button type="button" class="rb-slider-arrow rb-carousel-next" data-target="rbProjectsCarousel"><i class="fas fa-chevron-{{ $isEn ? 'right' : 'left' }}"></i></button>
            </div>
        </div>
    </div>
</section>
@endif

{{-- FAQ --}}
<section class="rb-faq">
    <div class="container">
        <div class="rb-section-head anim anim-up fx-line-draw">
            <span class="rb-label">FAQ</span>
            <h2>{{ $isEn ? 'General Questions' : 'أسئلة شائعة' }}</h2>
        </div>
        <div class="rb-faq-list">
            @foreach($faqs as $i => $faq)
                <div class="rb-faq-item anim anim-up" style="transition-delay:{{ $i * 0.08 }}s">
                    <button type="button" class="rb-faq-q">{{ $faq['q'] }} <i class="fas fa-plus"></i></button>
                    <div class="rb-faq-a">{{ $faq['a'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CLIENTS --}}
<section class="rb-clients">
    <div class="container">
        <div class="rb-section-head anim anim-up" style="margin-bottom:40px;">
            <span class="rb-label" style="color:var(--rb-gold);">{{ $isEn ? 'Partners' : 'عملاؤنا' }}</span>
            <h2 style="color:#fff;">{{ $isEn ? 'Our Clients' : 'شركاء النجاح' }}</h2>
        </div>
        <div class="rb-clients-grid anim-group">
            @foreach($partners as $partner)
                <div class="rb-client-logo anim anim-zoom anim-child">{{ $partner }}</div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA STRIP --}}
<section class="rb-cta-strip anim anim-flip">
    <h2>{{ $isEn
        ? 'Transform outdoor spaces into captivating retreats that inspire, rejuvenate, and endure for generations.'
        : 'حوّل مساحاتك الخارجية إلى واحات ملهمة تدوم للأجيال القادمة' }}</h2>
    <div class="rb-hero-btns">
        <a href="{{ route('projects.items') }}" class="rb-btn rb-btn-gold">{{ $isEn ? 'See Our Work' : 'شاهد أعمالنا' }}</a>
        <a href="{{ route('pag.contact') }}" class="rb-btn rb-btn-outline">{{ $isEn ? 'Contact Us' : 'تواصل معنا' }}</a>
    </div>
</section>
@endsection
