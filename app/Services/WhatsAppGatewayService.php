<?php

namespace App\Services;

use App\Models\EventRegistration;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppGatewayService
{
    public function isEnabled(): bool
    {
        return (bool) config('services.whatsapp_gateway.enabled')
            && filled(config('services.whatsapp_gateway.base_url'))
            && filled(config('services.whatsapp_gateway.session'));
    }

    public function notifyAdminPaymentUploaded(EventRegistration $registration): void
    {
        if (!$this->isEnabled() || $registration->payment_uploaded_admin_notified_at) {
            return;
        }

        $numbers = config('services.whatsapp_gateway.admin_numbers', []);
        if (empty($numbers)) {
            return;
        }

        $eventTitle = $registration->event?->title ?? 'Event';
        $notes = filled($registration->notes) ? $registration->notes : '-';
        $message = "Notifikasi pembayaran baru\n"
            . "Event: {$eventTitle}\n"
            . "Nama: {$registration->visitor_name}\n"
            . "Email: {$registration->visitor_email}\n"
            . "Telepon: " . ($registration->visitor_phone ?: '-') . "\n"
            . "Catatan: {$notes}\n"
            . "Silakan cek bukti pembayaran di dashboard admin.";

        $sent = false;
        foreach ($numbers as $number) {
            $sent = $this->sendText($number, $message) || $sent;
        }

        if ($sent) {
            $registration->forceFill([
                'payment_uploaded_admin_notified_at' => now(),
            ])->save();
        }
    }

    public function notifyUserPaymentVerified(EventRegistration $registration): void
    {
        if (!$this->isEnabled() || $registration->payment_verified_user_notified_at) {
            return;
        }

        $destination = $this->normalizePhoneNumber($registration->visitor_phone);
        if (!$destination) {
            return;
        }

        $eventTitle = $registration->event?->title ?? 'event Anda';
        $eventDate = $this->formatEventDate($registration->event?->start_date);
        $eventTime = $this->formatEventTime($registration->event?->event_time);
        $venue = $registration->event?->venue ?: ($registration->event?->location_type ?? 'lokasi event');

        $message = "Halo {$registration->visitor_name}, pembayaran Anda untuk {$eventTitle} sudah dikonfirmasi.\n"
            . ($eventDate ? "Tanggal: {$eventDate}\n" : '')
            . "Jam: {$eventTime}\n"
            . "Lokasi: {$venue}\n"
            . "Status registrasi saat ini: {$this->humanizeRegistrationStatus($registration->status)}.\n"
            . "Mohon konfirmasi kehadiran Anda agar status registrasi dapat kami ubah menjadi siap datang.\n"
            . "Terima kasih, sampai jumpa di acara.";

        if ($this->sendText($destination, $message)) {
            $registration->forceFill([
                'payment_verified_user_notified_at' => now(),
            ])->save();
        }
    }

    public function notifyUserAttendanceConfirmed(EventRegistration $registration): void
    {
        if (!$this->isEnabled() || $registration->attendance_confirmed_user_notified_at) {
            return;
        }

        $destination = $this->normalizePhoneNumber($registration->visitor_phone);
        if (!$destination) {
            return;
        }

        $eventTitle = $registration->event?->title ?? 'event Anda';
        $eventDate = $this->formatEventDate($registration->event?->start_date);
        $eventTime = $this->formatEventTime($registration->event?->event_time);
        $venue = $registration->event?->venue ?: ($registration->event?->location_type ?? 'lokasi event');

        $message = "Halo {$registration->visitor_name}, kehadiran Anda untuk {$eventTitle} sudah kami konfirmasi.\n"
            . ($eventDate ? "Tanggal: {$eventDate}\n" : '')
            . "Jam: {$eventTime}\n"
            . "Lokasi: {$venue}\n"
            . "Mohon datang tepat waktu dan tunjukkan bukti registrasi saat hadir.\n"
            . "Sampai jumpa.";

        if ($this->sendText($destination, $message)) {
            $registration->forceFill([
                'attendance_confirmed_user_notified_at' => now(),
            ])->save();
        }
    }

    public function sendText(string $phone, string $message): bool
    {
        $normalized = $this->normalizePhoneNumber($phone);
        if (!$normalized) {
            return false;
        }

        try {
            $request = Http::timeout((int) config('services.whatsapp_gateway.timeout', 10));

            if (filled(config('services.whatsapp_gateway.key'))) {
                $request = $request->withHeaders([
                    'key' => (string) config('services.whatsapp_gateway.key'),
                ]);
            }

            $response = $request
                ->post(rtrim((string) config('services.whatsapp_gateway.base_url'), '/') . '/message/send-text', [
                    'session' => config('services.whatsapp_gateway.session'),
                    'to' => $normalized,
                    'text' => $message,
                ]);

            if ($response->successful()) {
                return true;
            }

            Log::warning('WA Gateway send-text failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'to' => $normalized,
            ]);
        } catch (\Throwable $exception) {
            Log::error('WA Gateway send-text exception', [
                'message' => $exception->getMessage(),
                'to' => $normalized,
            ]);
        }

        return false;
    }

    public function normalizePhoneNumber(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (!$digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . ltrim($digits, '0');
        }

        return strlen($digits) >= 10 ? $digits : null;
    }

    protected function formatEventDate($date): ?string
    {
        return $date instanceof CarbonInterface ? $date->translatedFormat('d M Y') : null;
    }

    protected function formatEventTime(?string $time): string
    {
        if (!$time) {
            return 'akan diinformasikan oleh panitia';
        }

        $normalized = preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time) ? substr($time, 0, 5) : null;

        return $normalized ? $normalized . ' WIB' : 'akan diinformasikan oleh panitia';
    }

    protected function humanizeRegistrationStatus(?string $status): string
    {
        return match ($status) {
            'pending' => 'pending',
            'confirmed' => 'terkonfirmasi',
            'attended' => 'hadir',
            'cancelled' => 'dibatalkan',
            default => $status ?: '-',
        };
    }
}
