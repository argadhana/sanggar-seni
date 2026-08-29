<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Event extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory, InteractsWithMedia;

    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'event_time' => 'string',
        'registration_deadline' => 'datetime',
        'is_paid' => 'boolean',
        'price' => 'decimal:2',
        'capacity' => 'integer',
    ];

    public function artists()
    {
        return $this->belongsToMany(Artist::class, 'event_artist');
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function recapPost()
    {
        return $this->belongsTo(Post::class, 'recap_post_id');
    }

    public function reservedSlotsCount(): int
    {
        if ($this->is_paid) {
            return $this->registrations()->where('payment_status', 'verified')->count();
        }

        return $this->registrations()->whereIn('status', ['confirmed', 'attended'])->count();
    }

    public function remainingSlots(): ?int
    {
        if ($this->capacity === null) {
            return null;
        }

        return max($this->capacity - $this->reservedSlotsCount(), 0);
    }

    public function isFull(): bool
    {
        return $this->capacity !== null && $this->remainingSlots() <= 0;
    }
}
