<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Artist extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\ArtistFactory> */
    use HasFactory, InteractsWithMedia;

    protected $guarded = [];

    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_artist');
    }

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class, 'artwork_artist')->withTimestamps();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile_picture')
            ->singleFile()
            ->useFallbackUrl('/images/default-avatar.png');

        $this->addMediaCollection('cv')
            ->singleFile();
    }
}
