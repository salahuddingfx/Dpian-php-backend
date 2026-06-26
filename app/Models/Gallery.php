<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title', 'url', 'category', 'type', 'album', 'upload_date',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'album' => 'array',
            'upload_date' => 'datetime',
        ];
    }
}
