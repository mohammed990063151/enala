<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WhyUs;

class WhyUsSeeder extends Seeder
{
    public function run()
    {
        WhyUs::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'TreeLine للتجارة والمقاولات',
                'title_en' => 'TreeLine For Trading & Contracting',
                'description' => 'نقدم حلول تصميم وتنفيذ وصيانة المناظر الطبيعية بمعايير عالمية.',
                'description_en' => 'We deliver landscape design, execution and maintenance to world-class standards.',
                'image1' => 'dashboard_files/img/saudi/04-whyus-jeddah-skyline.jpg',
                'image2' => 'dashboard_files/img/saudi/05-whyus-riyadh-tower.jpg',
                'image3' => 'dashboard_files/img/saudi/06-whyus-riyadh-city.jpg',
                'image4' => 'dashboard_files/img/saudi/01-hero-riyadh-palms.jpg',
            ]
        );
    }
}
