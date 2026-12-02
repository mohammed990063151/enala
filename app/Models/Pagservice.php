<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pagservice extends Model
{
    // protected $fillable = [
    //     'title','icon','image','description','sort_order','slug','short_description'
    // ];
     protected $fillable = [
        'title',
        'title_en',
        'icon',
        'image',
        'description',
        'description_en',
        'sort_order',
        'slug',
        'short_description',
        'short_description_en'
    ];

public function images()
{
    return $this->hasMany(ServiceImage::class, 'service_id');
}

public function features()
{
    return $this->hasMany(ServiceFeature::class);
}

public function getCoverImageAttribute(): string
{
    if (filled($this->image)) {
        return \App\Support\Media::normalize($this->image) ?? \App\Support\Media::fallbackPath('service');
    }

    $first = $this->relationLoaded('images')
        ? $this->images->first()
        : $this->images()->first();

    if ($first?->image) {
        return \App\Support\Media::normalize($first->image) ?? \App\Support\Media::fallbackPath('service');
    }

    return \App\Support\Media::fallbackPath('service');
}

public function getCoverImageUrlAttribute(): string
{
    return media_url($this->image ?: $this->cover_image, 'service');
}
}
