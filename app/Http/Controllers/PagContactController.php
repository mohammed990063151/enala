<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactSetting;
use App\Models\ContactMessage;
use App\Support\FormGuard;

class PagContactController extends Controller
{
    public function index()
    {
        $settings = ContactSetting::first();
        $branches = \App\Models\CompanyBranch::all();
        $captcha = FormGuard::challenge();

        return view('frontend.Contact', compact('settings', 'branches', 'captcha'));
    }

    public function send(Request $request)
    {
        FormGuard::assert($request);

        $type = $request->input('type', 'individual');

        if ($type === 'quote') {
            $validated = $request->validate([
                'company_name' => 'required|string|max:255',
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'required|string|max:5000',
                'project_size' => 'nullable|in:small,medium,large',
                'captcha_answer' => 'required|numeric',
            ]);

            ContactMessage::create([
                'type' => 'quote',
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'company_name' => $validated['company_name'],
                'project_size' => $validated['project_size'] ?? 'medium',
                'budget' => $request->budget,
                'deadline' => $request->deadline,
                'subject' => 'طلب عرض سعر — ' . $validated['company_name'],
                'message' => strip_tags($validated['message']),
            ]);

            session()->forget('form_captcha');

            return redirect()->route('pag.contact')->with('success', app()->getLocale() == 'en'
                ? 'Your quote request has been received. We will contact you soon.'
                : '✅ تم استلام طلب عرض السعر بنجاح. سنتواصل معك قريباً.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
            'phone' => 'nullable|string|max:20',
            'captcha_answer' => 'required|numeric',
        ]);

        ContactMessage::create([
            'type' => 'individual',
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => 'تواصل فردي',
            'message' => strip_tags($validated['message']),
        ]);

        session()->forget('form_captcha');

        return redirect()->route('pag.contact')->with('success', app()->getLocale() == 'en'
            ? 'Your message has been received successfully.'
            : '✅ تم استلام رسالتك بنجاح');
    }
}
