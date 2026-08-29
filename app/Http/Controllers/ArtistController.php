<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArtistRequest;
use App\Http\Requests\UpdateArtistRequest;
use App\Models\Artist;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ArtistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artists = Artist::latest()->paginate(10)->through(function ($artist) {
            return [
                'id' => $artist->id,
                'first_name' => $artist->first_name,
                'last_name' => $artist->last_name,
                'slug' => $artist->slug,
                'profile_picture_url' => $artist->getFirstMediaUrl('profile_picture') ?: null,
                'status' => $artist->status,
                'preview_url' => $artist->status === 'published' ? route('public.artists.show', $artist->slug) : null,
            ];
        });

        return Inertia::render('Admin/Artists/Index', [
            'artists' => $artists,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Artists/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:artists',
            'biography' => 'nullable|string',
            'philosophy' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|url',
            'website_url' => 'nullable|url',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'profile_picture' => 'nullable|image|max:5120',
            'cv' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $artistData = collect($validated)->except(['profile_picture', 'cv'])->toArray();
        $artist = Artist::create($artistData);

        if ($request->hasFile('profile_picture')) {
            $artist->addMediaFromRequest('profile_picture')->toMediaCollection('profile_picture');
        }

        if ($request->hasFile('cv')) {
            $artist->addMediaFromRequest('cv')->toMediaCollection('cv');
        }

        return redirect()->route('admin.artists.index')->with('message', 'Artist created successfully.');
    }

    public function show(Artist $artist)
    {
        return Inertia::render('Admin/Artists/Show', [
            'artist' => $artist,
        ]);
    }

    public function edit(Artist $artist)
    {
        return Inertia::render('Admin/Artists/Edit', [
            'artist' => [
                'id' => $artist->id,
                'first_name' => $artist->first_name,
                'last_name' => $artist->last_name,
                'slug' => $artist->slug,
                'biography' => $artist->biography,
                'philosophy' => $artist->philosophy,
                'instagram_url' => $artist->instagram_url,
                'website_url' => $artist->website_url,
                'status' => $artist->status,
                'meta_title' => $artist->meta_title,
                'meta_description' => $artist->meta_description,
                'profile_picture_url' => $artist->getFirstMediaUrl('profile_picture') ?: null,
                'cv_url' => $artist->getFirstMediaUrl('cv') ?: null,
            ],
        ]);
    }

    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:artists,slug,' . $artist->id,
            'biography' => 'nullable|string',
            'philosophy' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|url',
            'website_url' => 'nullable|url',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'profile_picture' => 'nullable|image|max:5120',
            'cv' => 'nullable|file|mimes:pdf|max:10240',
            'delete_profile_picture' => 'nullable|boolean',
            'delete_cv' => 'nullable|boolean',
        ]);

        $artistData = collect($validated)->except(['profile_picture', 'cv', 'delete_profile_picture', 'delete_cv'])->toArray();
        $artist->update($artistData);

        if ($request->boolean('delete_profile_picture')) {
            $artist->clearMediaCollection('profile_picture');
        } elseif ($request->hasFile('profile_picture')) {
            $artist->addMediaFromRequest('profile_picture')->toMediaCollection('profile_picture');
        }

        if ($request->boolean('delete_cv')) {
            $artist->clearMediaCollection('cv');
        } elseif ($request->hasFile('cv')) {
            $artist->addMediaFromRequest('cv')->toMediaCollection('cv');
        }

        return redirect()->route('admin.artists.index')->with('message', 'Artist updated successfully.');
    }

    public function destroy(Artist $artist)
    {
        $artist->delete();
        return redirect()->route('admin.artists.index')->with('message', 'Artist deleted successfully.');
    }
}
