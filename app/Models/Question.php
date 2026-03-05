<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = ['exam_id','lesson_id','body','type','marks','order'];

    public function exam(): BelongsTo { return $this->belongsTo(Exam::class); }
    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class); }
    public function options(): HasMany { return $this->hasMany(QuestionOption::class)->orderBy('order'); }
}
