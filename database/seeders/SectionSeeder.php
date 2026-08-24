<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    public function run()
    {
        Section::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'نحتضن الطبيعة',
                'title_en' => 'Nurturing The Nature',
                'description' => 'TreeLine شركة سعودية متخصصة في تصميم وتنفيذ وصيانة المناظر الطبيعية — نعيد الطابع الطبيعي والجمال إلى بيئات عملائنا.',
                'description_en' => 'TreeLine is a Saudi company specializing in landscape design, implementation and maintenance — restoring nature and beauty to our clients\' environments.',
                'button_text' => 'تواصل معنا الآن',
                'button_text_en' => 'Contact Us Now',
                'clients_count' => 10000,
                'image' => 'dashboard_files/img/saudi/01-hero-riyadh-palms.jpg',
            ]
        );
    }
}
