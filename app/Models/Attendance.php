<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = ['student_id','batch_id','date','status','note'];
    protected $casts    = ['date' => 'date'];

    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function batch(): BelongsTo   { return $this->belongsTo(Batch::class); }
}
