<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    protected $fillable = [
        'name', 'role', 'priority', 'type', 'image',
        'banner_photo', 'social_links', 'is_active', 'slug',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'role' => 'array',
            'social_links' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($committee) {
            if (!$committee->slug && isset($committee->name['en'])) {
                $committee->slug = static::generateSlug($committee->name['en']);
            }
        });
    }

    public static function generateSlug($text)
    {
        $slug = strtolower(trim(preg_replace('/[\s]+/', '-', preg_replace('/[^\w\-]+/', '', $text)), '-'));
        $baseSlug = $slug ?: 'member';
        $slug = $baseSlug;
        $attempt = 0;

        do {
            $exists = static::where('slug', $slug)
                ->where('id', '!=', request()->route('committeeId'))
                ->exists();
            if (!$exists) break;
            $attempt++;
            $slug = $baseSlug . '-' . ($attempt > 1 ? time() : floor(time() / 1000));
        } while (true);

        return $slug;
    }
}
