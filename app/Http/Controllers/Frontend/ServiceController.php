<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Pagservice;

class ServiceController extends Controller
{
    public function show($slug)
    {
        $service = Pagservice::where('slug', $slug)
            ->with(['images', 'features'])
            ->firstOrFail();

        $related = Pagservice::where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->with(['images', 'features'])
            ->take(3)
            ->get();

        $relatedProjects = \App\Models\Project::latest()->take(9)->get();

        $gallery = $service->images;
        $introImage = media_url(
            $gallery->first()?->image ?? $service->cover_image,
            'service'
        );
        $partnerImage = media_url(
            $gallery->skip(1)->first()?->image ?? $gallery->first()?->image ?? $service->cover_image,
            'partner'
        );
        $techImages = $gallery->count() > 2 ? $gallery->skip(2) : $gallery;

        return view('frontend.services.show', compact(
            'service', 'related', 'relatedProjects',
            'introImage', 'partnerImage', 'techImages'
        ));
    }
}
