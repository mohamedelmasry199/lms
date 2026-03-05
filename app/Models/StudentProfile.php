<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = ['user_id','batch_id','type','birth_date','address','school','points','streak','last_activity'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function batch(): BelongsTo { return $this->belongsTo(Batch::class); }
}
