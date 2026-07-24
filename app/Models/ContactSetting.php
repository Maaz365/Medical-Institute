<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    protected $fillable = [

        'hero_badge',
        'hero_title',
        'hero_description',

        'phone',
        'email',
        'location',

        'form_badge',
        'form_title',
        'form_description',

        'details_title',
        'details_description',

        'address',

        'office_days',
        'office_hours',

    ];
}
