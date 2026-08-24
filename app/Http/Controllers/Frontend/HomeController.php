<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\WhyUs;
use App\Models\GalleryItem;
use App\Models\GallerySetting;
use App\Models\Faq;
use App\Models\Partner;

class HomeController extends Controller
{
    public function index()
    {
        $section = Section::with('media')->first();
        $whyus = WhyUs::first();
        $gallery = GalleryItem::latest()->get();
        $settinggallery = GallerySetting::first();
        $services = \App\Models\Service::first();
        $counter = \App\Models\Counter::first();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $partners = Partner::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('frontend.home', compact(
            'section', 'whyus', 'gallery', 'settinggallery',
            'services', 'counter', 'faqs', 'partners'
        ));
    }
}
