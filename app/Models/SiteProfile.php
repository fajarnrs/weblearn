<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteProfile extends Model
{
    protected $fillable = [
        'owner_name',
        'bio',
        'photo_path',
        'email',
        'phone',
        'social_links',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];
}
