<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GalleryItem;

class GalleryItemSeeder extends Seeder
{
    public function run()
    {
        if (GalleryItem::count() > 0) {
            return;
        }

        GalleryItem::insert([
            [
                'caption' => 'تنسيق حدائق احترافية',
                'image'   => 'dashboard_files/img/saudi/07-gallery-riyadh-palms.jpg'
            ],
            [
                'caption' => 'خدمة مكافحة آفات',
                'image'   => 'dashboard_files/img/saudi/08-gallery-neom.jpg'
            ],
            [
                'caption' => 'مضخات وغطاسات آبار',
                'image'   => 'dashboard_files/img/saudi/09-gallery-jeddah.jpg'
            ],
            [
                'caption' => 'مشاتل أشجار وزهور',
                'image'   => 'dashboard_files/img/saudi/10-gallery-jeddah-city.jpg'
            ],
        ]);
    }
}
