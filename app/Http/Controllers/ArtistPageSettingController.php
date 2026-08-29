<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\HomePageSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ArtistPageSettingController extends Controller
{
    public function edit()
    {
        $settings = HomePageSetting::singleton();

        return Inertia::render('Admin/ArtistPage/Edit', [
            'settings' => $settings,
            'artists' => Artist::query()
                ->orderBy('first_name')
                ->get()
                ->map(fn ($artist) => [
                    'id' => $artist->id,
                    'label' => trim($artist->first_name . ' ' . $artist->last_name),
                    'status' => $artist->status,
                ]),
        ]);
    }

    public function update(Request $request)
    {
        $settings = HomePageSetting::singleton();

        $validated = $request->validate([
            'artists_page_eyebrow' => 'nullable|string|max:80',
            'artists_page_title' => 'required|string|max:255',
            'artists_page_description' => 'required|string|max:800',
            'artists_page_spotlight_artist_id' => 'nullable|exists:artists,id',
        ]);

        $settings->update($validated);

        return redirect()->route('admin.artist-page.edit')->with('message', 'Pengaturan halaman seniman berhasil diperbarui.');
    }
}
