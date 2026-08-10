<?php

// app/Models/ProjectImage.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectImage extends Model
{
    protected $fillable = ['project_id','image','caption','sort_order'];

    public function project(){
        return $this->belongsTo(Project::class);
    }

    public function getImageUrlAttribute(){
        return $this->image
            ? asset($this->image)
            : asset('dashboard_files/img/saudi/17-project-riyadh.jpg');
    }
}

