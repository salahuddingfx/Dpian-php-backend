<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    protected $fillable = [
        'event_id', 'full_name', 'fathers_name', 'mothers_name',
        'marital_status', 'spouse_name', 'gender', 'psc_batch',
        'whatsapp_number', 'contact_number', 'email', 'full_address',
        'user_image', 'payment_type', 'payment_number', 'payment_provider',
        'transaction_id', 'payment_status', 'checked_in', 'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'checked_in' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
