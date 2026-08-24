@extends('frontend.layouts.master')

@section('seo')
@php $seo = \App\Models\SeoSetting::where('page', 'Contact')->first(); @endphp
@if($seo)<title>{{ $seo->title }}</title>@else<title>{{ __('messages.contact') }} | TreeLine</title>@endif
@endsection

@section('content')
@php
    $isEn = app()->getLocale() == 'en';
    $whatsapp = $settings->whatsapp ?? ($setting->phone ?? '');
    $waDigits = preg_replace('/\D/', '', $whatsapp);
    $activeTab = old('type', 'individual');
    $mapHtml = \App\Support\MapEmbed::resolve($settings->map_embed ?? null);
@endphp

<section class="rb-page-hero" style="background-image:url('{{ asset('dashboard_files/img/saudi/07-gallery-riyadh-palms.jpg') }}')">
    <div class="container">
        <nav class="rb-breadcrumb"><a href="{{ route('frontend.home') }}">{{ __('messages.home') }}</a> / <span>{{ __('messages.contact') }}</span></nav>
        <h1>{{ $isEn ? ($settings->title_en ?? __('messages.contact')) : ($settings->title ?? __('messages.contact')) }}</h1>
        <p>{{ $isEn ? ($settings->subtitle_en ?? '') : ($settings->subtitle ?? '') }}</p>
    </div>
</section>

<section class="rb-content-block" id="quote-form">
    <div class="container">
        @if(session('success'))
            <div class="tl-alert tl-alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="tl-alert tl-alert-error" role="alert">
                <strong>{{ $isEn ? 'Please fix the following:' : 'يرجى تصحيح الأخطاء التالية:' }}</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tl-contact-grid">
            <div class="tl-contact-form-wrap anim anim-left">
                <div class="tl-form-tabs">
                    <button type="button" class="tl-form-tab {{ $activeTab === 'individual' ? 'active' : '' }}" data-tab="individual">{{ $isEn ? 'Individual' : 'تواصل فردي' }}</button>
                    <button type="button" class="tl-form-tab {{ $activeTab === 'quote' ? 'active' : '' }}" data-tab="quote">{{ $isEn ? 'Project Quote' : 'طلب عرض سعر' }}</button>
                </div>
                <div class="tl-form-panels">
                    <div class="tl-form-panel {{ $activeTab === 'individual' ? 'active' : '' }}" data-panel="individual">
                        <form action="{{ route('contact.send') }}" method="POST" novalidate>
                            @csrf
                            <input type="hidden" name="type" value="individual">
                            <div class="tl-form-group">
                                <label for="ind-name">{{ __('messages.full_name') }}</label>
                                <input type="text" id="ind-name" name="name" value="{{ old('type', 'individual') === 'individual' ? old('name') : '' }}" required autocomplete="name">
                                @if($activeTab === 'individual')
                                    @error('name')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            <div class="tl-form-group">
                                <label for="ind-email">{{ __('messages.email') }}</label>
                                <input type="email" id="ind-email" name="email" value="{{ old('type', 'individual') === 'individual' ? old('email') : '' }}" required autocomplete="email">
                                @if($activeTab === 'individual')
                                    @error('email')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            <div class="tl-form-group">
                                <label for="ind-phone">{{ __('messages.phone') }}</label>
                                <input type="tel" id="ind-phone" name="phone" value="{{ old('type', 'individual') === 'individual' ? old('phone') : '' }}" autocomplete="tel">
                            </div>
                            <div class="tl-form-group">
                                <label for="ind-message">{{ __('messages.message') }}</label>
                                <textarea id="ind-message" name="message" required>{{ old('type', 'individual') === 'individual' ? old('message') : '' }}</textarea>
                                @if($activeTab === 'individual')
                                    @error('message')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            @include('frontend.partials.form-guard', ['captcha' => $captcha, 'prefix' => 'ind'])
                            <button type="submit" class="rb-btn rb-btn-dark">{{ __('messages.Send_message') }}</button>
                        </form>
                    </div>
                    <div class="tl-form-panel {{ $activeTab === 'quote' ? 'active' : '' }}" data-panel="quote">
                        <form action="{{ route('contact.send') }}" method="POST" novalidate>
                            @csrf
                            <input type="hidden" name="type" value="quote">
                            <div class="tl-form-group">
                                <label for="quote-company">{{ $isEn ? 'Company Name' : 'اسم الجهة' }}</label>
                                <input type="text" id="quote-company" name="company_name" value="{{ old('type') === 'quote' ? old('company_name') : '' }}" required>
                                @if($activeTab === 'quote')
                                    @error('company_name')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            <div class="tl-form-group">
                                <label for="quote-name">{{ __('messages.full_name') }}</label>
                                <input type="text" id="quote-name" name="name" value="{{ old('type') === 'quote' ? old('name') : '' }}" required autocomplete="name">
                                @if($activeTab === 'quote')
                                    @error('name')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            <div class="tl-form-group">
                                <label for="quote-email">{{ __('messages.email') }}</label>
                                <input type="email" id="quote-email" name="email" value="{{ old('type') === 'quote' ? old('email') : '' }}" required autocomplete="email">
                                @if($activeTab === 'quote')
                                    @error('email')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            <div class="tl-form-group">
                                <label for="quote-phone">{{ __('messages.phone') }}</label>
                                <input type="tel" id="quote-phone" name="phone" value="{{ old('type') === 'quote' ? old('phone') : '' }}" required autocomplete="tel">
                                @if($activeTab === 'quote')
                                    @error('phone')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            <div class="tl-form-group">
                                <label for="quote-size">{{ $isEn ? 'Project Size' : 'حجم المشروع' }}</label>
                                <select id="quote-size" name="project_size">
                                    <option value="small" @selected(old('type') === 'quote' && old('project_size') === 'small')>{{ $isEn ? 'Small' : 'صغير' }}</option>
                                    <option value="medium" @selected(old('type') !== 'quote' || old('project_size', 'medium') === 'medium')>{{ $isEn ? 'Medium' : 'متوسط' }}</option>
                                    <option value="large" @selected(old('type') === 'quote' && old('project_size') === 'large')>{{ $isEn ? 'Large' : 'كبير' }}</option>
                                </select>
                            </div>
                            <div class="tl-form-group">
                                <label for="quote-message">{{ __('messages.message') }}</label>
                                <textarea id="quote-message" name="message" required>{{ old('type') === 'quote' ? old('message') : '' }}</textarea>
                                @if($activeTab === 'quote')
                                    @error('message')<span class="tl-field-error">{{ $message }}</span>@enderror
                                @endif
                            </div>
                            @include('frontend.partials.form-guard', ['captcha' => $captcha, 'prefix' => 'quote'])
                            <button type="submit" class="rb-btn rb-btn-gold">{{ __('messages.request_quote') }}</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="tl-contact-info anim anim-right">
                <h3>{{ __('messages.Official_contact_information') }}</h3>
                @if($setting->phone ?? false)
                    <div class="tl-contact-item"><i class="fas fa-phone"></i><div><a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></div></div>
                @endif
                @if($setting->email ?? false)
                    <div class="tl-contact-item"><i class="fas fa-envelope"></i><div><a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></div></div>
                @endif
                @if($waDigits)
                    <div class="tl-contact-item"><i class="fab fa-whatsapp"></i><div><a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener">WhatsApp</a></div></div>
                @endif
                @if($settings->address ?? false)
                    <div class="tl-contact-item"><i class="fas fa-map-marker-alt"></i><div>{{ $isEn ? ($settings->address_en ?? $settings->address) : $settings->address }}</div></div>
                @endif
                <div class="tl-map">{!! $mapHtml !!}</div>
            </div>
        </div>
    </div>
</section>

@if($setting->phone ?? false)
<section class="rb-call-banner"><h3>{{ $isEn ? 'Call Us Today' : 'اتصل بنا' }}</h3><a href="tel:{{ $setting->phone }}" class="phone">{{ $setting->phone }}</a></section>
@endif
@endsection
