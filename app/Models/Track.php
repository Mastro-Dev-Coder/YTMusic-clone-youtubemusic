<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'album_id', 'artist_id', 'genre_id',
        'duration', 'file_path', 'cover', 'track_number',
        'plays_count', 'is_explicit', 'is_available',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'track_number' => 'integer',
            'plays_count' => 'integer',
            'is_explicit' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)->withTimestamps();
    }

    public function likedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'liked_songs')->withTimestamps();
    }

    public function getDurationFormattedAttribute(): string
    {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%d:%02d', $minutes, $seconds);
    }

    public function getPlaysCountFormattedAttribute(): string
    {
        if ($this->plays_count >= 1_000_000) {
            return round($this->plays_count / 1_000_000, 1) . 'M';
        }
        if ($this->plays_count >= 1_000) {
            return round($this->plays_count / 1_000, 1) . 'K';
        }
        return (string) $this->plays_count;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
