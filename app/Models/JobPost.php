<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 

class JobPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'skills',
        'employer_id'
    ];

    // التصحيح: تغيير من User::class إلى Employer::class
    public function employer()
    {
        return $this->belongsTo(Employer::class, 'employer_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    // علاقة مساعدة للحصول على المستخدم بسهولة
    public function user()
    {
        return $this->through('employer')->has('user');
    }
    
    // وإذا أردت الوصول للمستخدم مباشرة:
public function employerUser()
{
    return $this->through('employer')->has('user');
}
}