<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    protected $fillable = ['exam_id','student_id','status','score','total_marks','percentage','started_at','submitted_at'];
    protected $casts    = ['started_at'=>'datetime','submitted_at'=>'datetime'];

    public function exam(): BelongsTo    { return $this->belongsTo(Exam::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function answers(): HasMany   { return $this->hasMany(AttemptAnswer::class, 'attempt_id'); }

    public function submit(): void {
        $correct = $this->answers()->where('is_correct', true)->sum('marks_obtained');
        $this->update([
            'score'        => $correct,
            'percentage'   => $this->total_marks > 0 ? round(($correct / $this->total_marks) * 100, 2) : 0,
            'status'       => 'completed',
            'submitted_at' => now(),
        ]);
        $this->awardPoints();
    }

    private function awardPoints(): void {
        $points = (int) ($this->percentage / 10);
        $profile = $this->student->profile;
        if ($profile) {
            $profile->increment('points', $points);
            $profile->update(['last_activity' => today()]);
        }
    }
}
