<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function singleton(): self
    {
        return static::query()->firstOrCreate(
            ['is_active' => true],
            [
                'site_name' => 'Ruang Seni',
                'site_tagline' => 'Galeri, jurnal, dan program seni',
                'contact_eyebrow' => 'Kunjungi & Terhubung',
                'contact_title' => 'Mari berbicara tentang pameran, kolaborasi, dan program kreatif berikutnya.',
                'contact_description' => 'Gunakan halaman ini untuk menghubungi studio, tim kuratorial, atau membuka percakapan awal mengenai kerja sama, pameran, dan kegiatan publik.',
                'contact_email' => 'halo@sanggarsenisamudra.com',
                'contact_phone' => '+62 812 3456 7890',
                'contact_whatsapp' => '+62 812 3456 7890',
                'contact_address' => 'Ruang Program Sanggar Seni Samudra, Indonesia',
                'contact_hours' => 'Senin - Jumat, 10.00 - 18.00 WIB',
                'contact_map_url' => null,
                'contact_primary_cta_label' => 'Kirim Email',
                'contact_primary_cta_url' => 'mailto:halo@sanggarsenisamudra.com',
                'artists_page_eyebrow' => 'Daftar Seniman',
                'artists_page_title' => 'Para seniman yang membentuk arah visual, gagasan, dan identitas program seni ini.',
                'artists_page_description' => 'Telusuri profil seniman, pendekatan praktik, dan karya yang menjadi bagian dari lanskap artistik situs ini.',
                'gallery_page_eyebrow' => 'Galeri',
                'gallery_page_title' => 'Koleksi karya yang ditata sebagai ruang jelajah visual dan pembacaan artistik.',
                'gallery_page_description' => 'Jelajahi karya berdasarkan medium, kategori, dan nama seniman dalam susunan yang rapi dan mudah dibaca.',
                'events_page_eyebrow' => 'Agenda',
                'events_page_title' => 'Agenda pameran, lokakarya, diskusi, dan kegiatan seni yang terbuka untuk publik.',
                'events_page_description' => 'Temukan agenda mendatang, arsip kegiatan, dan informasi pendaftaran dalam satu halaman yang tertata.',
                'journal_page_eyebrow' => 'Jurnal',
                'journal_page_title' => 'Tulisan, liputan, dan catatan yang memperluas pengalaman sebuah karya dan peristiwa seni.',
                'journal_page_description' => 'Halaman jurnal menampung artikel, berita, dan refleksi yang mendampingi program, karya, dan kegiatan yang telah berlangsung.',
                'hero_eyebrow' => 'Ruang Pamer Digital',
                'hero_title' => 'Karya, cahaya, dan gerak yang disusun seperti pengalaman ruang.',
                'hero_description' => 'Galeri ini merangkai pameran digital dengan rasa yang lebih sinematik: tenang, taktis, dan memberi ruang untuk karya berbicara pelan-pelan.',
                'hero_primary_cta_label' => 'Masuk Galeri',
                'hero_primary_cta_url' => '/gallery',
                'hero_secondary_cta_label' => 'Lihat Agenda',
                'hero_secondary_cta_url' => '/events',
            ]
        );
    }

    public function spotlightArtwork()
    {
        return $this->belongsTo(Artwork::class, 'spotlight_artwork_id');
    }

    public function motionArtwork()
    {
        return $this->belongsTo(Artwork::class, 'motion_artwork_id');
    }

    public function highlightArtist()
    {
        return $this->belongsTo(Artist::class, 'highlight_artist_id');
    }

    public function galleryPageSpotlightArtwork()
    {
        return $this->belongsTo(Artwork::class, 'gallery_page_spotlight_artwork_id');
    }

    public function artistsPageSpotlightArtist()
    {
        return $this->belongsTo(Artist::class, 'artists_page_spotlight_artist_id');
    }

    public function eventsPageHighlightEvent()
    {
        return $this->belongsTo(Event::class, 'events_page_highlight_event_id');
    }

    public function highlightEvent()
    {
        return $this->belongsTo(Event::class, 'highlight_event_id');
    }
}
