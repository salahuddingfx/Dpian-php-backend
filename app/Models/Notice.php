<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = [
        'title', 'content', 'file_url', 'priority', 'is_sticky',
        'is_published', 'publish_date', 'target_batch', 'target_chapter',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'content' => 'array',
            'is_sticky' => 'boolean',
            'is_published' => 'boolean',
            'publish_date' => 'datetime',
        ];
    }
}
