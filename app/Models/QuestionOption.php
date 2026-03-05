<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionOption extends Model
{
    public $timestamps = false;
    protected $fillable = ['question_id','body','is_correct','order'];
    protected $casts = ['is_correct' => 'boolean'];

    public function question(): BelongsTo { return $this->belongsTo(Question::class); }
}
