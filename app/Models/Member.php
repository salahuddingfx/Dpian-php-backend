<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'user_id', 'name', 'batch', 'psc_batch', 'hsc_batch',
        'higher_education', 'blood_group', 'profession',
        'current_organization', 'phone', 'email', 'gender',
        'totp_secret', 'bio', 'profile_photo', 'banner_photo',
        'social_links', 'is_public', 'is_approved', 'slug',
    ];

    protected $hidden = ['totp_secret'];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'bio' => 'array',
            'social_links' => 'array',
            'is_public' => 'boolean',
            'is_approved' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($member) {
            if (!$member->slug && isset($member->name['en'])) {
                $member->slug = static::generateSlug($member->name['en']);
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
                ->where('id', '!=', request()->route('memberId'))
                ->exists();
            if (!$exists) break;
            $attempt++;
            $slug = $baseSlug . '-' . ($attempt > 1 ? time() : floor(time() / 1000));
        } while (true);

        return $slug;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
