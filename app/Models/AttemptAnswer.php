<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptAnswer extends Model
{
    protected $fillable = ['attempt_id','question_id','selected_option_id','essay_answer','is_correct','marks_obtained','teacher_feedback'];
    protected $casts = ['is_correct' => 'boolean'];

    public function attempt(): BelongsTo { return $this->belongsTo(ExamAttempt::class, 'attempt_id'); }
    public function question(): BelongsTo { return $this->belongsTo(Question::class); }
    public function selectedOption(): BelongsTo { return $this->belongsTo(QuestionOption::class, 'selected_option_id'); }
}
