<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class ContactMessage extends Model
{
    protected $fillable = [
        'type', 'name', 'email', 'phone', 'subject', 'message',
        'company_name', 'project_size', 'budget', 'deadline', 'is_seen',
    ];
}

