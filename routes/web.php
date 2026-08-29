<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Event;
use App\Models\HomePageSetting;
use App\Models\MediaCategory;
use App\Models\Post;
use App\Services\WhatsAppGatewayService;
use Carbon\Carbon;

// Public Front-end
Route::get('/', function () {
    $settings = HomePageSetting::query()->first();

    $artworks = Artwork::with(['artist', 'artists', 'category'])
        ->where('status', 'published')
        ->whereHas('artist')
        ->latest()
        ->take(6)
        ->get()
        ->map(fn($art) => [
            'id' => $art->id,
            'title' => $art->title,
            'slug' => $art->slug,
            'art_form' => $art->art_form,
            'artist_name' => $art->displayArtistNames(),
            'artists' => $art->displayArtists()->map(fn ($artist) => [
                'name' => trim($artist->first_name . ' ' . $artist->last_name),
                'slug' => $artist->slug,
            ])->values(),
            'medium' => $art->medium,
            'year' => $art->year_created,
            'image_url' => $art->getFirstMediaUrl('gallery'),
            'video_url' => $art->video_url,
            'description' => str()->limit(strip_tags($art->description), 160),
        ]);

    $spotlightArtworkModel = $settings?->spotlightArtwork()->with(['artist', 'artists', 'category'])->first();
    $featuredArtwork = $spotlightArtworkModel && $spotlightArtworkModel->status === 'published'
        ? [
            'id' => $spotlightArtworkModel->id,
            'title' => $spotlightArtworkModel->title,
            'slug' => $spotlightArtworkModel->slug,
            'art_form' => $spotlightArtworkModel->art_form,
            'artist_name' => $spotlightArtworkModel->displayArtistNames(),
            'artists' => $spotlightArtworkModel->displayArtists()->map(fn ($artist) => [
                'name' => trim($artist->first_name . ' ' . $artist->last_name),
                'slug' => $artist->slug,
            ])->values(),
            'medium' => $spotlightArtworkModel->medium,
            'year' => $spotlightArtworkModel->year_created,
            'image_url' => $spotlightArtworkModel->getFirstMediaUrl('gallery'),
            'video_url' => $spotlightArtworkModel->video_url,
            'description' => str()->limit(strip_tags($spotlightArtworkModel->description), 160),
        ]
        : $artworks->first();

    $motionArtworkModel = $settings?->motionArtwork()->with(['artist', 'artists'])->first();
    $featuredVideoArtwork = $motionArtworkModel && $motionArtworkModel->status === 'published'
        ? $motionArtworkModel
        : Artwork::with(['artist', 'artists'])
            ->where('status', 'published')
            ->whereHas('artist')
            ->whereNotNull('video_url')
            ->latest()
            ->first();

    $highlightEventModel = $settings?->highlightEvent()->first();
    $upcomingEvent = $highlightEventModel && $highlightEventModel->status === 'published'
        ? $highlightEventModel
        : Event::where('status', 'published')
            ->where('end_date', '>=', now()->startOfDay())
            ->orderBy('start_date')
            ->first();

    $highlightArtistModel = $settings?->highlightArtist()->first();
    $featuredArtist = $highlightArtistModel && $highlightArtistModel->status === 'published'
        ? $highlightArtistModel
        : Artist::where('status', 'published')
            ->latest()
            ->first();

    return Inertia::render('Home', [
        'artworks' => $artworks,
        'featuredArtwork' => $featuredArtwork,
        'featuredVideoArtwork' => $featuredVideoArtwork ? [
            'title' => $featuredVideoArtwork->title,
            'slug' => $featuredVideoArtwork->slug,
            'artist_name' => $featuredVideoArtwork->displayArtistNames(),
            'video_url' => $featuredVideoArtwork->video_url,
            'image_url' => $featuredVideoArtwork->getFirstMediaUrl('gallery'),
        ] : null,
        'upcomingEvent' => $upcomingEvent ? [
            'title' => $upcomingEvent->title,
            'slug' => $upcomingEvent->slug,
            'start_date' => \Carbon\Carbon::parse($upcomingEvent->start_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'event_time' => $upcomingEvent->event_time ? substr($upcomingEvent->event_time, 0, 5) : null,
            'venue' => $upcomingEvent->venue,
        ] : null,
        'featuredArtist' => $featuredArtist ? [
            'name' => $featuredArtist->first_name . ' ' . $featuredArtist->last_name,
            'slug' => $featuredArtist->slug,
            'biography' => str()->limit(strip_tags($featuredArtist->biography), 180),
            'profile_picture_url' => $featuredArtist->getFirstMediaUrl('profile_picture'),
        ] : null,
        'homepageSettings' => [
            'site_name' => $settings?->site_name ?? 'Ruang Seni',
            'site_tagline' => $settings?->site_tagline ?? 'Galeri, jurnal, dan program seni',
            'hero_eyebrow' => $settings?->hero_eyebrow ?? 'Ruang Pamer Digital',
            'hero_title' => $settings?->hero_title ?? 'Karya, cahaya, dan gerak yang disusun seperti pengalaman ruang.',
            'hero_description' => $settings?->hero_description ?? 'Galeri ini merangkai pameran digital dengan rasa yang lebih sinematik: tenang, taktis, dan memberi ruang untuk karya berbicara pelan-pelan.',
            'hero_primary_cta_label' => $settings?->hero_primary_cta_label ?? 'Masuk Galeri',
            'hero_primary_cta_url' => $settings?->hero_primary_cta_url ?? '/gallery',
            'hero_secondary_cta_label' => $settings?->hero_secondary_cta_label ?? 'Lihat Agenda',
            'hero_secondary_cta_url' => $settings?->hero_secondary_cta_url ?? '/events',
        ],
    ]);
})->name('home');
Route::get('/gallery', function (\Illuminate\Http\Request $request) {
    $settings = HomePageSetting::singleton();
    $selectedCategory = $request->string('category')->toString();

    $categories = MediaCategory::query()
        ->whereHas('artworks', function ($query) {
            $query->where('status', 'published')->whereHas('artist');
        })
        ->orderBy('name')
        ->get(['id', 'name', 'slug'])
        ->map(fn ($category) => [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
        ]);

    $artworks = Artwork::with(['artist', 'artists', 'category'])
        ->where('status', 'published')
        ->whereHas('artist')
        ->when($selectedCategory !== '', function ($query) use ($selectedCategory) {
            $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $selectedCategory));
        })
        ->latest()
        ->paginate(12)
        ->withQueryString();

    $artworks->setCollection($artworks->getCollection()->map(fn($art) => [
            'id' => $art->id,
            'title' => $art->title,
            'slug' => $art->slug,
            'art_form' => $art->art_form,
            'artist_name' => $art->displayArtistNames(),
            'artists' => $art->displayArtists()->map(fn ($artist) => [
                'name' => trim($artist->first_name . ' ' . $artist->last_name),
                'slug' => $artist->slug,
            ])->values(),
            'medium' => $art->medium,
            'year' => $art->year_created,
            'category_name' => $art->category?->name,
            'category_slug' => $art->category?->slug,
            'image_url' => $art->getFirstMediaUrl('gallery'),
        ]));

    $spotlightArtwork = $settings->galleryPageSpotlightArtwork()->with(['artist', 'artists'])->first();
    $featuredArtwork = $spotlightArtwork
        && $spotlightArtwork->status === 'published'
        && ($selectedCategory === '' || $spotlightArtwork->category?->slug === $selectedCategory)
        ? [
            'id' => $spotlightArtwork->id,
            'title' => $spotlightArtwork->title,
            'slug' => $spotlightArtwork->slug,
            'artist_name' => $spotlightArtwork->displayArtistNames(),
            'artists' => $spotlightArtwork->displayArtists()->map(fn ($artist) => [
                'name' => trim($artist->first_name . ' ' . $artist->last_name),
                'slug' => $artist->slug,
            ])->values(),
            'medium' => $spotlightArtwork->medium,
            'year' => $spotlightArtwork->year_created,
            'image_url' => $spotlightArtwork->getFirstMediaUrl('gallery'),
        ]
        : $artworks->getCollection()->first();

    return Inertia::render('Public/Artworks/Index', [
        'artworks' => $artworks,
        'featuredArtwork' => $featuredArtwork,
        'categories' => $categories,
        'selectedCategory' => $selectedCategory,
        'pageSettings' => [
            'eyebrow' => $settings->gallery_page_eyebrow ?? 'Galeri',
            'title' => $settings->gallery_page_title ?? 'Koleksi karya yang ditata sebagai ruang jelajah visual dan pembacaan artistik.',
            'description' => $settings->gallery_page_description ?? 'Jelajahi karya berdasarkan medium, kategori, dan nama seniman dalam susunan yang rapi dan mudah dibaca.',
        ],
    ]);
})->name('public.gallery.index');

Route::get('/artworks/{slug}', function ($slug) {
    $artwork = Artwork::with(['artist', 'artists', 'category'])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->whereHas('artist')
        ->firstOrFail();

    $primaryArtist = $artwork->primaryArtist();

    $relatedArtworks = Artwork::with(['artist', 'artists'])
        ->where('status', 'published')
        ->where('id', '!=', $artwork->id)
        ->when($primaryArtist, function ($query) use ($primaryArtist) {
            $query->where(function ($artworkQuery) use ($primaryArtist) {
                $artworkQuery
                    ->where('artist_id', $primaryArtist->id)
                    ->orWhereHas('artists', fn ($artistQuery) => $artistQuery->where('artists.id', $primaryArtist->id));
            });
        })
        ->latest()
        ->take(3)
        ->get()
        ->map(fn ($item) => [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'art_form' => $item->art_form,
            'artist_name' => $item->displayArtistNames(),
            'artists' => $item->displayArtists()->map(fn ($artist) => [
                'name' => trim($artist->first_name . ' ' . $artist->last_name),
                'slug' => $artist->slug,
            ])->values(),
            'image_url' => $item->getFirstMediaUrl('gallery'),
            'year' => $item->year_created,
        ]);

    return Inertia::render('Public/Artworks/Show', [
        'artwork' => [
            'title' => $artwork->title,
            'slug' => $artwork->slug,
            'art_form' => $artwork->art_form,
            'art_form_label' => Artwork::ART_FORMS[$artwork->art_form] ?? 'Karya Seni',
            'artist_name' => $artwork->displayArtistNames(),
            'artists' => $artwork->displayArtists()->map(fn ($artist) => [
                'name' => trim($artist->first_name . ' ' . $artist->last_name),
                'slug' => $artist->slug,
            ])->values(),
            'medium' => $artwork->medium,
            'dimensions' => $artwork->dimensions,
            'performance_duration' => $artwork->performance_duration,
            'year' => $artwork->year_created,
            'excerpt' => $artwork->excerpt,
            'description' => $artwork->description,
            'text_content' => $artwork->text_content,
            'category' => $artwork->category->name ?? null,
            'image_url' => $artwork->getFirstMediaUrl('gallery'),
            'image_urls' => $artwork->getMedia('gallery')->sortBy('order_column')->map(fn ($media) => $media->getUrl())->values(),
            'video_url' => $artwork->video_url,
            'audio_url' => $artwork->audio_url,
            'external_embed_url' => $artwork->external_embed_url,
        ],
        'relatedArtworks' => $relatedArtworks,
    ]);
})->name('public.artworks.show');
Route::get('/artists', function () {
    $settings = HomePageSetting::singleton();

    $spotlightArtist = $settings->artistsPageSpotlightArtist()->first();
    $featuredArtist = $spotlightArtist && $spotlightArtist->status === 'published'
        ? $spotlightArtist
        : Artist::where('status', 'published')->latest()->first();

    $artists = Artist::where('status', 'published')
        ->latest()
        ->get()
        ->map(fn($artist) => [
            'id' => $artist->id,
            'name' => $artist->first_name . ' ' . $artist->last_name,
            'slug' => $artist->slug,
            'biography' => str()->limit($artist->biography, 150),
            'profile_picture_url' => $artist->getFirstMediaUrl('profile_picture'),
        ]);

    return Inertia::render('Public/Artists/Index', [
        'artists' => $artists,
        'featuredArtist' => $featuredArtist ? [
            'name' => trim($featuredArtist->first_name . ' ' . $featuredArtist->last_name),
            'slug' => $featuredArtist->slug,
            'biography' => str()->limit(strip_tags($featuredArtist->biography), 220),
            'profile_picture_url' => $featuredArtist->getFirstMediaUrl('profile_picture'),
        ] : null,
        'pageSettings' => [
            'eyebrow' => $settings->artists_page_eyebrow ?? 'Daftar Seniman',
            'title' => $settings->artists_page_title ?? 'Para seniman yang membentuk arah visual, gagasan, dan identitas program seni ini.',
            'description' => $settings->artists_page_description ?? 'Telusuri profil seniman, pendekatan praktik, dan karya yang menjadi bagian dari lanskap artistik situs ini.',
        ],
    ]);
})->name('public.artists.index');

Route::get('/artists/{slug}', function ($slug) {
    $artist = \App\Models\Artist::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    $artworks = \App\Models\Artwork::with(['artist', 'artists'])
        ->where(function ($query) use ($artist) {
            $query
                ->where('artist_id', $artist->id)
                ->orWhereHas('artists', fn ($artistQuery) => $artistQuery->where('artists.id', $artist->id));
        })
        ->where('status', 'published')
        ->latest()
        ->get()
        ->map(fn($art) => [
            'id' => $art->id,
            'title' => $art->title,
            'slug' => $art->slug,
            'artist_name' => $art->displayArtistNames(),
            'medium' => $art->medium,
            'year' => $art->year_created,
            'image_url' => $art->getFirstMediaUrl('gallery'),
        ]);

    return Inertia::render('Public/Artists/Show', [
        'artist' => [
            'name' => $artist->first_name . ' ' . $artist->last_name,
            'biography' => $artist->biography,
            'philosophy' => $artist->philosophy,
            'instagram_url' => $artist->instagram_url,
            'website_url' => $artist->website_url,
            'profile_picture_url' => $artist->getFirstMediaUrl('profile_picture'),
            'cv_url' => $artist->getFirstMediaUrl('cv'),
        ],
        'artworks' => $artworks
    ]);
})->name('public.artists.show');

Route::get('/journal', function () {
    $settings = HomePageSetting::singleton();

    $featuredPost = Post::with('author', 'category')
        ->where('status', 'published')
        ->latest()
        ->first();

    $posts = Post::with('author', 'category')
        ->where('status', 'published')
        ->latest()
        ->paginate(9);

    $posts->setCollection($posts->getCollection()->map(fn($post) => [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'post_type' => $post->post_type,
            'author_name' => collect(explode(' ', $post->author->name))->first(),
            'category' => $post->category->name ?? null,
            'published_at' => ($post->published_at ?? $post->created_at)?->locale(app()->getLocale())->translatedFormat('d F Y'),
            'image_url' => $post->getFirstMediaUrl('featured_image'),
        ]));

    return Inertia::render('Public/Journal/Index', [
        'posts' => $posts,
        'featuredPost' => $featuredPost ? [
            'title' => $featuredPost->title,
            'slug' => $featuredPost->slug,
            'excerpt' => $featuredPost->excerpt,
            'image_url' => $featuredPost->getFirstMediaUrl('featured_image'),
            'published_at' => ($featuredPost->published_at ?? $featuredPost->created_at)?->locale(app()->getLocale())->translatedFormat('d F Y'),
            'category' => $featuredPost->category?->name,
            'author_name' => $featuredPost->author?->name,
        ] : null,
        'pageSettings' => [
            'eyebrow' => $settings->journal_page_eyebrow ?? 'Jurnal',
            'title' => $settings->journal_page_title ?? 'Tulisan, liputan, dan catatan yang memperluas pengalaman sebuah karya dan peristiwa seni.',
            'description' => $settings->journal_page_description ?? 'Halaman jurnal menampung artikel, berita, dan refleksi yang mendampingi program, karya, dan kegiatan yang telah berlangsung.',
        ],
    ]);
})->name('public.journal.index');

Route::get('/journal/{slug}', function ($slug) {
    $post = \App\Models\Post::with('author', 'category')
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return Inertia::render('Public/Journal/Show', [
        'post' => [
            'title' => $post->title,
            'content' => $post->content,
            'post_type' => $post->post_type,
            'author_name' => $post->author->name,
            'category' => $post->category->name ?? null,
            'published_at' => ($post->published_at ?? $post->created_at)?->locale(app()->getLocale())->translatedFormat('d F Y'),
            'image_url' => $post->getFirstMediaUrl('featured_image'),
            'image_urls' => $post->getMedia('featured_image')->sortBy('order_column')->map(fn ($media) => $media->getUrl())->values(),
        ]
    ]);
})->name('public.journal.show');

Route::get('/contact', function () {
    $settings = HomePageSetting::singleton();

    return Inertia::render('Public/Contact', [
        'contact' => [
            'eyebrow' => $settings->contact_eyebrow ?? 'Kunjungi & Terhubung',
            'title' => $settings->contact_title ?? 'Mari berbicara tentang pameran, kolaborasi, dan program kreatif berikutnya.',
            'description' => $settings->contact_description ?? 'Gunakan halaman ini untuk menghubungi studio, tim kuratorial, atau membuka percakapan awal mengenai kerja sama, pameran, dan kegiatan publik.',
            'email' => $settings->contact_email,
            'phone' => $settings->contact_phone,
            'whatsapp' => $settings->contact_whatsapp,
            'address' => $settings->contact_address,
            'hours' => $settings->contact_hours,
            'map_url' => $settings->contact_map_url,
            'primary_cta_label' => $settings->contact_primary_cta_label,
            'primary_cta_url' => $settings->contact_primary_cta_url,
        ],
    ]);
})->name('public.contact');

Route::get('/events', function () {
    $settings = HomePageSetting::singleton();

    $events = \App\Models\Event::with('recapPost')->where('status', 'published')
        ->where('end_date', '>=', now()->startOfDay())
        ->orderBy('start_date', 'asc')
        ->paginate(10);

    $events->setCollection($events->getCollection()->map(fn($event) => [
            'id' => $event->id,
            'title' => $event->title,
            'slug' => $event->slug,
            'event_type' => $event->event_type,
            'location_type' => $event->location_type,
            'start_date' => Carbon::parse($event->start_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'end_date' => Carbon::parse($event->end_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'event_time' => $event->event_time ? substr($event->event_time, 0, 5) : null,
            'venue' => $event->venue,
            'address' => $event->address,
            'map_url' => $event->map_url,
            'capacity' => $event->capacity,
            'remaining_slots' => $event->remainingSlots(),
            'is_full' => $event->isFull(),
            'registration_closed' => ($event->registration_deadline && now()->gt($event->registration_deadline)) || $event->isFull(),
            'is_paid' => (bool) $event->is_paid,
            'price' => $event->price,
            'currency' => $event->currency,
            'description' => str()->limit(strip_tags($event->description), 120),
            'image_url' => $event->getFirstMediaUrl('featured_image'),
        ]));

    $pastEvents = \App\Models\Event::with('recapPost')
        ->where('status', 'published')
        ->where('end_date', '<', now()->startOfDay())
        ->latest('end_date')
        ->take(6)
        ->get()
        ->map(fn ($event) => [
            'id' => $event->id,
            'slug' => $event->slug,
            'title' => $event->title,
            'event_type' => $event->event_type,
            'location_type' => $event->location_type,
            'start_date' => Carbon::parse($event->start_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'end_date' => Carbon::parse($event->end_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'event_time' => $event->event_time ? substr($event->event_time, 0, 5) : null,
            'venue' => $event->venue,
            'description' => str()->limit(strip_tags($event->description), 140),
            'image_url' => $event->getFirstMediaUrl('featured_image'),
            'recap_post' => $event->recapPost ? [
                'title' => $event->recapPost->title,
                'slug' => $event->recapPost->slug,
            ] : null,
        ]);

    $highlightEventModel = $settings->eventsPageHighlightEvent()->first();
    $featuredEvent = $highlightEventModel && $highlightEventModel->status === 'published' && Carbon::parse($highlightEventModel->end_date)->gte(now()->startOfDay())
        ? [
            'id' => $highlightEventModel->id,
            'title' => $highlightEventModel->title,
            'slug' => $highlightEventModel->slug,
            'event_type' => $highlightEventModel->event_type,
            'location_type' => $highlightEventModel->location_type,
            'start_date' => Carbon::parse($highlightEventModel->start_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'end_date' => Carbon::parse($highlightEventModel->end_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'event_time' => $highlightEventModel->event_time ? substr($highlightEventModel->event_time, 0, 5) : null,
            'venue' => $highlightEventModel->venue,
            'description' => str()->limit(strip_tags($highlightEventModel->description), 180),
            'is_paid' => (bool) $highlightEventModel->is_paid,
            'price' => $highlightEventModel->price,
            'currency' => $highlightEventModel->currency,
            'capacity' => $highlightEventModel->capacity,
            'remaining_slots' => $highlightEventModel->remainingSlots(),
            'registration_closed' => ($highlightEventModel->registration_deadline && now()->gt($highlightEventModel->registration_deadline)) || $highlightEventModel->isFull(),
            'image_url' => $highlightEventModel->getFirstMediaUrl('featured_image'),
        ]
        : $events->getCollection()->first();

    return Inertia::render('Public/Events/Index', [
        'events' => $events,
        'pastEvents' => $pastEvents,
        'featuredEvent' => $featuredEvent,
        'pageSettings' => [
            'eyebrow' => $settings->events_page_eyebrow ?? 'Agenda',
            'title' => $settings->events_page_title ?? 'Agenda pameran, lokakarya, diskusi, dan kegiatan seni yang terbuka untuk publik.',
            'description' => $settings->events_page_description ?? 'Temukan agenda mendatang, arsip kegiatan, dan informasi pendaftaran dalam satu halaman yang tertata.',
        ],
    ]);
})->name('public.events.index');

Route::get('/events/{slug}', function ($slug) {
    $event = \App\Models\Event::with('recapPost')->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return Inertia::render('Public/Events/Show', [
        'event' => [
            'id' => $event->id,
            'slug' => $event->slug,
            'title' => $event->title,
            'event_type' => $event->event_type,
            'location_type' => $event->location_type,
            'start_date' => Carbon::parse($event->start_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'end_date' => Carbon::parse($event->end_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'event_time' => $event->event_time ? substr($event->event_time, 0, 5) : null,
            'venue' => $event->venue,
            'address' => $event->address,
            'map_url' => $event->map_url,
            'capacity' => $event->capacity,
            'remaining_slots' => $event->remainingSlots(),
            'is_full' => $event->isFull(),
            'is_paid' => (bool) $event->is_paid,
            'price' => $event->price,
            'currency' => $event->currency,
            'payment_instructions' => $event->payment_instructions,
            'payment_destination' => $event->payment_destination,
            'registration_deadline' => $event->registration_deadline ? Carbon::parse($event->registration_deadline)->locale(app()->getLocale())->translatedFormat('d F Y H:i') : null,
            'description' => str()->limit(strip_tags($event->description), 180),
            'content' => $event->description,
            'image_url' => $event->getFirstMediaUrl('featured_image'),
            'has_ended' => Carbon::parse($event->end_date)->lt(now()->startOfDay()),
            'recap_post' => $event->recapPost ? [
                'title' => $event->recapPost->title,
                'slug' => $event->recapPost->slug,
            ] : null,
        ]
    ]);
})->name('public.events.show');

Route::get('/events/{slug}/register', function ($slug) {
    $event = \App\Models\Event::where('slug', $slug)
        ->where('status', 'published')
        ->where('end_date', '>=', now()->startOfDay())
        ->firstOrFail();

    abort_if($event->registration_deadline && now()->gt($event->registration_deadline), 404);
    abort_if($event->isFull(), 404);

    return Inertia::render('Public/Events/Register', [
        'event' => [
            'id' => $event->id,
            'slug' => $event->slug,
            'title' => $event->title,
            'start_date' => Carbon::parse($event->start_date)->locale(app()->getLocale())->translatedFormat('d F Y'),
            'event_time' => $event->event_time ? substr($event->event_time, 0, 5) : null,
            'venue' => $event->venue,
            'is_paid' => (bool) $event->is_paid,
            'price' => $event->price,
            'currency' => $event->currency,
            'capacity' => $event->capacity,
            'remaining_slots' => $event->remainingSlots(),
            'payment_instructions' => $event->payment_instructions,
            'payment_destination' => $event->payment_destination,
            'registration_deadline' => $event->registration_deadline ? Carbon::parse($event->registration_deadline)->locale(app()->getLocale())->translatedFormat('d F Y H:i') : null,
        ]
    ]);
})->name('public.events.register');

Route::post('/events/{slug}/register', function (\Illuminate\Http\Request $request, $slug) {
    $event = \App\Models\Event::where('slug', $slug)->firstOrFail();

    abort_if($event->registration_deadline && now()->gt($event->registration_deadline), 403, 'Registrasi untuk event ini sudah ditutup.');
    abort_if($event->isFull(), 403, 'Kuota event ini sudah penuh.');

    $validated = $request->validate([
        'visitor_name' => 'required|string|max:255',
        'visitor_email' => 'required|email|max:255',
        'visitor_phone' => 'nullable|string|max:20',
        'payment_proof' => [$event->is_paid ? 'required' : 'nullable', 'image', 'max:5120'],
        'notes' => 'nullable|string|max:1000',
    ]);

    $paymentProofPath = null;
    if ($request->hasFile('payment_proof')) {
        $disk = config('filesystems.default');
        $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', $disk);
    }

    $registration = \App\Models\EventRegistration::create([
        'event_id' => $event->id,
        'visitor_name' => $validated['visitor_name'],
        'visitor_email' => $validated['visitor_email'],
        'visitor_phone' => $validated['visitor_phone'],
        'payment_proof_path' => $paymentProofPath,
        'notes' => $validated['notes'],
        'status' => 'pending',
        'payment_status' => $event->is_paid ? 'pending_review' : 'verified',
    ]);

    if ($paymentProofPath) {
        app(WhatsAppGatewayService::class)->notifyAdminPaymentUploaded($registration->load('event'));
    }

    return redirect()->back();
})->name('public.events.register.store');

// Admin Auth
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthenticatedSessionController::class, 'store']);
});

// Admin CMS (Dark Mode Dashboard)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/homepage', [\App\Http\Controllers\HomePageSettingController::class, 'edit'])->name('homepage.edit');
    Route::put('/homepage', [\App\Http\Controllers\HomePageSettingController::class, 'update'])->name('homepage.update');
    Route::get('/gallery-page', [\App\Http\Controllers\GalleryPageSettingController::class, 'edit'])->name('gallery-page.edit');
    Route::put('/gallery-page', [\App\Http\Controllers\GalleryPageSettingController::class, 'update'])->name('gallery-page.update');
    Route::get('/artist-page', [\App\Http\Controllers\ArtistPageSettingController::class, 'edit'])->name('artist-page.edit');
    Route::put('/artist-page', [\App\Http\Controllers\ArtistPageSettingController::class, 'update'])->name('artist-page.update');
    Route::get('/event-page', [\App\Http\Controllers\EventPageSettingController::class, 'edit'])->name('event-page.edit');
    Route::put('/event-page', [\App\Http\Controllers\EventPageSettingController::class, 'update'])->name('event-page.update');
    Route::get('/journal-page', [\App\Http\Controllers\JournalPageSettingController::class, 'edit'])->name('journal-page.edit');
    Route::put('/journal-page', [\App\Http\Controllers\JournalPageSettingController::class, 'update'])->name('journal-page.update');

    Route::delete('/artworks/{artwork}/images/{media}', [\App\Http\Controllers\ArtworkController::class, 'destroyImage'])->name('artworks.images.destroy');
    Route::post('/artworks/{artwork}/images/reorder', [\App\Http\Controllers\ArtworkController::class, 'reorderImages'])->name('artworks.images.reorder');
    Route::delete('/posts/{post}/images/{media}', [\App\Http\Controllers\PostController::class, 'destroyImage'])->name('posts.images.destroy');
    Route::post('/posts/{post}/images/reorder', [\App\Http\Controllers\PostController::class, 'reorderImages'])->name('posts.images.reorder');

    Route::resource('artists', \App\Http\Controllers\ArtistController::class);
    Route::resource('artworks', \App\Http\Controllers\ArtworkController::class);
    Route::resource('posts', \App\Http\Controllers\PostController::class);
    Route::resource('events', \App\Http\Controllers\EventController::class);
    Route::resource('event-registrations', \App\Http\Controllers\EventRegistrationController::class);
});
