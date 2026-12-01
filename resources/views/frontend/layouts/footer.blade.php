@php
    $isEn = app()->getLocale() == 'en';
    $siteName = $isEn ? ($setting->name_en ?? 'TreeLine') : ($setting->name ?? 'TreeLine');
    $contactSettings = \App\Models\ContactSetting::first();
    $whatsapp = $contactSettings->whatsapp ?? ($setting->phone ?? '');
    $waDigits = preg_replace('/\D/', '', $whatsapp);
@endphp

<footer class="tl-footer">
    <div class="container">
        <div class="tl-footer-grid">
            <div class="tl-footer-brand">
                @php $logoSrc = file_exists(public_path('images/treeline-logo.png')) ? 'images/treeline-logo.png' : ($setting->logo ?? null); @endphp
                @if($logoSrc)
                    <img src="{{ asset($logoSrc) }}" alt="{{ $siteName }}" class="tl-footer-logo" data-fallback="{{ media_fallback('hero') }}">
                @else
                    <span class="tl-logo-text" style="color:var(--tl-lime);font-size:1.5rem;font-weight:800;">TreeLine</span>
                @endif
                <p>{{ __('messages.footer_desc') }}</p>
                <div class="tl-social">
                    @if($setting->instagram ?? false)
                        <a href="{{ $setting->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if($setting->twitter ?? false)
                        <a href="{{ $setting->twitter }}" target="_blank" rel="noopener" aria-label="X"><i class="fab fa-x-twitter"></i></a>
                    @endif
                    @if($setting->facebook ?? false)
                        <a href="{{ $setting->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if($setting->linkedin ?? false)
                        <a href="{{ $setting->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    @endif
                    @if($waDigits)
                        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    @endif
                </div>
            </div>

            <div>
                <h4>{{ __('messages.Quick_links') }}</h4>
                <div class="tl-footer-links">
                    <a href="{{ route('frontend.home') }}">{{ __('messages.home') }}</a>
                    <a href="{{ route('frontend.about-us') }}">{{ __('messages.about') }}</a>
                    <a href="{{ route('frontend.services') }}">{{ __('messages.services') }}</a>
                    <a href="{{ route('projects.items') }}">{{ __('messages.projects') }}</a>
                    <a href="{{ route('pag.contact') }}">{{ __('messages.contact') }}</a>
                </div>
            </div>

            <div>
                <h4>{{ __('messages.services') }}</h4>
                <div class="tl-footer-links">
                    @foreach(\App\Models\Pagservice::orderBy('sort_order')->take(5)->get() as $svc)
                        <a href="{{ route('services.show', $svc->slug) }}">
                            {{ $isEn ? ($svc->title_en ?: $svc->title) : $svc->title }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h4>{{ __('messages.Official_contact_information') }}</h4>
                <div class="tl-footer-links">
                    @if($setting->phone ?? false)
                        <a href="tel:{{ $setting->phone }}"><i class="fas fa-phone"></i> {{ $setting->phone }}</a>
                    @endif
                    @if($setting->email ?? false)
                        <a href="mailto:{{ $setting->email }}"><i class="fas fa-envelope"></i> {{ $setting->email }}</a>
                    @endif
                    @if($isEn ? ($setting->address_en ?? $setting->address) : $setting->address)
                        <span style="opacity:0.8;font-size:0.9rem;display:block;padding:6px 0;">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $isEn ? ($setting->address_en ?? $setting->address) : $setting->address }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="tl-footer-bottom">
            &copy; {{ date('Y') }} {{ $siteName }} — {{ __('messages.all_rights') }}
        </div>
    </div>
</footer>
