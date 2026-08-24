<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.faqs.index', compact('faqs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'question_en' => 'nullable|string|max:500',
            'answer' => 'required|string',
            'answer_en' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? ((int) Faq::max('sort_order') + 1);
        Faq::create($data);

        return back()->with('success', 'تمت إضافة السؤال');
    }

    public function update(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'question_en' => 'nullable|string|max:500',
            'answer' => 'required|string',
            'answer_en' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $faq->update($data);

        return back()->with('success', 'تم تحديث السؤال');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'تم حذف السؤال');
    }
}
