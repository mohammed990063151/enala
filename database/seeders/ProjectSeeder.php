<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $saudi = 'dashboard_files/img/saudi/';

        $projects = [
            [
                'title' => 'تصميم وتنفيذ حديقة خاصة في الرياض',
                'description' => 'مشروع متكامل لتصميم وتنفيذ حديقة منزلية باستخدام تقنيات الري الذكي وتنسيق النخيل والورود.',
                'image' => $saudi . '17-project-riyadh.jpg',
                'location' => 'الرياض',
                'completion_date' => '2024-05-15',
                'gallery' => [
                    $saudi . '17-project-riyadh.jpg',
                    $saudi . '07-gallery-riyadh-palms.jpg',
                    $saudi . '01-hero-riyadh-palms.jpg',
                    $saudi . '15-service-landscape.jpg',
                ],
            ],
            [
                'title' => 'إنشاء جدار أخضر (Green Wall) في جدة',
                'description' => 'تنفيذ جدار نباتي رأسي بتقنيات التهوية الحديثة وزراعة نباتات داخلية مقاومة للحرارة.',
                'image' => $saudi . '18-project-jeddah.jpg',
                'location' => 'جدة',
                'completion_date' => '2024-02-10',
                'gallery' => [
                    $saudi . '18-project-jeddah.jpg',
                    $saudi . '09-gallery-jeddah.jpg',
                    $saudi . '10-gallery-jeddah-city.jpg',
                    $saudi . '03-about-jeddah-palms.jpg',
                ],
            ],
            [
                'title' => 'تصميم مجلس خشبي في منتجع خاص',
                'description' => 'إنشاء برجولة خشبية فاخرة ومجلس خارجي متكامل الإضاءة مع النباتات المحيطة.',
                'image' => $saudi . '19-project-khobar.jpg',
                'location' => 'الخبر',
                'completion_date' => '2023-11-22',
                'gallery' => [
                    $saudi . '19-project-khobar.jpg',
                    $saudi . '05-whyus-riyadh-tower.jpg',
                    $saudi . '06-whyus-riyadh-city.jpg',
                    $saudi . '11-service-nursery.jpg',
                ],
            ],
            [
                'title' => 'تنسيق حدائق فندقية في نيوم',
                'description' => 'تصميم وتنفيذ مساحات خضراء مستدامة لواجهة فندقية مع أنظمة ري ذكية ونباتات محلية.',
                'image' => $saudi . '08-gallery-neom.jpg',
                'location' => 'نيوم',
                'completion_date' => '2024-08-01',
                'gallery' => [
                    $saudi . '08-gallery-neom.jpg',
                    $saudi . '02-about-neom-palms.jpg',
                    $saudi . '15-service-landscape.jpg',
                ],
            ],
            [
                'title' => 'مشتل وحديقة مجتمعية في الرياض',
                'description' => 'إنشاء مشتل تعليمي وحديقة مجتمعية بممرات مشاة ومناطق جلوس ونباتات زينة.',
                'image' => $saudi . '11-service-nursery.jpg',
                'location' => 'الرياض',
                'completion_date' => '2024-03-20',
                'gallery' => [
                    $saudi . '11-service-nursery.jpg',
                    $saudi . '07-gallery-riyadh-palms.jpg',
                    $saudi . '01-hero-riyadh-palms.jpg',
                ],
            ],
            [
                'title' => 'نظام ري وحدائق في الخبر',
                'description' => 'تركيب أنظمة ري أوتوماتيكية وتنسيق حدائق خارجية لمجمع سكني.',
                'image' => $saudi . '26-service-irrigation.jpg',
                'location' => 'الخبر',
                'completion_date' => '2023-09-12',
                'gallery' => [
                    $saudi . '26-service-irrigation.jpg',
                    $saudi . '26-service-sprinkler.jpg',
                    $saudi . '19-project-khobar.jpg',
                ],
            ],
        ];

        foreach ($projects as $item) {
            $project = Project::updateOrCreate(
                ['title' => $item['title']],
                [
                    'slug' => Str::slug($item['title'], '-'),
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'location' => $item['location'],
                    'completion_date' => $item['completion_date'],
                ]
            );

            $project->images()->delete();

            foreach ($item['gallery'] as $sort => $path) {
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image' => $path,
                    'caption' => $item['title'],
                    'sort_order' => $sort,
                ]);
            }
        }
    }
}
