<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WhyUs;

class WhyUsSeeder extends Seeder
{
    public function run()
    {
        WhyUs::create([
            'title' => 'لماذا نحن؟',
            'description' => '٤ نقاط إقناع تساعد في بناء الثقة فوراً',
            // صور حقيقية من السعودية: جدة / الرياض (Unsplash)
            'image1'      => 'dashboard_files/img/saudi/04-whyus-jeddah-skyline.jpg',
            'image2'      => 'dashboard_files/img/saudi/05-whyus-riyadh-tower.jpg',
            'image3'      => 'dashboard_files/img/saudi/06-whyus-riyadh-city.jpg',
            'image4'      => 'dashboard_files/img/saudi/01-hero-riyadh-palms.jpg',
        ]);
    }
}
