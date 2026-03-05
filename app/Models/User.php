<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use SoftDeletes;

    protected $fillable = ['name','email','phone','password','role','avatar','is_active'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['is_active' => 'boolean'];

    public function profile(): HasOne    { return $this->hasOne(StudentProfile::class); }
    public function examAttempts(): HasMany { return $this->hasMany(ExamAttempt::class, 'student_id'); }
    public function attendances(): HasMany  { return $this->hasMany(Attendance::class,  'student_id'); }
    public function notifications(): HasMany{ return $this->hasMany(Notification::class); }
    public function badges(): BelongsToMany { return $this->belongsToMany(Badge::class, 'student_badges', 'student_id', 'badge_id')->withPivot('earned_at'); }
    public function children(): BelongsToMany { return $this->belongsToMany(User::class, 'parent_student', 'parent_id', 'student_id'); }
    public function parents(): BelongsToMany  { return $this->belongsToMany(User::class, 'parent_student', 'student_id', 'parent_id'); }
    public function activeSubscription(): HasOne {
        return $this->hasOne(Subscription::class, 'student_id')->where('status', 'active')->latest();
    }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class, 'student_id'); }
    public function homeworkSubmissions(): HasMany { return $this->hasMany(HomeworkSubmission::class, 'student_id'); }
    
    // Chat relationships
    public function conversations(): BelongsToMany {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }
    public function messages(): HasMany { return $this->hasMany(Message::class, 'sender_id'); }
}
