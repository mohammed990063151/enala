<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Section;
use App\Models\SectionMedia;
use App\Models\SeoSetting;
use App\Support\MediaUpload;

class SectionController extends Controller
{
    public function edit()
    {
        $pageKey = 'Home';
        $seo = SeoSetting::firstOrCreate(['page' => $pageKey]);
        $section = Section::first();
        if (! $section) {
            $section = Section::create([
                'title' => 'TreeLine',
                'title_en' => 'TreeLine',
            ]);
        }
        $section->load('media');

        return view('admin.sections.edit', compact('section', 'seo'));
    }

    public function update(Request $request)
    {
        $section = Section::first() ?? Section::create(['title' => 'TreeLine', 'title_en' => 'TreeLine']);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'title_en' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'button_text_en' => 'nullable|string|max:100',
            'clients_count' => 'nullable|integer',
            'media_files' => 'nullable|array',
            'media_files.*' => 'file|mimes:jpg,jpeg,png,webp,gif,mp4,webm,ogg,mov|max:51200',
            'media_titles' => 'nullable|array',
            'media_titles.*' => 'nullable|string|max:255',
            'media_titles_en' => 'nullable|array',
            'media_titles_en.*' => 'nullable|string|max:255',
        ]);

        $section->fill([
            'title' => $data['title'],
            'title_en' => $data['title_en'],
            'description' => $data['description'] ?? null,
            'description_en' => $data['description_en'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_text_en' => $data['button_text_en'] ?? null,
            'clients_count' => $data['clients_count'] ?? null,
        ]);
        $section->save();

        // Update existing media titles / order
        foreach ($request->input('existing_titles', []) as $id => $title) {
            $item = SectionMedia::where('section_id', $section->id)->where('id', $id)->first();
            if ($item) {
                $item->update([
                    'title' => $title,
                    'title_en' => $request->input("existing_titles_en.$id"),
                    'sort_order' => (int) $request->input("existing_sort.$id", $item->sort_order),
                ]);
            }
        }

        // Upload new files
        if ($request->hasFile('media_files')) {
            $maxSort = (int) $section->media()->max('sort_order');
            foreach ($request->file('media_files') as $i => $file) {
                if (! $file) {
                    continue;
                }
                $path = MediaUpload::store($file, 'dashboard_files/media/sections');
                $type = MediaUpload::isVideo($path) ? 'video' : 'image';
                $maxSort++;
                SectionMedia::create([
                    'section_id' => $section->id,
                    'file' => $path,
                    'type' => $type,
                    'title' => $request->input("media_titles.$i"),
                    'title_en' => $request->input("media_titles_en.$i"),
                    'sort_order' => $maxSort,
                ]);

                // Keep legacy cover image as first image for compatibility
                if (! $section->image && $type === 'image') {
                    $section->update(['image' => $path]);
                }
            }
        }

        // Sync cover from first media if empty
        if (! $section->image) {
            $first = $section->media()->where('type', 'image')->first() ?? $section->media()->first();
            if ($first) {
                $section->update(['image' => $first->file]);
            }
        }

        return redirect()->back()->with('success', 'تم تحديث بانر الصفحة الرئيسية بنجاح');
    }

    public function deleteMedia($id)
    {
        $item = SectionMedia::findOrFail($id);
        $sectionId = $item->section_id;
        MediaUpload::delete($item->file);
        $item->delete();

        $section = Section::find($sectionId);
        if ($section && $section->image && ! $section->media()->where('file', $section->image)->exists()) {
            $next = $section->media()->first();
            $section->update(['image' => $next?->file]);
        }

        return redirect()->back()->with('success', 'تم حذف الملف من البانر');
    }
}
