<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Pagservice;
use App\Models\ServiceImage;
use App\Models\ServiceFeature;

class PagserviceSeeder extends Seeder
{
    public function run(): void
    {
        $s = 'dashboard_files/img/saudi/';

        $services = [
            [
                'title' => 'تصميمات 2D & 3D',
                'icon' => 'fa-solid fa-drafting-compass',
                'description' => 'تصميمات هندسية وزراعية ثلاثية وثنائية الأبعاد لإظهار المشروع قبل التنفيذ.',
                'cover' => $s . '28-service-design.jpg',
                'gallery' => [$s . '28-service-design.jpg', $s . '28-service-landscape-design.jpg', $s . '23-service-pergola.jpg'],
            ],
            [
                'title' => 'زراعة النخيل والأشجار والورود',
                'icon' => 'fa-solid fa-tree',
                'description' => 'توفير وتنفيذ زراعة النخيل والأشجار والزهور بجودة عالية ومتابعة الصيانة الدورية.',
                'cover' => $s . '33-service-palms.jpg',
                'gallery' => [$s . '33-service-palms.jpg', $s . '03-about-jeddah-palms.jpg', $s . '07-gallery-riyadh-palms.jpg'],
            ],
            [
                'title' => 'صيانة وتنسيق الحدائق',
                'icon' => 'fa-solid fa-seedling',
                'description' => 'خدمات العناية بالحدائق وتنظيفها وتشذيب الأشجار وتنسيق المساحات الخضراء.',
                'cover' => $s . '27-service-garden-care.jpg',
                'gallery' => [$s . '27-service-garden-care.jpg', $s . '05-whyus-riyadh-tower.jpg', $s . '11-service-nursery.jpg'],
            ],
            [
                'title' => 'إنشاء وصيانة شبكات الري الذكي',
                'icon' => 'fa-solid fa-droplet',
                'description' => 'أنظمة ري أوتوماتيكية متطورة لتوفير المياه وضمان ري متوازن وذكي للنباتات.',
                'cover' => $s . '26-service-irrigation.jpg',
                'gallery' => [$s . '26-service-irrigation.jpg', $s . '26b-irrigation.jpg', $s . '12-service-seeds.jpg'],
            ],
            [
                'title' => 'المجالس والبرجولات الخشبية',
                'icon' => 'fa-solid fa-warehouse',
                'description' => 'تصميم وتنفيذ مجالس خارجية وبرجولات خشبية وحديدية بجودة عالية ولمسة فنية.',
                'cover' => $s . '23-service-pergola.jpg',
                'gallery' => [$s . '23-service-pergola.jpg', $s . '28-service-landscape-design.jpg', $s . '19-project-khobar.jpg'],
            ],
            [
                'title' => 'Green Wall',
                'icon' => 'fa-solid fa-border-all',
                'description' => 'تصميم وتنفيذ الجدران الخضراء الداخلية والخارجية لإضافة لمسة طبيعية فاخرة.',
                'cover' => $s . '25-service-green-wall.jpg',
                'gallery' => [$s . '25-service-green-wall.jpg', $s . '25b-green-wall.jpg', $s . '25b-panel.jpg'],
            ],
            [
                'title' => 'زراعة وتجميل الأسطح',
                'icon' => 'fa-solid fa-seedling',
                'description' => 'تحويل الأسطح إلى حدائق جميلة مستدامة بطرق مبتكرة وصديقة للبيئة.',
                'cover' => $s . '29-service-roof-garden.jpg',
                'gallery' => [$s . '29-service-roof-garden.jpg', $s . '27-service-garden-care.jpg', $s . '20-modyaf-nursery.jpg'],
            ],
            [
                'title' => 'النوافير والشلالات',
                'icon' => 'fa-solid fa-water',
                'description' => 'تصميم وتركيب النوافير والشلالات لخلق أجواء هادئة ومناظر جمالية مميزة.',
                'cover' => $s . '24-service-fountain.jpg',
                'gallery' => [$s . '24-service-fountain.jpg', $s . '24b-waterfall.jpg', $s . '27-service-garden-care.jpg'],
            ],
            [
                'title' => 'النباتات الداخلية ونباتات أسفل الدرج',
                'icon' => 'fa-solid fa-leaf',
                'description' => 'توفير نباتات داخلية طبيعية وصناعية مناسبة للإضاءة والمناخ الداخلي.',
                'cover' => $s . '30-service-indoor-plants.jpg',
                'gallery' => [$s . '30-service-indoor-plants.jpg', $s . '25b-green-wall.jpg', $s . '13-service-pumps.jpg'],
            ],
            [
                'title' => 'أنظمة الضباب والرزاز',
                'icon' => 'fa-solid fa-cloud',
                'description' => 'تركيب أنظمة تبريد ضبابية ورذاذ لتلطيف الأجواء في الحدائق والأماكن المفتوحة.',
                'cover' => $s . '31-service-misting.jpg',
                'gallery' => [$s . '31-service-misting.jpg', $s . '26-service-irrigation.jpg', $s . '12-service-seeds.jpg'],
            ],
            [
                'title' => 'العشب الصناعي',
                'icon' => 'fa-solid fa-grass',
                'description' => 'توريد وتركيب العشب الصناعي عالي الجودة لتجميل المساحات الخارجية.',
                'cover' => $s . '22-service-artificial-turf.jpg',
                'gallery' => [$s . '22-service-artificial-turf.jpg', $s . '15-service-landscape.jpg', $s . '27-service-garden-care.jpg'],
            ],
        ];

        $sort = 1;
        $features = [
            ['title' => 'جودة عالية', 'icon' => 'fa-solid fa-award', 'description' => 'نستخدم مواد ومعايير عالية الجودة في كل مرحلة من مراحل التنفيذ.'],
            ['title' => 'فريق متخصص', 'icon' => 'fa-solid fa-users', 'description' => 'فريق عمل مؤهل ومدرب لضمان أفضل النتائج في التنفيذ والصيانة.'],
            ['title' => 'حلول مستدامة', 'icon' => 'fa-solid fa-leaf', 'description' => 'نقدم حلولًا بيئية صديقة للطبيعة للحفاظ على استدامة المشاريع.'],
        ];

        foreach ($services as $data) {
            $service = Pagservice::updateOrCreate(
                ['title' => $data['title']],
                [
                    'slug' => Str::slug($data['title']),
                    'icon' => $data['icon'],
                    'image' => $data['cover'],
                    'description' => $data['description'],
                    'sort_order' => $sort++,
                ]
            );

            $service->images()->delete();
            foreach ($data['gallery'] as $path) {
                ServiceImage::create([
                    'service_id' => $service->id,
                    'image' => $path,
                ]);
            }

            if ($service->features()->count() === 0) {
                foreach ($features as $f) {
                    ServiceFeature::create([
                        'pagservice_id' => $service->id,
                        'title' => $f['title'],
                        'icon' => $f['icon'],
                        'description' => $f['description'],
                    ]);
                }
            }
        }
    }
}
