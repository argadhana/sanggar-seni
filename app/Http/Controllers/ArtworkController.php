<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Artist;
use App\Models\MediaCategory;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ArtworkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artworks = Artwork::with(['artist', 'artists', 'category'])
            ->latest()
            ->paginate(15)
            ->through(fn($artwork) => [
                'id' => $artwork->id,
                'title' => $artwork->title,
                'slug' => $artwork->slug,
                'art_form' => $artwork->art_form,
                'medium' => $artwork->medium,
                'status' => $artwork->status,
                'artist_name' => $artwork->displayArtistNames() ?: 'Unknown',
                'category_name' => $artwork->category ? $artwork->category->name : 'Uncategorized',
                'thumbnail_url' => $artwork->getFirstMediaUrl('gallery', 'thumb') ?: $artwork->getFirstMediaUrl('gallery'),
                'preview_url' => $artwork->status === 'published' ? route('public.artworks.show', $artwork->slug) : null,
            ]);

        return Inertia::render('Admin/Artworks/Index', [
            'artworks' => $artworks,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Artworks/Create', [
            'artists' => Artist::select('id', 'first_name', 'last_name')->orderBy('first_name')->get(),
            'categories' => MediaCategory::select('id', 'name')->orderBy('name')->get(),
            'events' => Event::select('id', 'title')->orderBy('title')->get(),
            'mediums' => ['Painting', 'Sculpture', 'Video Art', 'Photography', 'Installation', 'Ceramic', 'Mixed Media', 'Digital', 'Textile', 'Puisi Lisan', 'Keroncong', 'Pantomim', 'Teater', 'Tari Kontemporer'],
            'artForms' => Artwork::ART_FORMS,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:artworks',
            'art_form' => 'required|in:' . implode(',', array_keys(Artwork::ART_FORMS)),
            'video_url' => 'nullable|url',
            'audio_url' => 'nullable|url',
            'external_embed_url' => 'nullable|url',
            'medium' => 'required|string|max:120',
            'description' => 'nullable|string',
            'excerpt' => 'nullable|string|max:255',
            'text_content' => 'nullable|string',
            'year_created' => 'nullable|integer',
            'dimensions' => 'nullable|string|max:255',
            'performance_duration' => 'nullable|string|max:60',
            'alt_text' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'artist_id' => 'nullable|exists:artists,id',
            'artist_ids' => 'nullable|array',
            'artist_ids.*' => 'exists:artists,id',
            'category_id' => 'nullable|exists:media_categories,id',
            'new_category_name' => 'nullable|string|max:120',
            'event_id' => 'nullable|exists:events,id',
            'images' => 'nullable|array',
            'images.*' => 'image|max:10240',
        ]);

        $artworkData = collect($validated)->except(['images'])->toArray();
        $artistIds = $this->resolveArtistIds($validated);
        $artworkData['artist_id'] = $artistIds[0] ?? null;
        $artworkData['category_id'] = $this->resolveCategoryId($validated);
        unset($artworkData['new_category_name'], $artworkData['artist_ids']);
        $artwork = Artwork::create($artworkData);
        $artwork->artists()->sync($artistIds);

        foreach ($request->file('images', []) as $image) {
            $artwork->addMedia($image)->toMediaCollection('gallery');
        }

        return redirect()->route('admin.artworks.index')->with('message', 'Artwork created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Artwork $artwork)
    {
        $artwork->load(['artist', 'artists', 'category', 'event']);
        return Inertia::render('Admin/Artworks/Show', [
            'artwork' => [
                ...$artwork->toArray(),
                'artist_name' => $artwork->displayArtistNames(),
                'artists' => $artwork->displayArtists()->map(fn ($artist) => [
                    'id' => $artist->id,
                    'name' => trim($artist->first_name . ' ' . $artist->last_name),
                    'slug' => $artist->slug,
                ])->values(),
                'image_url' => $artwork->getFirstMediaUrl('gallery'),
                'image_urls' => $artwork->getMedia('gallery')->sortBy('order_column')->map(fn ($media) => $media->getUrl())->values(),
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Artwork $artwork)
    {
        $artwork->load(['artist', 'artists']);

        return Inertia::render('Admin/Artworks/Edit', [
            'artwork' => [
                'id' => $artwork->id,
                'title' => $artwork->title,
                'slug' => $artwork->slug,
                'art_form' => $artwork->art_form,
                'video_url' => $artwork->video_url,
                'audio_url' => $artwork->audio_url,
                'external_embed_url' => $artwork->external_embed_url,
                'medium' => $artwork->medium,
                'description' => $artwork->description,
                'excerpt' => $artwork->excerpt,
                'text_content' => $artwork->text_content,
                'year_created' => $artwork->year_created,
                'dimensions' => $artwork->dimensions,
                'performance_duration' => $artwork->performance_duration,
                'alt_text' => $artwork->alt_text,
                'status' => $artwork->status,
                'artist_id' => $artwork->artist_id,
                'artist_ids' => $artwork->artists->pluck('id')->reject(fn ($id) => (int) $id === (int) $artwork->artist_id)->values(),
                'category_id' => $artwork->category_id,
                'event_id' => $artwork->event_id,
                'new_category_name' => null,
                'image_url' => $artwork->getFirstMediaUrl('gallery'),
                'images' => $artwork->getMedia('gallery')
                    ->sortBy('order_column')
                    ->map(fn ($media) => [
                        'id' => $media->id,
                        'url' => $media->getUrl(),
                    ])
                    ->values(),
            ],
            'artists' => Artist::select('id', 'first_name', 'last_name')->orderBy('first_name')->get(),
            'categories' => MediaCategory::select('id', 'name')->orderBy('name')->get(),
            'events' => Event::select('id', 'title')->orderBy('title')->get(),
            'mediums' => ['Painting', 'Sculpture', 'Video Art', 'Photography', 'Installation', 'Ceramic', 'Mixed Media', 'Digital', 'Textile', 'Puisi Lisan', 'Keroncong', 'Pantomim', 'Teater', 'Tari Kontemporer'],
            'artForms' => Artwork::ART_FORMS,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Artwork $artwork)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:artworks,slug,' . $artwork->id,
            'art_form' => 'required|in:' . implode(',', array_keys(Artwork::ART_FORMS)),
            'video_url' => 'nullable|url',
            'audio_url' => 'nullable|url',
            'external_embed_url' => 'nullable|url',
            'medium' => 'required|string|max:120',
            'description' => 'nullable|string',
            'excerpt' => 'nullable|string|max:255',
            'text_content' => 'nullable|string',
            'year_created' => 'nullable|integer',
            'dimensions' => 'nullable|string|max:255',
            'performance_duration' => 'nullable|string|max:60',
            'alt_text' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'artist_id' => 'nullable|exists:artists,id',
            'artist_ids' => 'nullable|array',
            'artist_ids.*' => 'exists:artists,id',
            'category_id' => 'nullable|exists:media_categories,id',
            'new_category_name' => 'nullable|string|max:120',
            'event_id' => 'nullable|exists:events,id',
            'images' => 'nullable|array',
            'images.*' => 'image|max:10240',
            'delete_existing_images' => 'nullable|boolean',
        ]);

        $artworkData = collect($validated)->except(['images', 'delete_existing_images'])->toArray();
        $artistIds = $this->resolveArtistIds($validated);
        $artworkData['artist_id'] = $artistIds[0] ?? null;
        $artworkData['category_id'] = $this->resolveCategoryId($validated);
        unset($artworkData['new_category_name'], $artworkData['artist_ids']);
        $artwork->update($artworkData);
        $artwork->artists()->sync($artistIds);

        if ($request->boolean('delete_existing_images')) {
            $artwork->clearMediaCollection('gallery');
        }

        foreach ($request->file('images', []) as $image) {
            $artwork->addMedia($image)->toMediaCollection('gallery');
        }

        return redirect()->route('admin.artworks.index')->with('message', 'Artwork updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Artwork $artwork)
    {
        $artwork->delete();
        return redirect()->route('admin.artworks.index')->with('message', 'Artwork deleted successfully.');
    }

    public function destroyImage(Artwork $artwork, Media $media)
    {
        abort_unless(
            $media->model_type === $artwork::class
            && (int) $media->model_id === (int) $artwork->id
            && $media->collection_name === 'gallery',
            404
        );

        $media->delete();

        return back()->with('message', 'Gambar karya berhasil dihapus.');
    }

    public function reorderImages(Request $request, Artwork $artwork)
    {
        $validated = $request->validate([
            'image_ids' => ['required', 'array', 'min:1'],
            'image_ids.*' => ['integer'],
        ]);

        $media = $artwork->getMedia('gallery');
        $ownedIds = $media->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $requestedIds = collect($validated['image_ids'])->map(fn ($id) => (int) $id)->values()->all();

        abort_unless($ownedIds === $requestedIds || $ownedIds === collect($requestedIds)->sort()->values()->all(), 422);

        Media::setNewOrder($requestedIds);

        return back()->with('message', 'Urutan gambar karya berhasil diperbarui.');
    }

    private function resolveCategoryId(array $validated): ?int
    {
        $newCategoryName = trim($validated['new_category_name'] ?? '');

        if ($newCategoryName !== '') {
            $category = MediaCategory::firstOrCreate(
                ['slug' => Str::slug($newCategoryName)],
                ['name' => $newCategoryName]
            );

            return $category->id;
        }

        return $validated['category_id'] ?? null;
    }

    private function resolveArtistIds(array $validated): array
    {
        return collect([$validated['artist_id'] ?? null])
            ->merge($validated['artist_ids'] ?? [])
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }
}
