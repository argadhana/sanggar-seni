<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            
            <Link href="/events" class="inline-flex items-center text-sm uppercase tracking-widest text-neutral-500 hover:text-rose-700 transition-colors group mb-12">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Agenda
            </Link>

            <div class="bg-white border border-neutral-200 shadow-sm p-8 md:p-12">
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-serif text-neutral-900">Registrasi Event</h1>
                    <p class="text-neutral-500 mt-2 font-medium">{{ event.title }}</p>
                    <div class="flex flex-wrap items-center justify-center mt-4 text-sm text-neutral-400 gap-4">
                        <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> {{ event.start_date }}</span>
                        <span v-if="event.event_time" class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> {{ event.event_time }} WIB</span>
                        <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> {{ event.venue }}</span>
                    </div>
                    <p class="mt-4 text-sm text-neutral-500">
                        Pastikan detail acara sudah sesuai sebelum mengirim registrasi.
                    </p>
                    <Link :href="`/events/${event.slug}`" class="mt-4 inline-flex items-center text-xs font-semibold uppercase tracking-[0.18em] text-neutral-900 border-b border-neutral-900 pb-1 hover:text-rose-700 hover:border-rose-700 transition-colors">
                        Lihat Detail Event
                    </Link>
                </div>

                <div v-if="successMsg" class="text-center py-12 animate-fade-in">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
                        <svg class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-serif text-neutral-900 mb-4">Registrasi Berhasil!</h2>
                    <p class="text-neutral-500 max-w-lg mx-auto mb-10 leading-relaxed">{{ successMsg }}</p>
                    <Link href="/events" class="inline-flex items-center justify-center py-3 px-8 border border-transparent text-sm font-semibold tracking-widest uppercase text-white bg-neutral-900 hover:bg-rose-700 transition-colors">
                        Kembali ke Agenda
                    </Link>
                </div>

                <form v-else @submit.prevent="submit" class="space-y-6 max-w-2xl mx-auto">
                    
                    <div>
                        <label for="visitor_name" class="block text-sm font-medium text-neutral-700">Nama Lengkap *</label>
                        <input type="text" id="visitor_name" v-model="form.visitor_name" class="mt-1 block w-full rounded-none border-neutral-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 sm:text-sm" required placeholder="Masukkan nama Anda">
                        <div v-if="form.errors.visitor_name" class="text-red-600 text-xs mt-1">{{ form.errors.visitor_name }}</div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="visitor_email" class="block text-sm font-medium text-neutral-700">Email Utama *</label>
                            <input type="email" id="visitor_email" v-model="form.visitor_email" class="mt-1 block w-full rounded-none border-neutral-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 sm:text-sm" required placeholder="alamat@email.com">
                            <div v-if="form.errors.visitor_email" class="text-red-600 text-xs mt-1">{{ form.errors.visitor_email }}</div>
                        </div>

                        <div>
                            <label for="visitor_phone" class="block text-sm font-medium text-neutral-700">Nomor Telepon</label>
                            <input type="text" id="visitor_phone" v-model="form.visitor_phone" class="mt-1 block w-full rounded-none border-neutral-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 sm:text-sm" placeholder="08123456789">
                            <div v-if="form.errors.visitor_phone" class="text-red-600 text-xs mt-1">{{ form.errors.visitor_phone }}</div>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-neutral-700">Catatan Tambahan (Opsional)</label>
                        <textarea id="notes" v-model="form.notes" rows="4" class="mt-1 block w-full rounded-none border-neutral-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 sm:text-sm" placeholder="Pertanyaan atau catatan khusus untuk panitia..."></textarea>
                        <div v-if="form.errors.notes" class="text-red-600 text-xs mt-1">{{ form.errors.notes }}</div>
                    </div>

                    <div class="bg-neutral-50 p-6 border border-neutral-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-200 pb-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.18em] text-neutral-400">Status Pembayaran</p>
                                <p class="mt-1 text-sm font-semibold text-neutral-900">
                                    {{ event.is_paid ? formatPrice(event.price, event.currency) : 'Event Gratis' }}
                                </p>
                                <p class="mt-1 text-xs text-neutral-500">
                                    {{ event.capacity ? `${event.remaining_slots} dari ${event.capacity} slot tersisa` : 'Tanpa batas kuota' }}
                                </p>
                            </div>
                            <div v-if="event.registration_deadline" class="text-sm text-neutral-500">
                                Batas registrasi: {{ event.registration_deadline }}
                            </div>
                        </div>
                        <div v-if="event.is_paid" class="text-sm text-neutral-600 leading-7">
                            <p v-if="event.payment_destination"><span class="font-semibold text-neutral-900">Bayar ke:</span> {{ event.payment_destination }}</p>
                            <p v-if="event.payment_instructions" class="whitespace-pre-line">{{ event.payment_instructions }}</p>
                            <p v-else>Transfer terlebih dahulu lalu unggah bukti pembayaran agar registrasi dapat diproses.</p>
                        </div>
                        <label for="payment_proof" class="block text-sm font-semibold text-neutral-900 mb-2">
                            {{ event.is_paid ? 'Bukti Pembayaran *' : 'Bukti Pembayaran / Tiket' }}
                        </label>
                        <p class="text-xs text-neutral-500 mb-4">Maksimal 5MB (JPG/PNG). {{ event.is_paid ? 'Wajib diunggah untuk menyelesaikan registrasi event berbayar.' : 'Opsional untuk event gratis.' }}</p>
                        <input type="file" id="payment_proof" @input="form.payment_proof = $event.target.files[0]" class="block w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-none file:border-0 file:text-sm file:font-semibold file:bg-neutral-900 file:text-white hover:file:bg-rose-700 transition-colors">
                        <div v-if="form.errors.payment_proof" class="text-red-600 text-xs mt-2">{{ form.errors.payment_proof }}</div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" :disabled="form.processing" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-none shadow-sm text-sm font-semibold tracking-widest uppercase text-white bg-neutral-900 hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-neutral-900 transition-colors disabled:opacity-50">
                            {{ form.processing ? 'Memproses...' : 'Konfirmasi Registrasi' }}
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

const props = defineProps({
    event: Object,
});

const successMsg = ref('');

const form = useForm({
    visitor_name: '',
    visitor_email: '',
    visitor_phone: '',
    payment_proof: null,
    notes: '',
});

const submit = () => {
    form.post(`/events/${props.event.slug}/register`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            successMsg.value = props.event.is_paid
                ? 'Registrasi Anda sudah kami terima. Bukti pembayaran akan diverifikasi oleh admin sebelum status registrasi diperbarui.'
                : 'Terima kasih! Registrasi Anda telah berhasil dikirim. Kami akan memprosesnya segera.';
        },
    });
};

const formatPrice = (value, currency = 'IDR') => {
    if (value === null || value === undefined) {
        return 'Hubungi Admin';
    }

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency,
        maximumFractionDigits: 0,
    }).format(value);
};
</script>
