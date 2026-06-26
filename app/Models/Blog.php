<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title', 'content', 'slug', 'author', 'category',
        'thumbnail', 'read_time', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'content' => 'array',
            'read_time' => 'integer',
            'is_featured' => 'boolean',
        ];
    }
}
