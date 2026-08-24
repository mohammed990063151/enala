<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionMedia extends Model
{
    protected $table = 'section_media';

    protected $fillable = [
        'section_id',
        'file',
        'type',
        'title',
        'title_en',
        'sort_order',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function getUrlAttribute(): string
    {
        return asset($this->file);
    }

    public function getIsVideoAttribute(): bool
    {
        return $this->type === 'video' || \App\Support\MediaUpload::isVideo($this->file);
    }
}
