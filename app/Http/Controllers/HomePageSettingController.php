<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Event;
use App\Models\HomePageSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomePageSettingController extends Controller
{
    public function edit()
    {
        $settings = HomePageSetting::singleton();

        return Inertia::render('Admin/Homepage/Edit', [
            'settings' => $settings,
            'artworks' => Artwork::query()
                ->with('artist')
                ->orderByDesc('created_at')
                ->get()
                ->map(fn ($artwork) => [
                    'id' => $artwork->id,
                    'label' => trim($artwork->title . ' - ' . ($artwork->artist?->first_name ?? '') . ' ' . ($artwork->artist?->last_name ?? '')),
                    'status' => $artwork->status,
                ]),
            'artists' => Artist::query()
                ->orderBy('first_name')
                ->get()
                ->map(fn ($artist) => [
                    'id' => $artist->id,
                    'label' => trim($artist->first_name . ' ' . $artist->last_name),
                    'status' => $artist->status,
                ]),
            'events' => Event::query()
                ->orderByDesc('start_date')
                ->get()
                ->map(fn ($event) => [
                    'id' => $event->id,
                    'label' => $event->title,
                    'status' => $event->status,
                ]),
        ]);
    }

    public function update(Request $request)
    {
        $settings = HomePageSetting::singleton();

        $validated = $request->validate([
            'site_name' => 'required|string|max:80',
            'site_tagline' => 'nullable|string|max:120',
            'contact_eyebrow' => 'nullable|string|max:80',
            'contact_title' => 'required|string|max:255',
            'contact_description' => 'required|string|max:800',
            'contact_email' => 'nullable|email|max:120',
            'contact_phone' => 'nullable|string|max:60',
            'contact_whatsapp' => 'nullable|string|max:60',
            'contact_address' => 'nullable|string|max:255',
            'contact_hours' => 'nullable|string|max:120',
            'contact_map_url' => 'nullable|url|max:255',
            'contact_primary_cta_label' => 'nullable|string|max:40',
            'contact_primary_cta_url' => 'nullable|string|max:255',
            'hero_eyebrow' => 'nullable|string|max:80',
            'hero_title' => 'required|string|max:255',
            'hero_description' => 'required|string|max:600',
            'hero_primary_cta_label' => 'required|string|max:40',
            'hero_primary_cta_url' => 'required|string|max:255',
            'hero_secondary_cta_label' => 'nullable|string|max:40',
            'hero_secondary_cta_url' => 'nullable|string|max:255',
            'spotlight_artwork_id' => 'nullable|exists:artworks,id',
            'motion_artwork_id' => 'nullable|exists:artworks,id',
            'highlight_artist_id' => 'nullable|exists:artists,id',
            'highlight_event_id' => 'nullable|exists:events,id',
        ]);

        $settings->update($validated);

        return redirect()->route('admin.homepage.edit')->with('message', 'Pengaturan beranda berhasil diperbarui.');
    }
}
