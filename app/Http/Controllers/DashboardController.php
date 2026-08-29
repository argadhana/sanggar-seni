<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Post;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $artworksPublished = Artwork::where('status', 'published')->count();
        $artworksDraft = Artwork::where('status', 'draft')->count();
        $artistsPublished = Artist::where('status', 'published')->count();
        $artistsDraft = Artist::where('status', 'draft')->count();
        $postsPublished = Post::where('status', 'published')->count();
        $postsDraft = Post::where('status', 'draft')->count();

        $eventsPublished = Event::where('status', 'published')->count();
        $eventsDraft = Event::where('status', 'draft')->count();
        $eventsThisMonth = Event::where('start_date', '>=', now()->startOfMonth())
            ->where('start_date', '<=', now()->endOfMonth())
            ->count();
        $paidEvents = Event::where('is_paid', true)->count();
        $openRegistrationEvents = Event::where(function ($query) {
            $query->whereNull('registration_deadline')
                ->orWhere('registration_deadline', '>', now());
        })
            ->where('end_date', '>=', now()->startOfDay())
            ->count();

        $pendingRegistrations = EventRegistration::where('status', 'pending')->count();
        $confirmedRegistrations = EventRegistration::where('status', 'confirmed')->count();
        $attendedRegistrations = EventRegistration::where('status', 'attended')->count();
        $cancelledRegistrations = EventRegistration::where('status', 'cancelled')->count();
        $totalRegistrations = EventRegistration::count();
        $awaitingPayment = EventRegistration::where('payment_status', 'awaiting_payment')->count();
        $pendingPaymentReview = EventRegistration::where('payment_status', 'pending_review')->count();
        $paymentVerified = EventRegistration::where('payment_status', 'verified')->count();

        $recentRegistrations = EventRegistration::with('event')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn($reg) => [
                'id' => $reg->id,
                'event_id' => $reg->event->id ?? null,
                'visitor_name' => $reg->visitor_name,
                'notes' => $reg->notes,
                'event_title' => $reg->event->title ?? 'Unknown',
                'status' => $reg->status,
                'payment_status' => $reg->payment_status,
                'created_at' => $reg->created_at->diffForHumans(),
            ]);

        $upcomingEvents = Event::query()
            ->where('end_date', '>=', now()->startOfDay())
            ->orderBy('start_date')
            ->take(5)
            ->get()
            ->map(fn ($event) => [
                'id' => $event->id,
                'title' => $event->title,
                'start_date' => optional($event->start_date)->format('d M Y'),
                'venue' => $event->venue,
                'status' => $event->status,
                'is_paid' => (bool) $event->is_paid,
                'registrations_count' => $event->registrations()->count(),
            ]);

        $attentionItems = collect();

        if ($artworksDraft > 0) {
            $attentionItems->push([
                'title' => 'Draft karya masih menunggu publikasi',
                'description' => "{$artworksDraft} karya masih berstatus draft dan belum tampil di galeri publik.",
                'action_label' => 'Kelola Karya',
                'action_url' => route('admin.artworks.index'),
            ]);
        }

        if ($postsDraft > 0) {
            $attentionItems->push([
                'title' => 'Jurnal belum terbit',
                'description' => "{$postsDraft} artikel masih draft dan belum memperkuat sisi editorial situs.",
                'action_label' => 'Kelola Jurnal',
                'action_url' => route('admin.posts.index'),
            ]);
        }

        if ($pendingPaymentReview > 0 || $awaitingPayment > 0) {
            $attentionItems->push([
                'title' => 'Pembayaran event perlu tindak lanjut',
                'description' => ($pendingPaymentReview + $awaitingPayment) . ' registrasi masih menunggu bukti atau verifikasi pembayaran.',
                'action_label' => 'Cek Event',
                'action_url' => route('admin.events.index'),
            ]);
        }

        if ($eventsDraft > 0) {
            $attentionItems->push([
                'title' => 'Event draft belum dijadwalkan tayang',
                'description' => "{$eventsDraft} event masih draft dan belum muncul di halaman agenda publik.",
                'action_label' => 'Kelola Event',
                'action_url' => route('admin.events.index'),
            ]);
        }

        $quickLinks = [
            [
                'title' => 'Tambah Karya',
                'description' => 'Masukkan karya baru ke galeri publik.',
                'url' => route('admin.artworks.create'),
                'label' => 'Buka Form',
            ],
            [
                'title' => 'Tambah Event',
                'description' => 'Buat agenda baru dan atur registrasinya.',
                'url' => route('admin.events.create'),
                'label' => 'Buat Event',
            ],
            [
                'title' => 'Atur Beranda',
                'description' => 'Perbarui hero, spotlight, dan identitas situs.',
                'url' => route('admin.homepage.edit'),
                'label' => 'Kelola Beranda',
            ],
            [
                'title' => 'Halaman Agenda',
                'description' => 'Atur banner dan highlight event publik.',
                'url' => route('admin.event-page.edit'),
                'label' => 'Buka Pengaturan',
            ],
            [
                'title' => 'Halaman Jurnal',
                'description' => 'Atur header jurnal dan narasi editorial.',
                'url' => route('admin.journal-page.edit'),
                'label' => 'Kelola Jurnal',
            ],
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'artworks_published' => $artworksPublished,
                'artworks_draft' => $artworksDraft,
                'artists_published' => $artistsPublished,
                'artists_draft' => $artistsDraft,
                'posts_published' => $postsPublished,
                'posts_draft' => $postsDraft,
                'events_published' => $eventsPublished,
                'events_draft' => $eventsDraft,
                'events_this_month' => $eventsThisMonth,
                'paid_events' => $paidEvents,
                'open_registration_events' => $openRegistrationEvents,
                'total_registrations' => $totalRegistrations,
                'pending_registrations' => $pendingRegistrations,
                'confirmed_registrations' => $confirmedRegistrations,
                'attended_registrations' => $attendedRegistrations,
                'cancelled_registrations' => $cancelledRegistrations,
                'awaiting_payment' => $awaitingPayment,
                'pending_payment_review' => $pendingPaymentReview,
                'payment_verified' => $paymentVerified,
            ],
            'recent_registrations' => $recentRegistrations,
            'upcoming_events' => $upcomingEvents,
            'attention_items' => $attentionItems->values(),
            'quick_links' => $quickLinks,
        ]);
    }
}
