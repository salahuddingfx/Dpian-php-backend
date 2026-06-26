<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class AuditLog extends Model
{
    protected $fillable = [
        'action', 'admin_id', 'details', 'ip_address',
        'previous_hash', 'hash',
    ];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($log) {
            $latest = static::latest()->first();
            $log->previous_hash = $latest->hash ?? '0';

            $payload = implode('|', [
                $log->action ?? '',
                $log->admin_id ?? '',
                json_encode($log->details ?? []),
                $log->ip_address ?? '',
                $log->previous_hash,
            ]);

            $log->hash = hash('sha256', $payload);
        });
    }
}
