<?php

namespace App\Models;

use App\Enums\SignupStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventRole extends Model
{
    protected $fillable = ['event_id', 'name', 'description', 'slot_limit'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function signups(): HasMany
    {
        return $this->hasMany(Signup::class);
    }

    public function confirmedSignups(): HasMany
    {
        return $this->hasMany(Signup::class)->where('status', SignupStatus::Confirmed->value);
    }
}