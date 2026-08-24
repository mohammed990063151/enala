<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class FormGuard
{
    public static function challenge(): array
    {
        $a = random_int(2, 12);
        $b = random_int(1, 9);
        $answer = $a + $b;
        $token = bin2hex(random_bytes(16));

        session([
            'form_captcha' => [
                'token' => $token,
                'answer' => $answer,
                'created_at' => time(),
            ],
        ]);

        return [
            'a' => $a,
            'b' => $b,
            'token' => $token,
            'question_ar' => "كم يساوي {$a} + {$b} ؟",
            'question_en' => "What is {$a} + {$b}?",
        ];
    }

    public static function assert(Request $request): void
    {
        $isEn = app()->getLocale() === 'en';

        // Rate limit: 5 submissions / hour per IP
        $key = 'contact-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'captcha' => $isEn
                    ? "Too many attempts. Try again in {$seconds} seconds."
                    : "محاولات كثيرة جداً. حاول مرة أخرى بعد {$seconds} ثانية.",
            ]);
        }

        // Honeypot — bots fill hidden fields
        if (filled($request->input('website_url')) || filled($request->input('company_fax'))) {
            RateLimiter::hit($key, 3600);
            throw ValidationException::withMessages([
                'captcha' => $isEn ? 'Submission rejected.' : 'تم رفض الإرسال.',
            ]);
        }

        // Minimum time on page (3 seconds) — bots submit instantly
        $loadedAt = (int) $request->input('form_loaded_at', 0);
        if ($loadedAt > 0 && (time() - $loadedAt) < 3) {
            RateLimiter::hit($key, 3600);
            throw ValidationException::withMessages([
                'captcha' => $isEn
                    ? 'Please wait a moment before submitting.'
                    : 'يرجى الانتظار قليلاً قبل الإرسال.',
            ]);
        }

        $stored = session('form_captcha');
        $token = (string) $request->input('captcha_token', '');
        $answer = (string) $request->input('captcha_answer', '');

        if (
            ! is_array($stored)
            || empty($stored['token'])
            || ! hash_equals((string) $stored['token'], $token)
            || ! is_numeric($answer)
            || (int) $answer !== (int) $stored['answer']
        ) {
            RateLimiter::hit($key, 3600);
            throw ValidationException::withMessages([
                'captcha' => $isEn
                    ? 'Incorrect security answer. Please try again.'
                    : 'إجابة التحقق غير صحيحة. حاول مرة أخرى.',
            ]);
        }

        // Captcha expires after 30 minutes
        if ((time() - (int) ($stored['created_at'] ?? 0)) > 1800) {
            throw ValidationException::withMessages([
                'captcha' => $isEn
                    ? 'Security question expired. Refresh the page.'
                    : 'انتهت صلاحية سؤال التحقق. حدّث الصفحة.',
            ]);
        }

        // Basic spam heuristics: random gibberish names / known spam domains
        $name = (string) $request->input('name', '');
        $email = strtolower((string) $request->input('email', ''));

        if (preg_match('/^[a-z]{8,}$/i', $name) && ! preg_match('/[\s\x{0600}-\x{06FF}]/u', $name)) {
            RateLimiter::hit($key, 3600);
            throw ValidationException::withMessages([
                'name' => $isEn ? 'Please enter a valid name.' : 'يرجى إدخال اسم صحيح.',
            ]);
        }

        $spamDomains = [
            'immenseignite.info',
            'mailinator.com',
            'tempmail.com',
            'guerrillamail.com',
            '10minutemail.com',
            'trashmail.com',
        ];
        $domain = substr(strrchr($email, '@') ?: '', 1);
        if ($domain && in_array($domain, $spamDomains, true)) {
            RateLimiter::hit($key, 3600);
            throw ValidationException::withMessages([
                'email' => $isEn ? 'This email domain is not allowed.' : 'نطاق البريد هذا غير مسموح.',
            ]);
        }

        RateLimiter::hit($key, 3600);
        // Keep captcha until message is saved; controller clears it after success
    }
}
