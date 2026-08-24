<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Counter;

class CounterSeeder extends Seeder
{
    public function run()
    {
        Counter::updateOrCreate(
            ['id' => 1],
            [
                'title1' => 'مشروع منجز',
                'title1_en' => 'Completed Projects',
                'count1' => 500,
                'title2' => 'سنوات خبرة',
                'title2_en' => 'Years of Experience',
                'count2' => 10,
                'title3' => 'عميل راضٍ',
                'title3_en' => 'Satisfied Clients',
                'count3' => 10000,
                'title4' => 'فريق متخصص',
                'title4_en' => 'Expert Team',
                'count4' => 50,
            ]
        );
    }
}

