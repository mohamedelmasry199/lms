<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonView extends Model
{
    protected $fillable = ['lesson_id','student_id','progress_percent','completed_at'];
    protected $casts = ['completed_at' => 'datetime'];

    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
}
