<?php
// database/seeders/CompanyAboutSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanyAbout;

class CompanyAboutSeeder extends Seeder
{
    public function run(): void
    {
        CompanyAbout::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'TreeLine',
                'title_en' => 'TreeLine',
                'subtitle' => 'نحتضن الطبيعة',
                'subtitle_en' => 'Nurturing The Nature',
                'intro' => 'TreeLine شركة سعودية متخصصة في تصميم وتنفيذ وصيانة المناظر الطبيعية — نعيد الطابع الطبيعي والجمال إلى بيئات عملائنا.',
                'intro_en' => 'TreeLine is a Saudi company specializing in landscape design, implementation and maintenance — restoring nature and beauty to our clients\' environments.',
                'point1' => 'رؤية واضحة',
                'point1_en' => 'Clear Vision',
                'point2' => 'رسالة مستدامة',
                'point2_en' => 'Sustainable Mission',
                'point3' => 'قيم أصيلة',
                'point3_en' => 'Authentic Values',
                'point4' => 'نهج متكامل',
                'point4_en' => 'Integrated Approach',
                'header_image' => 'dashboard_files/img/saudi/02-about-neom-palms.jpg',
            ]
        );
    }
}

