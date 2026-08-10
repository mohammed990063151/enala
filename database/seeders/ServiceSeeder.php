<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        Service::create([
            'title' => 'خدمات شركة مضياف الزراعية',
             'description' => 'نقدم مجموعة شاملة من الخدمات الزراعية لتلبية احتياجات عملائنا، بما في ذلك توفير المشاتل، البذور، المضخات، مكافحة الآفات، تنسيق الحدائق، والمستلزمات الزراعية.',
            'caption1' => 'مشاتل وأشجار',
            'caption2' => 'بذور متنوعة',
            'caption3' => 'مضخات وغطاسات',
            'caption4' => 'مكافحة آفات',
            'caption5' => 'تنسيق حدائق',
            'caption6' => 'مستلزمات زراعية',
            // صور حقيقية من السعودية (Unsplash)
            'image1' => 'dashboard_files/img/saudi/11-service-nursery.jpg',
            'image2' => 'dashboard_files/img/saudi/12-service-seeds.jpg',
            'image3' => 'dashboard_files/img/saudi/13-service-pumps.jpg',
            'image4' => 'dashboard_files/img/saudi/14-service-pest.jpg',
            'image5' => 'dashboard_files/img/saudi/15-service-landscape.jpg',
            'image6' => 'dashboard_files/img/saudi/16-service-supplies.jpg',
        ]);
    }
}
