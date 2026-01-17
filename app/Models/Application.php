<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'applicant_id', // هذا سيخزن applicant.id وليس user.id
        'cv',
        'cover_letter',
    ];

    public function job()
    {
        return $this->belongsTo(JobPost::class, 'job_id');
    }

    // التصحيح: تغيير من User::class إلى Applicant::class
    public function applicant()
    {
        return $this->belongsTo(Applicant::class, 'applicant_id');
    }

    // علاقة مساعدة للحصول على المستخدم بسهولة (اختياري لكن مفيد)
    public function user()
    {
        return $this->through('applicant')->has('user');
    }
}

