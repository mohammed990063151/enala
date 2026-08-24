<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\About;

class AboutSeeder extends Seeder
{
    public function run()
    {
        About::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'TreeLine للتجارة والمقاولات',
                'title_en' => 'TreeLine For Trading & Contracting',
                'description' => 'TreeLine شركة سعودية متخصصة في تصميم وتنفيذ وصيانة المناظر الطبيعية — نعيد الطابع الطبيعي والجمال إلى بيئات عملائنا في القطاعات السكنية والتجارية والفندقية والحكومية.',
                'description_en' => 'TreeLine is a Saudi company specializing in landscape design, implementation and maintenance — restoring nature and beauty across residential, commercial, hospitality and government sectors.',
                'image1' => 'dashboard_files/img/saudi/02-about-neom-palms.jpg',
                'image2' => 'dashboard_files/img/saudi/03-about-jeddah-palms.jpg',
                'point1' => 'ممارسات مستدامة',
                'point1_en' => 'Sustainable Practices',
                'point2' => 'حلول تركز على العميل',
                'point2_en' => 'Client-Centered Solutions',
                'point3' => 'فريق ذو خبرة ومؤهل',
                'point3_en' => 'Experienced & Qualified Team',
                'point4' => 'إدارة مشاريع شاملة',
                'point4_en' => 'Comprehensive Project Management',
            ]
        );
    }
}
