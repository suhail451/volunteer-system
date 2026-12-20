<?php

namespace App\Models;

use App\Enums\SignupStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Signup extends Model
{
    protected $fillable = ['user_id', 'event_role_id', 'status', 'waitlisted_at'];

    protected function casts(): array
    {
        return [
            'status' => SignupStatus::class,
            'waitlisted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eventRole(): BelongsTo
    {
        return $this->belongsTo(EventRole::class);
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class);
    }
}