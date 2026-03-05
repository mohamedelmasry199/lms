<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = ['name','description','price','duration_days','type','features','is_active'];
    protected $casts = ['features' => 'array', 'is_active' => 'boolean'];

    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
}
