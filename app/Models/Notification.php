<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = ['user_id','title','body','type','link','is_read'];
    protected $casts    = ['is_read' => 'boolean'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    /** Send to many users at once */
    public static function sendBulk(array $userIds, array $data): void {
        $rows = array_map(fn($id) => array_merge($data, ['user_id'=>$id,'created_at'=>now(),'updated_at'=>now()]), $userIds);
        static::insert($rows);
    }
}
