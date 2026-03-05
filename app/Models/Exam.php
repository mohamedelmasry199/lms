<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'teacher_id','batch_id','subject_id','title','description','type',
        'duration_minutes','total_marks','pass_marks','starts_at','ends_at',
        'is_published','show_answers_after'
    ];
    protected $casts = [
        'starts_at'          => 'datetime',
        'ends_at'            => 'datetime',
        'is_published'       => 'boolean',
        'show_answers_after' => 'boolean',
    ];

    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function batch(): BelongsTo   { return $this->belongsTo(Batch::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function questions(): HasMany { return $this->hasMany(Question::class)->orderBy('order'); }
    public function attempts(): HasMany  { return $this->hasMany(ExamAttempt::class); }

    public function getIsActiveAttribute(): bool {
        return $this->is_published && now()->between($this->starts_at ?? now(), $this->ends_at ?? now()->addYear());
    }
}
