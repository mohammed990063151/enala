@extends('frontend.layouts.master')

@section('seo')
@php
$pageName = 'Contact';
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

@section('title', __('messages.contact') . ' - ' . (app()->getLocale() == 'en'
    ? ($setting->name_en ?? $setting->name)
    : $setting->name
))

@push('styles')
<style>
body.enala-contact-page #header-wrapper.header-top-absolute {
    position: absolute !important;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    width: 100%;
}
body.enala-contact-page .inner-wrapper { overflow-x: clip; }

.enala-contact {
    --enala-green: #365140;
    --enala-green-dark: #2b4234;
    --enala-lime: #D9EF82;
    --enala-cream: #fffaf6;
    --header-h: var(--header-height, 110px);
}

.enala-contact-hero {
    position: relative;
    padding: calc(var(--header-h) + clamp(48px, 8vw, 72px)) clamp(20px, 5vw, 48px) clamp(36px, 5vw, 52px);
    color: #fff;
    overflow: hidden;
    min-height: clamp(360px, 48vh, 480px);
    background:
        linear-gradient(180deg, rgba(22,34,28,.72) 0%, rgba(54,81,64,.88) 55%, var(--enala-cream) 100%),
        url('{{ asset('dashboard_files/img/saudi/07-gallery-riyadh-palms.jpg') }}') center/cover no-repeat;
}
.enala-contact-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 680px;
    margin: 0 auto;
    text-align: center;
}
.enala-contact-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    border-radius: 999px;
    background: rgba(217,239,130,.2);
    border: 1px solid rgba(217,239,130,.35);
    color: var(--enala-lime);
    font-size: .9rem;
    font-weight: 600;
    margin-bottom: 16px;
}
.enala-contact-hero h1 {
    font-size: clamp(1.85rem, 4vw, 2.75rem);
    font-weight: 800;
    margin: 0 0 12px;
    color: #fff;
}
.enala-contact-hero p {
    font-size: clamp(.98rem, 1.6vw, 1.1rem);
    line-height: 1.8;
    color: rgba(255,255,255,.92);
    margin: 0;
}

.enala-contact-quick {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    max-width: 900px;
    margin: clamp(-28px, -3vw, -20px) auto 0;
    padding: 0 clamp(16px, 4vw, 40px);
    position: relative;
    z-index: 5;
}
.enala-contact-chip {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 20px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 12px 32px rgba(54,81,64,.12);
    border: 1px solid rgba(54,81,64,.08);
    text-decoration: none !important;
    color: var(--enala-green) !important;
    font-weight: 700;
    font-size: .92rem;
    transition: transform .25s ease, box-shadow .25s ease;
}
.enala-contact-chip:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(54,81,64,.16);
}
.enala-contact-chip i {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: var(--enala-lime);
    color: var(--enala-green-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.enala-contact-chip.whatsapp i { background: #25D366; color: #fff; }

.enala-contact-main {
    padding: clamp(48px, 7vw, 72px) clamp(16px, 4vw, 40px);
    background: var(--enala-cream);
}
.enala-contact-grid {
    display: grid;
    grid-template-columns: minmax(280px, 360px) minmax(0, 1fr);
    gap: clamp(24px, 3.5vw, 36px);
    max-width: 1100px;
    margin: 0 auto;
    align-items: start;
}

.enala-contact-info {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.enala-contact-info-card {
    background: #fff;
    border-radius: 18px;
    padding: 22px 20px;
    box-shadow: 0 10px 28px rgba(22,22,22,.06);
    border: 1px solid rgba(54,81,64,.07);
}
.enala-contact-info-card h2 {
    font-size: 1.15rem;
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 16px;
}
.enala-contact-info-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    color: #444;
    font-size: .95rem;
    line-height: 1.6;
}
.enala-contact-info-item:last-child { border-bottom: none; padding-bottom: 0; }
.enala-contact-info-item i {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: rgba(217,239,130,.35);
    color: var(--enala-green);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.enala-contact-info-item a {
    color: var(--enala-green);
    font-weight: 600;
    text-decoration: none;
}
.enala-contact-info-item a:hover { text-decoration: underline; }

.enala-contact-hours {
    background: linear-gradient(135deg, var(--enala-green), var(--enala-green-dark));
    color: #fff;
    border-radius: 18px;
    padding: 22px 20px;
    box-shadow: 0 12px 32px rgba(54,81,64,.2);
}
.enala-contact-hours h3 {
    font-size: 1rem;
    font-weight: 800;
    margin: 0 0 10px;
    color: var(--enala-lime);
}
.enala-contact-hours p {
    margin: 0;
    font-size: .92rem;
    line-height: 1.7;
    opacity: .92;
}

.enala-contact-form-wrap {
    background: #fff;
    border-radius: 22px;
    padding: clamp(24px, 3.5vw, 32px);
    box-shadow: 0 16px 40px rgba(22,22,22,.08);
    border: 1px solid rgba(54,81,64,.08);
}
.enala-contact-form-wrap h2 {
    font-size: 1.25rem;
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 6px;
}
.enala-contact-form-wrap > p {
    color: #666;
    font-size: .92rem;
    margin: 0 0 22px;
    line-height: 1.6;
}
.enala-contact-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
.enala-contact-form input,
.enala-contact-form textarea {
    width: 100%;
    border: 1.5px solid #e8ece8;
    padding: 13px 16px;
    border-radius: 12px;
    font-size: .95rem;
    margin-bottom: 14px;
    background: #fafcfa;
    transition: border-color .25s ease, box-shadow .25s ease;
    font-family: inherit;
}
.enala-contact-form input:focus,
.enala-contact-form textarea:focus {
    outline: none;
    border-color: var(--enala-green);
    box-shadow: 0 0 0 3px rgba(54,81,64,.1);
    background: #fff;
}
.enala-contact-form textarea {
    min-height: 130px;
    resize: vertical;
}
.enala-contact-form button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 15px 24px;
    border: none;
    border-radius: 999px;
    background: var(--enala-green);
    color: #fff;
    font-weight: 800;
    font-size: 1rem;
    cursor: pointer;
    transition: background .25s ease, transform .25s ease;
    font-family: inherit;
}
.enala-contact-form button:hover {
    background: var(--enala-green-dark);
    transform: translateY(-2px);
}
.enala-contact-alert {
    padding: 12px 16px;
    border-radius: 12px;
    background: rgba(217,239,130,.35);
    color: var(--enala-green-dark);
    font-weight: 600;
    margin-bottom: 16px;
    font-size: .92rem;
}

.enala-contact-map {
    padding: 0 clamp(16px, 4vw, 40px) clamp(48px, 7vw, 72px);
    background: var(--enala-cream);
}
.enala-contact-map-inner {
    max-width: 1100px;
    margin: 0 auto;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 16px 40px rgba(54,81,64,.12);
    border: 4px solid #fff;
}
.enala-contact-map-inner iframe {
    width: 100%;
    height: clamp(280px, 40vw, 400px);
    border: 0;
    display: block;
}

.enala-contact-branches {
    padding: clamp(48px, 7vw, 72px) clamp(16px, 4vw, 40px);
    background: #fff;
}
.enala-contact-branches-head {
    text-align: center;
    max-width: 620px;
    margin: 0 auto clamp(32px, 4vw, 44px);
}
.enala-contact-branches-head h2 {
    font-size: clamp(1.4rem, 2.8vw, 1.9rem);
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 10px;
}
.enala-contact-branches-head p {
    color: #666;
    margin: 0;
    line-height: 1.7;
}
.enala-contact-branches-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: clamp(16px, 2.5vw, 24px);
    max-width: 1100px;
    margin: 0 auto;
}
.enala-contact-branch {
    background: var(--enala-cream);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(22,22,22,.06);
    border: 1px solid rgba(54,81,64,.07);
    transition: transform .3s ease;
}
.enala-contact-branch:hover { transform: translateY(-6px); }
.enala-contact-branch img {
    width: 100%;
    height: 170px;
    object-fit: cover;
    display: block;
}
.enala-contact-branch-body {
    padding: 18px 20px 22px;
}
.enala-contact-branch h3 {
    font-size: 1.05rem;
    color: var(--enala-green);
    font-weight: 800;
    margin: 0 0 8px;
}
.enala-contact-branch p {
    font-size: .88rem;
    color: #555;
    margin: 0 0 6px;
    line-height: 1.6;
}
.enala-contact-branch a.map-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 10px;
    padding: 8px 16px;
    border-radius: 999px;
    background: var(--enala-lime);
    color: var(--enala-green-dark) !important;
    font-weight: 700;
    font-size: .85rem;
    text-decoration: none !important;
    transition: background .25s ease;
}
.enala-contact-branch a.map-link:hover { background: #c5e06a; }

.enala-contact-wa-bar {
    padding: clamp(40px, 6vw, 56px) 20px;
    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
    text-align: center;
    color: #fff;
}
.enala-contact-wa-bar h2 {
    font-size: clamp(1.3rem, 2.5vw, 1.75rem);
    font-weight: 800;
    margin: 0 0 10px;
}
.enala-contact-wa-bar p {
    margin: 0 auto 20px;
    max-width: 480px;
    opacity: .95;
    line-height: 1.7;
}
.enala-contact-wa-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 28px;
    border-radius: 999px;
    background: #fff;
    color: #128C7E !important;
    font-weight: 800;
    text-decoration: none !important;
    transition: transform .25s ease, box-shadow .25s ease;
}
.enala-contact-wa-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(0,0,0,.2);
}

@media (max-width: 992px) {
    .enala-contact-grid { grid-template-columns: 1fr; }
    .enala-contact-branches-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .enala-contact-form .form-row { grid-template-columns: 1fr; }
    .enala-contact-branches-grid { grid-template-columns: 1fr; }
    .enala-contact-chip { flex: 1 1 100%; justify-content: center; }
}
</style>
@endpush

@section('content')
<script>document.body.classList.add('enala-contact-page');</script>

@php
    $isEn = app()->getLocale() == 'en';
    $companyName = $isEn ? ($setting->name_en ?? $setting->name) : $setting->name;
    $phone = $settings->phone ?? $setting->phone ?? '';
    $email = $settings->email ?? $setting->email ?? '';
    $whatsapp = $settings->whatsapp ?? $phone;
    $address = $isEn ? ($setting->address_en ?? $setting->address ?? '') : ($setting->address ?? '');
    $waDigits = preg_replace('/\D/', '', $whatsapp);
    $branchImages = [
        'dashboard_files/img/saudi/17-project-riyadh.jpg',
        'dashboard_files/img/saudi/08-gallery-neom.jpg',
        'dashboard_files/img/saudi/19-project-khobar.jpg',
    ];
@endphp

<section class="enala-contact">
    <header class="enala-contact-hero">
        <div class="enala-contact-hero-inner">
            <span class="enala-contact-hero-badge">📍 {{ $isEn ? 'We are here for you' : 'نحن هنا من أجلك' }}</span>
            <h1>{{ __('messages.contact') }}</h1>
            <p>{{ $companyName }}. {{ __('messages.always_service') }} 🌿</p>
        </div>
    </header>

    <div class="enala-contact-quick">
        @if($phone)
            <a href="tel:{{ $phone }}" class="enala-contact-chip">
                <i class="fa-solid fa-phone"></i>
                <span>{{ $phone }}</span>
            </a>
        @endif
        @if($waDigits)
            <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="enala-contact-chip whatsapp">
                <i class="fa-brands fa-whatsapp"></i>
                <span>{{ __('messages.Contact_via_WhatsApp') }}</span>
            </a>
        @endif
        @if($email)
            <a href="mailto:{{ $email }}" class="enala-contact-chip">
                <i class="fa-solid fa-envelope"></i>
                <span>{{ $email }}</span>
            </a>
        @endif
    </div>

    <section class="enala-contact-main">
        <div class="enala-contact-grid">
            <div class="enala-contact-info">
                <div class="enala-contact-info-card">
                    <h2>{{ __('messages.Official_contact_information') }}</h2>
                    @if($phone)
                        <div class="enala-contact-info-item">
                            <i class="fa-solid fa-phone"></i>
                            <div><a href="tel:{{ $phone }}">{{ $phone }}</a></div>
                        </div>
                    @endif
                    @if($email)
                        <div class="enala-contact-info-item">
                            <i class="fa-solid fa-envelope"></i>
                            <div><a href="mailto:{{ $email }}">{{ $email }}</a></div>
                        </div>
                    @endif
                    @if($address)
                        <div class="enala-contact-info-item">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>{!! $address !!}</div>
                        </div>
                    @endif
                    @if($whatsapp)
                        <div class="enala-contact-info-item">
                            <i class="fa-brands fa-whatsapp"></i>
                            <div><a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer">{{ $whatsapp }}</a></div>
                        </div>
                    @endif
                </div>
                <div class="enala-contact-hours">
                    <h3>{{ $isEn ? 'Working hours' : 'ساعات العمل' }}</h3>
                    <p>{{ $isEn ? 'Saturday – Thursday: 8 AM – 6 PM' : 'السبت – الخميس: 8 صباحاً – 6 مساءً' }}<br>{{ $isEn ? 'Friday: Closed' : 'الجمعة: مغلق' }}</p>
                </div>
            </div>

            <div class="enala-contact-form-wrap">
                <h2>{{ __('messages.Send_us_a_message_now') }}</h2>
                <p>{!! __('messages.intro_text', ['name' => $companyName]) !!}</p>

                @if(session('success'))
                    <div class="enala-contact-alert">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="enala-contact-form">
                    @csrf
                    <div class="form-row">
                        <input type="text" name="name" placeholder="{{ __('messages.full_name') }}" required>
                        <input type="email" name="email" placeholder="{{ __('messages.email') }}" required>
                    </div>
                    <div class="form-row">
                        <input type="text" name="phone" placeholder="{{ __('messages.phone') }}">
                        <input type="text" name="subject" placeholder="{{ __('messages.subject') }}">
                    </div>
                    <textarea name="message" rows="5" placeholder="{{ __('messages.message') }}..." required></textarea>
                    <button type="submit">
                        <i class="fa-solid fa-paper-plane"></i>
                        {{ __('messages.Send_message') }}
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="enala-contact-map">
        <div class="enala-contact-map-inner">
            <iframe
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3625.7637538917015!2d46.83074057519352!3d24.666258878056574!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f077e998b8b79%3A0x8a56f072e1ab801a!2sIbn%20Majah%2C%20Riyadh!5e0!3m2!1sen!2ssa!4v1763969285802!5m2!1sen!2ssa">
            </iframe>
        </div>
    </section>

    @if($branches->count())
    <section class="enala-contact-branches">
        <div class="enala-contact-branches-head">
            <h2>📍 {!! __('messages.Hospitality_Company_branches', ['name' => $companyName]) !!}</h2>
            <p>{{ $isEn ? 'Visit us at any of our branches across the Kingdom.' : 'زُرنا في أي من فروعنا في أنحاء المملكة.' }}</p>
        </div>
        <div class="enala-contact-branches-grid">
            @foreach($branches as $index => $branch)
                @php
                    $branchName = $isEn ? ($branch->name_en ?: $branch->name) : $branch->name;
                    $branchAddress = $isEn ? ($branch->address_en ?: $branch->address) : $branch->address;
                    $branchImg = $branch->image
                        ? asset('storage/' . $branch->image)
                        : asset($branchImages[$index % count($branchImages)]);
                @endphp
                <article class="enala-contact-branch">
                    <img src="{{ $branchImg }}" alt="{{ strip_tags($branchName) }}" loading="lazy">
                    <div class="enala-contact-branch-body">
                        <h3>{!! $branchName !!}</h3>
                        <p>{!! $branchAddress !!}</p>
                        @if($branch->phone)
                            <p><i class="fa-solid fa-phone"></i> {{ $branch->phone }}</p>
                        @endif
                        @if($branch->map_link)
                            <a href="{{ $branch->map_link }}" target="_blank" rel="noopener noreferrer" class="map-link">
                                <i class="fa-solid fa-map-location-dot"></i>
                                {{ __('messages.View_Site') }}
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    @if($waDigits)
    <section class="enala-contact-wa-bar">
        <h2>{{ __('messages.Start_your_project_with_us_today') }}</h2>
        <p>{{ __('messages.Contact_our_team_to_design_and_implement_your_project_to_the_highest_quality_standards') }}</p>
        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="enala-contact-wa-btn">
            <i class="fa-brands fa-whatsapp"></i>
            {{ __('messages.Contact_via_WhatsApp') }}
        </a>
    </section>
    @endif
</section>
@endsection
