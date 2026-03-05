<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use SoftDeletes;

    protected $fillable = ['subject_id','batch_id','teacher_id','title','description','video_url','pdf_file','order','is_published'];
    protected $casts = ['is_published' => 'boolean'];

    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function batch(): BelongsTo { return $this->belongsTo(Batch::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function views(): HasMany { return $this->hasMany(LessonView::class); }
    public function homeworks(): HasMany { return $this->hasMany(Homework::class); }
}
