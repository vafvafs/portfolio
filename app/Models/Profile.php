<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'headline',
        'tagline',
        'bio',
        'email',
        'phone',
        'location',
        'avatar',
        'resume_url',
        'github_url',
        'linkedin_url',
        'twitter_url',
        'website_url',
        'available_for_work',
    ];

    protected function casts(): array
    {
        return [
            'available_for_work' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
