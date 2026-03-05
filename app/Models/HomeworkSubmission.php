<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeworkSubmission extends Model
{
    protected $fillable = ['homework_id','student_id','file_path','note','status','grade','feedback'];

    public function homework(): BelongsTo { return $this->belongsTo(Homework::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
}
