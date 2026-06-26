<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'donation_id', 'transaction_id', 'provider', 'raw_response',
    ];

    protected function casts(): array
    {
        return ['raw_response' => 'array'];
    }

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
