<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSetting extends Model
{
    protected $fillable = [

        'hero_title',
        'hero_subtitle',
        'hero_image',

        'story_title',
        'story_description',
        'story_image',

        'years',
        'graduates',
        'faculty',
        'satisfaction',

        'mission_title',
        'mission_description',

        'vision_title',
        'vision_description',

        'future_title',
        'future_description',

        'future2_title',
        'future2_description',

        'cta_title',
        'cta_description',
        'cta_button_text',
        'cta_button_link',
    ];
}
