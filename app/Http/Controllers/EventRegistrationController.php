<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppGatewayService;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,attended,cancelled',
            'payment_status' => 'required|in:awaiting_payment,pending_review,verified,rejected',
        ]);

        $registration = \App\Models\EventRegistration::findOrFail($id);
        $registration->load('event');

        $event = $registration->event;
        $currentlyUsesSlot = $event && (
            ($event->is_paid && $registration->payment_status === 'verified') ||
            (!$event->is_paid && in_array($registration->status, ['confirmed', 'attended'], true))
        );

        $willUseSlot = $event && (
            ($event->is_paid && $validated['payment_status'] === 'verified') ||
            (!$event->is_paid && in_array($validated['status'], ['confirmed', 'attended'], true))
        );

        if ($event && !$currentlyUsesSlot && $willUseSlot && $event->isFull()) {
            return redirect()->back()->withErrors([
                'capacity' => 'Kuota event sudah penuh. Tidak bisa menambahkan peserta terverifikasi lagi.',
            ]);
        }

        $oldPaymentStatus = $registration->payment_status;
        $oldStatus = $registration->status;

        $registration->update([
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
        ]);

        $registration->refresh()->load('event');
        $whatsApp = app(WhatsAppGatewayService::class);

        if ($oldPaymentStatus !== 'verified' && $registration->payment_status === 'verified') {
            $whatsApp->notifyUserPaymentVerified($registration);
        }

        if ($oldStatus !== 'confirmed' && $registration->status === 'confirmed') {
            $whatsApp->notifyUserAttendanceConfirmed($registration);
        }

        return redirect()->back()->with('message', 'Registration status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $registration = \App\Models\EventRegistration::findOrFail($id);
        $registration->delete();

        return redirect()->back()->with('message', 'Registration deleted successfully.');
    }
}
