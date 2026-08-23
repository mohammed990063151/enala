<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactSetting;

class ContactSettingSeeder extends Seeder
{
    public function run()
    {
        ContactSetting::updateOrCreate(['id' => 1], [
            'title' => 'تواصل معنا',
            'subtitle' => 'سعداء بخدمتك دائماً في شركة مُضياف',
            'email' => 'info@modhiaf.com',
            'phone' => '0555000000',
            'whatsapp' => '0555000000',
            'address' => 'السعودية - الرياض - حريملاء',
            'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d464966.346893456!2d46.4247!3d24.7136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03890d489399%3A0xba974d1bf783e2!2sRiyadh%20Saudi%20Arabia!5e0!3m2!1sen!2ssa!4v1710000000000!5m2!1sen!2ssa" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'
        ]);
    }
}
