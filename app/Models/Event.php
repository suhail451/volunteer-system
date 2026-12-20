<?php

namespace App\Models;

use App\Enums\EventStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'title', 'description', 'venue', 'event_date', 'start_time',
        'end_time', 'status', 'min_hours', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'status' => EventStatus::class,
            'min_hours' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function roles(): HasMany
    {
        return $this->hasMany(EventRole::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->event_date->toDateString() . ' ' . $this->start_time);
    }

    public function endsAt(): Carbon
    {
        return Carbon::parse($this->event_date->toDateString() . ' ' . $this->end_time);
    }
}