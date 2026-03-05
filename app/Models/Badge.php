<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    protected $fillable = ['name','icon','description','type','threshold'];

    public function students(): BelongsToMany { 
        return $this->belongsToMany(User::class, 'student_badges', 'badge_id', 'student_id')->withPivot('earned_at'); 
    }
}
