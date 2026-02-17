<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    protected $guarded = [];

    protected $casts = [
        'social_links' => 'array',
        'skills' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function ($member) {
            $member->slug = $member->slug ?? Str::slug($member->name);
        });
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&size=400&background=1a1a2e&color=e94560&font-size=0.35';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
