<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'TreeLine',
                'name_en' => 'TreeLine',
                'logo' => 'dashboard_files/img/logos/logo.png',
                'email' => 'info@treeline.sa',
                'phone' => '+966500000000',
                'address' => 'الرياض - المملكة العربية السعودية',
                'address_en' => 'Riyadh - Saudi Arabia',
                'facebook' => 'https://facebook.com/treeline',
                'twitter' => 'https://twitter.com/treeline',
                'instagram' => 'https://instagram.com/treeline',
                'linkedin' => 'https://linkedin.com/company/treeline',
            ]
        );
    }
}

