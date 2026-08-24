{{-- Anti-bot: honeypot + math captcha + timing --}}
@php
    $isEn = app()->getLocale() == 'en';
    $prefix = $prefix ?? 'form';
@endphp

{{-- Honeypot fields (hidden from humans) --}}
<div class="tl-hp" aria-hidden="true">
    <label for="{{ $prefix }}_website_url">Website</label>
    <input type="text" name="website_url" id="{{ $prefix }}_website_url" value="" tabindex="-1" autocomplete="off">
    <label for="{{ $prefix }}_company_fax">Fax</label>
    <input type="text" name="company_fax" id="{{ $prefix }}_company_fax" value="" tabindex="-1" autocomplete="off">
</div>

<input type="hidden" name="form_loaded_at" value="{{ time() }}">
<input type="hidden" name="captcha_token" value="{{ $captcha['token'] }}">

<div class="tl-form-group tl-captcha-group">
    <label for="{{ $prefix }}_captcha">
        <i class="fas fa-shield-alt"></i>
        {{ $isEn ? 'Security check' : 'تحقق أمني' }}:
        <strong class="tl-captcha-q">{{ $isEn ? $captcha['question_en'] : $captcha['question_ar'] }}</strong>
    </label>
    <input
        type="number"
        inputmode="numeric"
        id="{{ $prefix }}_captcha"
        name="captcha_answer"
        required
        autocomplete="off"
        placeholder="{{ $isEn ? 'Enter the result' : 'أدخل الناتج' }}"
        class="tl-captcha-input"
        value="{{ old('captcha_answer') }}"
    >
    @error('captcha')
        <span class="tl-field-error">{{ $message }}</span>
    @enderror
</div>
