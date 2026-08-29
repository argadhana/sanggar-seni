<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HomePageSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventPageSettingController extends Controller
{
    public function edit()
    {
        $settings = HomePageSetting::singleton();

        $events = Event::query()
            ->select('id', 'title', 'status')
            ->latest('start_date')
            ->get()
            ->map(fn ($event) => [
                'id' => $event->id,
                'label' => $event->title,
                'status' => $event->status,
            ]);

        return Inertia::render('Admin/EventPage/Edit', [
            'settings' => [
                'events_page_eyebrow' => $settings->events_page_eyebrow,
                'events_page_title' => $settings->events_page_title,
                'events_page_description' => $settings->events_page_description,
                'events_page_highlight_event_id' => $settings->events_page_highlight_event_id,
            ],
            'events' => $events,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'events_page_eyebrow' => ['nullable', 'string', 'max:100'],
            'events_page_title' => ['nullable', 'string', 'max:255'],
            'events_page_description' => ['nullable', 'string'],
            'events_page_highlight_event_id' => ['nullable', 'exists:events,id'],
        ]);

        HomePageSetting::singleton()->update($validated);

        return redirect()->route('admin.event-page.edit')->with('message', 'Pengaturan halaman agenda berhasil diperbarui.');
    }
}
