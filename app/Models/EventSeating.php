<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSeating extends Model
{
    protected $fillable = [
        'event_id', 'table_number', 'seat_number', 'occupied_by',
        'occupied_by_name', 'batch',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'occupied_by');
    }
}
