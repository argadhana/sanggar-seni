<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::latest('start_date')
            ->paginate(15)
            ->through(fn($event) => [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'event_type' => $event->event_type,
                'status' => $event->status,
                'start_date' => $event->start_date->format('M d, Y'),
                'end_date' => $event->end_date->format('M d, Y'),
                'event_time' => $event->event_time ? substr($event->event_time, 0, 5) : null,
                'location_type' => $event->location_type,
                'venue' => $event->venue,
                'is_paid' => (bool) $event->is_paid,
                'price' => $event->price,
                'currency' => $event->currency,
                'registration_deadline' => $event->registration_deadline
                    ? Carbon::parse($event->registration_deadline)->format('M d, Y H:i')
                    : null,
                'capacity' => $event->capacity,
                'remaining_slots' => $event->remainingSlots(),
                'registrations_count' => $event->registrations()->count(),
                'payment_pending_count' => $event->registrations()->whereIn('payment_status', ['awaiting_payment', 'pending_review'])->count(),
                'preview_url' => $event->status === 'published' ? route('public.events.show', $event->slug) : null,
            ]);

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
            'stats' => [
                'total' => Event::count(),
                'published' => Event::where('status', 'published')->count(),
                'paid' => Event::where('is_paid', true)->count(),
                'open_registration' => Event::where('status', 'published')
                    ->where('end_date', '>=', now()->startOfDay())
                    ->where(fn($query) => $query->whereNull('registration_deadline')->orWhere('registration_deadline', '>=', now()))
                    ->count(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Events/Create', [
            'eventTypes' => ['Pameran Tunggal', 'Pameran Bersama', 'Workshop', 'Diskusi'],
            'locationTypes' => ['Fisik', 'Virtual'],
            'publishedPosts' => Post::query()
                ->where('status', 'published')
                ->latest()
                ->get(['id', 'title', 'slug'])
                ->map(fn ($post) => [
                    'id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                ]),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:events',
            'event_type' => 'required|in:Pameran Tunggal,Pameran Bersama,Workshop,Diskusi',
            'location_type' => 'required|in:Fisik,Virtual',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'event_time' => 'nullable|date_format:H:i',
            'venue' => 'required|string|max:255',
            'address' => 'nullable|string',
            'map_url' => 'nullable|url',
            'description' => 'required|string',
            'is_paid' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'payment_instructions' => 'nullable|string',
            'payment_destination' => 'nullable|string|max:255',
            'registration_deadline' => 'nullable|date',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'recap_post_id' => 'nullable|exists:posts,id',
            'featured_image' => 'nullable|image|max:5120',
        ]);

        $eventData = collect($validated)->except(['featured_image'])->toArray();
        $eventData['price'] = $validated['is_paid'] ? ($validated['price'] ?? 0) : null;
        $eventData['payment_instructions'] = $validated['is_paid'] ? ($validated['payment_instructions'] ?? null) : null;
        $eventData['payment_destination'] = $validated['is_paid'] ? ($validated['payment_destination'] ?? null) : null;
        $event = Event::create($eventData);

        if ($request->hasFile('featured_image')) {
            $event->addMediaFromRequest('featured_image')->toMediaCollection('featured_image');
        }

        return redirect()->route('admin.events.index')->with('message', 'Event created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return Inertia::render('Admin/Events/Show', [
            'event' => [
                ...$event->toArray(),
                'event_time' => $event->event_time ? substr($event->event_time, 0, 5) : null,
                'featured_image_url' => $event->getFirstMediaUrl('featured_image'),
                'registrations_count' => $event->registrations()->count(),
                'capacity' => $event->capacity,
                'remaining_slots' => $event->remainingSlots(),
                'is_full' => $event->isFull(),
                'registrations' => $event->registrations()->latest()->get()->map(fn($reg) => [
                    'id' => $reg->id,
                    'visitor_name' => $reg->visitor_name,
                    'visitor_email' => $reg->visitor_email,
                    'visitor_phone' => $reg->visitor_phone,
                    'status' => $reg->status,
                    'payment_status' => $reg->payment_status,
                    'payment_proof_url' => $reg->payment_proof_path ? asset('storage/' . $reg->payment_proof_path) : null,
                    'notes' => $reg->notes,
                    'created_at' => $reg->created_at->format('M d, Y H:i'),
                ]),
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return Inertia::render('Admin/Events/Edit', [
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'event_type' => $event->event_type,
                'location_type' => $event->location_type,
                'start_date' => \Carbon\Carbon::parse($event->start_date)->format('Y-m-d'),
                'end_date' => \Carbon\Carbon::parse($event->end_date)->format('Y-m-d'),
                'event_time' => $event->event_time ? substr($event->event_time, 0, 5) : '',
                'venue' => $event->venue,
                'address' => $event->address,
                'map_url' => $event->map_url,
                'description' => $event->description,
                'is_paid' => (bool) $event->is_paid,
                'price' => $event->price,
                'currency' => $event->currency,
                'payment_instructions' => $event->payment_instructions,
                'payment_destination' => $event->payment_destination,
                'registration_deadline' => optional($event->registration_deadline)->format('Y-m-d\\TH:i'),
                'capacity' => $event->capacity,
                'status' => $event->status,
                'meta_title' => $event->meta_title,
                'meta_description' => $event->meta_description,
                'recap_post_id' => $event->recap_post_id,
                'featured_image_url' => $event->getFirstMediaUrl('featured_image'),
            ],
            'eventTypes' => ['Pameran Tunggal', 'Pameran Bersama', 'Workshop', 'Diskusi'],
            'locationTypes' => ['Fisik', 'Virtual'],
            'publishedPosts' => Post::query()
                ->where('status', 'published')
                ->latest()
                ->get(['id', 'title', 'slug'])
                ->map(fn ($post) => [
                    'id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                ]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:events,slug,' . $event->id,
            'event_type' => 'required|in:Pameran Tunggal,Pameran Bersama,Workshop,Diskusi',
            'location_type' => 'required|in:Fisik,Virtual',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'event_time' => 'nullable|date_format:H:i',
            'venue' => 'required|string|max:255',
            'address' => 'nullable|string',
            'map_url' => 'nullable|url',
            'description' => 'required|string',
            'is_paid' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'payment_instructions' => 'nullable|string',
            'payment_destination' => 'nullable|string|max:255',
            'registration_deadline' => 'nullable|date',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'recap_post_id' => 'nullable|exists:posts,id',
            'featured_image' => 'nullable|image|max:5120',
            'delete_featured_image' => 'nullable|boolean',
        ]);

        $eventData = collect($validated)->except(['featured_image', 'delete_featured_image'])->toArray();
        $eventData['price'] = $validated['is_paid'] ? ($validated['price'] ?? 0) : null;
        $eventData['payment_instructions'] = $validated['is_paid'] ? ($validated['payment_instructions'] ?? null) : null;
        $eventData['payment_destination'] = $validated['is_paid'] ? ($validated['payment_destination'] ?? null) : null;
        $event->update($eventData);

        if ($request->boolean('delete_featured_image')) {
            $event->clearMediaCollection('featured_image');
        } elseif ($request->hasFile('featured_image')) {
            $event->clearMediaCollection('featured_image');
            $event->addMediaFromRequest('featured_image')->toMediaCollection('featured_image');
        }

        return redirect()->route('admin.events.index')->with('message', 'Event updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('message', 'Event deleted successfully.');
    }
}
