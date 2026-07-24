<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [

        'full_name',
        'father_name',
        'gender',
        'date_of_birth',
        'phone',
        'email',
        'address',

        'program_id',
        'education_level',
        'graduation_year',

        'photo',
        'tazkira',
        'transcript',
        'certificate',

        'status',
        'admin_note'
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }


    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }
}
