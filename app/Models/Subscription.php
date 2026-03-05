<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = ['student_id','package_id','starts_at','ends_at','status','amount_paid'];
    protected $casts    = ['starts_at'=>'date','ends_at'=>'date'];

    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function package(): BelongsTo { return $this->belongsTo(Package::class); }

    public function scopeActive($q) { return $q->where('status','active')->where('ends_at','>=',today()); }
    
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active' && $this->ends_at >= today();
    }
}
