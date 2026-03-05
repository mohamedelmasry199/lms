<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Batch extends Model
{
    protected $fillable = ['name','grade','description','is_active'];

    public function students(): HasManyThrough {
        return $this->hasManyThrough(User::class, StudentProfile::class, 'batch_id', 'id', 'id', 'user_id');
    }
    public function exams(): HasMany { return $this->hasMany(Exam::class); }
    public function lessons(): HasMany { return $this->hasMany(Lesson::class); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }
}
