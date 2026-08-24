<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\Section;
use App\Models\SectionMedia;
use App\Support\MediaUpload;
use Illuminate\Database\Seeder;

class SectionMediaSeeder extends Seeder
{
    public function run(): void
    {
        if (SectionMedia::count() > 0) {
            return;
        }

        $section = Section::first();
        if (! $section) {
            return;
        }

        $sort = 0;
        $files = [];

        if ($section->image) {
            $files[] = [
                'file' => $section->image,
                'title' => $section->title,
                'title_en' => $section->title_en,
            ];
        }

        foreach (GalleryItem::orderBy('id')->take(3)->get() as $item) {
            if ($item->image && ! in_array($item->image, array_column($files, 'file'), true)) {
                $files[] = [
                    'file' => $item->image,
                    'title' => $item->caption,
                    'title_en' => $item->caption_en,
                ];
            }
        }

        if (empty($files)) {
            $files[] = [
                'file' => 'dashboard_files/img/saudi/01-hero-riyadh-palms.jpg',
                'title' => $section->title ?: 'TreeLine',
                'title_en' => $section->title_en ?: 'TreeLine',
            ];
        }

        foreach ($files as $data) {
            $sort++;
            SectionMedia::create([
                'section_id' => $section->id,
                'file' => $data['file'],
                'type' => MediaUpload::isVideo($data['file']) ? 'video' : 'image',
                'title' => $data['title'],
                'title_en' => $data['title_en'],
                'sort_order' => $sort,
            ]);
        }
    }
}
