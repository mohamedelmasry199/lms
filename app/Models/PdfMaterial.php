<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class PdfMaterial extends Model
{
    protected $fillable = ['lesson_id','teacher_id','title','description','file_path','is_public'];
    protected $casts = ['is_public' => 'boolean'];
    
    protected $appends = ['file_url'];

    public function getFileUrlAttribute()
    {
        return $this->file_path ? \Storage::url($this->file_path) : null;
    }

    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    
    // Access batch through lesson
    public function batch()
    {
        return $this->hasOneThrough(
            Batch::class,
            Lesson::class,
            'id',        // Foreign key on lessons table
            'id',        // Foreign key on batches table
            'lesson_id', // Local key on pdf_materials table
            'batch_id'   // Local key on lessons table
        );
    }
}
