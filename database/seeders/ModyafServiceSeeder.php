<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ModyafService;

class ModyafServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'title' => 'مشتل مضياف الزراعي',
                'slug' => 'nursery',
                'phone' => '0501234567',
                'email' => 'nursery@modyaf.sa',
                'address' => 'حريملاء - الرياض',
                'image' => 'dashboard_files/img/saudi/20-modyaf-nursery.jpg',
                'description' => 'مشتل يوفر أشجار وزهور ونباتات داخلية وخارجية.',
            ],
            [
                'title' => 'قسم تنسيق الحدائق',
                'slug' => 'landscape',
                'phone' => '0559876543',
                'email' => 'landscape@modyaf.sa',
                'address' => 'الرياض - الرمال',
                'image' => 'dashboard_files/img/saudi/21-modyaf-landscape.jpg',
                'description' => 'تصميم وصيانة حدائق للفلل والاستراحات.',
            ],
        ];

        foreach ($services as $service) {
            ModyafService::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
