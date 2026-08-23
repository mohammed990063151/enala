@php
    $isEn = app()->getLocale() == 'en';
@endphp
<div class="rb-topbar">
    <div class="container rb-topbar-inner">
        <div class="rb-topbar-contact">
            @if($setting->email ?? false)
                <a href="mailto:{{ $setting->email }}"><i class="fas fa-envelope"></i> {{ $setting->email }}</a>
            @endif
            @if($setting->phone ?? false)
                <a href="tel:{{ $setting->phone }}"><i class="fas fa-phone"></i> {{ $setting->phone }}</a>
            @endif
        </div>
        <div class="rb-topbar-social">
            @if($setting->facebook ?? false)<a href="{{ $setting->facebook }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>@endif
            @if($setting->linkedin ?? false)<a href="{{ $setting->linkedin }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>@endif
            @if($setting->instagram ?? false)<a href="{{ $setting->instagram }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>@endif
            @if($setting->twitter ?? false)<a href="{{ $setting->twitter }}" target="_blank" rel="noopener"><i class="fab fa-x-twitter"></i></a>@endif
        </div>
    </div>
</div>
