<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    // protected $fillable = [
    //     'title','slug','location','completion_date','image','description','short_description'
    // ];
    protected $fillable = [
        'title', 'title_en',
        'slug',
        'location', 'location_en',
        'category', 'city', 'service_type', 'client_name', 'area',
        'completion_date',
        'image',
        'description', 'description_en',
        'short_description', 'short_description_en',
    ];

    protected $casts = [
        'completion_date' => 'date',
    ];


    protected static function booted(){
        static::creating(function($model){
            if(empty($model->slug)){
                $model->slug = Str::slug($model->title.'-'.uniqid());
            }
        });
    }

    public function images(){
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    public function features(){
        return $this->hasMany(ProjectFeature::class)->orderBy('sort_order');
    }

    // صورة افتراضية (مسار داخل public)
    public function getImageUrlAttribute(){
        if ($this->image) {
            return asset($this->image);
        }

        return asset('dashboard_files/img/saudi/17-project-riyadh.jpg');
    }
}
