<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Artwork extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    public const ART_FORMS = [
        'visual' => 'Karya Visual',
        'poetry' => 'Puisi',
        'dance' => 'Tari',
        'pantomime' => 'Pantomim',
        'drama' => 'Drama',
        'music' => 'Musik',
        'audio' => 'Audio',
        'video_performance' => 'Video Performance',
        'text' => 'Teks / Naskah',
        'mixed' => 'Mixed / Interdisipliner',
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function artists()
    {
        return $this->belongsToMany(Artist::class, 'artwork_artist')->withTimestamps();
    }

    public function category()
    {
        return $this->belongsTo(MediaCategory::class, 'category_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery');
    }

    public function displayArtists(): Collection
    {
        $artists = collect();

        if ($this->relationLoaded('artist')) {
            $artists = $artists->push($this->artist);
        } elseif ($this->artist_id) {
            $artists = $artists->push($this->artist()->first());
        }

        if ($this->relationLoaded('artists')) {
            $artists = $artists->concat($this->artists);
        }

        return $artists
            ->filter()
            ->unique('id')
            ->values();
    }

    public function displayArtistNames(): string
    {
        return $this->displayArtists()
            ->map(fn (Artist $artist) => trim($artist->first_name . ' ' . $artist->last_name))
            ->implode(', ');
    }

    public function primaryArtist(): ?Artist
    {
        return $this->displayArtists()->first();
    }
}
