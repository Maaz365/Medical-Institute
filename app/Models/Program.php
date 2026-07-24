<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [

        'name',
        'description',
        'duration',
        'study_mode',
        'image',
        'is_open'

    ];

    protected $casts = [
        'created_at' => 'date'
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
