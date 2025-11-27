<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'site_tagline',
        'site_icon',
        'footer_description',
        'technology_stack',
    ];

    protected $casts = [
        'technology_stack' => 'array',
    ];
}
