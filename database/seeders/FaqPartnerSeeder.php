<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;
use App\Models\Partner;

class FaqPartnerSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::count() === 0) {
            Faq::insert([
                [
                    'question' => 'كيف أطلب استشارة؟',
                    'question_en' => 'How can I request a consultation?',
                    'answer' => 'عبّئ نموذج التواصل أو تواصل عبر الهاتف أو واتساب.',
                    'answer_en' => 'Fill out the contact form or reach us via phone or WhatsApp.',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'question' => 'ما المناطق التي تخدمونها؟',
                    'question_en' => 'What areas do you serve?',
                    'answer' => 'نقدم خدماتنا في جميع أنحاء المملكة.',
                    'answer_en' => 'We provide services across Saudi Arabia.',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'question' => 'هل تقدمون حلولاً مستدامة؟',
                    'question_en' => 'Do you offer sustainable solutions?',
                    'answer' => 'نعم — الري الذكي والنباتات المحلية والمواد الصديقة للبيئة.',
                    'answer_en' => 'Yes — smart irrigation, native plants, and eco-friendly materials.',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Partner::count() === 0) {
            foreach ([
                ['name' => 'إنتركونتيننتال', 'name_en' => 'InterContinental'],
                ['name' => 'وزارة الصحة', 'name_en' => 'Ministry of Health'],
                ['name' => 'بوبا', 'name_en' => 'Bupa'],
                ['name' => 'السليمان العقارية', 'name_en' => 'Al Sulaiman Real Estate'],
                ['name' => 'رواجح القابضة', 'name_en' => 'Rawajeh Holding'],
            ] as $i => $p) {
                Partner::create($p + ['sort_order' => $i + 1, 'is_active' => true]);
            }
        }
    }
}
