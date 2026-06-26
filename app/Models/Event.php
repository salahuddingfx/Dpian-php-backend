<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title', 'description', 'date', 'location', 'banner',
        'category', 'register_link', 'capacity', 'rsvp_count',
        'qr_code', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'location' => 'array',
            'date' => 'datetime',
            'capacity' => 'integer',
            'rsvp_count' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function seatings()
    {
        return $this->hasMany(EventSeating::class);
    }
}
