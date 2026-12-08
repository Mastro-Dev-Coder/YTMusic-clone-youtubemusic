<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'bio', 'image', 'verified', 'followers_count'];

    protected function casts(): array
    {
        return [
            'verified' => 'boolean',
            'followers_count' => 'integer',
        ];
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class);
    }

    public function followedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'followed_artists')->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
