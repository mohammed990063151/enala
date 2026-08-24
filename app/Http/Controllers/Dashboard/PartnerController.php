<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Support\MediaUpload;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.partners.index', compact('partners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'url' => 'nullable|url|max:500',
            'logo' => 'nullable|image|max:4096',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? ((int) Partner::max('sort_order') + 1);
        if ($request->hasFile('logo')) {
            $data['logo'] = MediaUpload::store($request->file('logo'), 'dashboard_files/img/partners');
        }
        Partner::create($data);

        return back()->with('success', 'تمت إضافة الشريك');
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'url' => 'nullable|url|max:500',
            'logo' => 'nullable|image|max:4096',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('logo')) {
            MediaUpload::delete($partner->logo);
            $data['logo'] = MediaUpload::store($request->file('logo'), 'dashboard_files/img/partners');
        }
        $partner->update($data);

        return back()->with('success', 'تم تحديث الشريك');
    }

    public function destroy(Partner $partner)
    {
        MediaUpload::delete($partner->logo);
        $partner->delete();

        return back()->with('success', 'تم حذف الشريك');
    }
}
