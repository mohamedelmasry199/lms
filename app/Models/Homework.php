<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Homework extends Model
{
    protected $table = 'homeworks';
    protected $fillable = ['lesson_id','teacher_id','title','description','due_at'];
    protected $casts = ['due_at' => 'datetime'];

    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function submissions(): HasMany { return $this->hasMany(HomeworkSubmission::class); }
    
    // Access batch through lesson
    public function getBatchAttribute()
    {
        return $this->lesson?->batch;
    }
}
