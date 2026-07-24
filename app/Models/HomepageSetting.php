<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    protected $fillable = [

        'hero_title',
        'hero_subtitle',
        'hero_button_text',
        'hero_button_link',
        'hero_image',

        'about_title',
        'about_description',
        'about_image',

        'video_title',
        'video_description',
        'video_file',
        'video_poster',

        'cta_title',
        'cta_description',
        'cta_button_text',
        'cta_button_link',
    ];
}
