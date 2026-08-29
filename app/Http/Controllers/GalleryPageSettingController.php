<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\HomePageSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GalleryPageSettingController extends Controller
{
    public function edit()
    {
        $settings = HomePageSetting::singleton();

        $artworks = Artwork::query()
            ->select('id', 'title', 'status')
            ->latest()
            ->get()
            ->map(fn ($artwork) => [
                'id' => $artwork->id,
                'label' => $artwork->title,
                'status' => $artwork->status,
            ]);

        return Inertia::render('Admin/GalleryPage/Edit', [
            'settings' => [
                'gallery_page_eyebrow' => $settings->gallery_page_eyebrow,
                'gallery_page_title' => $settings->gallery_page_title,
                'gallery_page_description' => $settings->gallery_page_description,
                'gallery_page_spotlight_artwork_id' => $settings->gallery_page_spotlight_artwork_id,
            ],
            'artworks' => $artworks,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'gallery_page_eyebrow' => ['nullable', 'string', 'max:100'],
            'gallery_page_title' => ['nullable', 'string', 'max:255'],
            'gallery_page_description' => ['nullable', 'string'],
            'gallery_page_spotlight_artwork_id' => ['nullable', 'exists:artworks,id'],
        ]);

        HomePageSetting::singleton()->update($validated);

        return redirect()->route('admin.gallery-page.edit')->with('message', 'Pengaturan halaman galeri berhasil diperbarui.');
    }
}
