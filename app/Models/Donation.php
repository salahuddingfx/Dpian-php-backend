<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'donor_name', 'email', 'amount', 'payment_method',
        'transaction_id', 'status', 'is_anonymous', 'date',
    ];

    protected function casts(): array
    {
        return [
            'donor_name' => 'array',
            'amount' => 'decimal:2',
            'is_anonymous' => 'boolean',
            'date' => 'datetime',
        ];
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
