<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-18">
            <Link href="/events" class="inline-flex items-center text-sm uppercase tracking-widest text-neutral-500 hover:text-rose-700 transition-colors group mb-10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Agenda
            </Link>

            <div class="grid grid-cols-1 gap-8 xl:grid-cols-[minmax(0,1fr)_22rem] items-start">
                <div class="space-y-8">
                    <div v-if="event.image_url" class="overflow-hidden rounded-[2rem] bg-neutral-100 border border-neutral-200 shadow-[0_20px_45px_rgba(30,24,20,0.05)]">
                        <img :src="event.image_url" :alt="event.title" class="w-full h-auto object-cover">
                    </div>

                    <div class="rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_45px_rgba(30,24,20,0.05)] sm:p-8">
                        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold tracking-widest uppercase text-neutral-500 mb-5">
                            <span class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-rose-700">{{ event.event_type }}</span>
                            <span class="rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1">{{ event.location_type }}</span>
                        </div>

                        <h1 class="text-4xl md:text-5xl font-serif text-neutral-900 leading-tight">{{ event.title }}</h1>
                        <p v-if="event.description" class="mt-6 max-w-3xl text-neutral-600 leading-8">{{ event.description }}</p>
                    </div>

                    <div class="rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_45px_rgba(30,24,20,0.05)] sm:p-8">
                        <div class="prose prose-neutral max-w-none prose-p:leading-8 prose-p:text-neutral-700 prose-headings:font-serif prose-headings:text-neutral-900 lg:prose-lg">
                        <div v-html="event.content"></div>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6 xl:sticky xl:top-28">
                    <div class="bg-white border border-neutral-200 shadow-[0_20px_45px_rgba(30,24,20,0.05)] rounded-[1.9rem] p-6 md:p-8 space-y-6">
                    <div>
                        <h2 class="text-lg font-semibold text-neutral-900">Informasi Event</h2>
                        <p class="mt-2 text-sm text-neutral-500">Periksa detail acara sebelum melanjutkan ke pendaftaran.</p>
                    </div>

                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Tanggal</dt>
                            <dd class="text-neutral-800">{{ event.start_date }} - {{ event.end_date }}</dd>
                        </div>
                        <div v-if="event.event_time">
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Jam</dt>
                            <dd class="text-neutral-800">{{ event.event_time }} WIB</dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Venue</dt>
                            <dd class="text-neutral-800">{{ event.venue }}</dd>
                        </div>
                        <div v-if="event.address">
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Alamat</dt>
                            <dd class="text-neutral-800 leading-relaxed">{{ event.address }}</dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Tipe Lokasi</dt>
                            <dd class="text-neutral-800">{{ event.location_type }}</dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Biaya</dt>
                            <dd class="text-neutral-800">
                                {{ event.is_paid ? formatPrice(event.price, event.currency) : 'Gratis' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Kuota</dt>
                            <dd class="text-neutral-800">{{ event.capacity ? `${event.remaining_slots} dari ${event.capacity} slot tersisa` : 'Tanpa batas kuota' }}</dd>
                        </div>
                        <div v-if="event.registration_deadline">
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Batas Registrasi</dt>
                            <dd class="text-neutral-800">{{ event.registration_deadline }}</dd>
                        </div>
                        <div v-if="event.payment_destination">
                            <dt class="uppercase tracking-widest text-xs text-neutral-400 mb-1">Pembayaran Ke</dt>
                            <dd class="text-neutral-800 leading-relaxed">{{ event.payment_destination }}</dd>
                        </div>
                    </dl>

                    <div v-if="event.is_paid && event.payment_instructions" class="rounded-2xl bg-neutral-50 p-4 text-sm leading-7 text-neutral-600">
                        <p class="text-xs uppercase tracking-[0.2em] text-neutral-400">Petunjuk Pembayaran</p>
                        <p class="mt-3 whitespace-pre-line">{{ event.payment_instructions }}</p>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-neutral-200">
                        <div v-if="event.has_ended" class="w-full rounded-2xl border border-neutral-200 bg-neutral-50 px-4 py-4 text-sm text-neutral-700">
                            Event ini sudah berlangsung dan kini masuk ke arsip kegiatan.
                        </div>
                        <div v-else-if="event.is_full" class="w-full rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-800">
                            Kuota event ini sudah penuh.
                        </div>
                        <Link v-else :href="`/events/${event.slug}/register`" class="w-full inline-flex items-center justify-center px-6 py-3 border border-neutral-900 text-sm tracking-widest uppercase text-white bg-neutral-900 font-semibold hover:bg-rose-700 hover:border-rose-700 transition-colors">
                            Daftar Event
                        </Link>
                        <Link
                            v-if="event.has_ended && event.recap_post"
                            :href="`/journal/${event.recap_post.slug}`"
                            class="w-full inline-flex items-center justify-center px-6 py-3 border border-neutral-900 text-sm tracking-widest uppercase text-white bg-neutral-900 font-semibold hover:bg-rose-700 hover:border-rose-700 transition-colors"
                        >
                            Baca Artikel Jurnal
                        </Link>
                        <a v-if="event.map_url" :href="event.map_url" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center px-6 py-3 border border-neutral-300 text-sm tracking-widest uppercase text-neutral-900 font-semibold hover:border-neutral-900 transition-colors">
                            Buka Lokasi / Link
                        </a>
                    </div>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

defineProps({
    event: Object,
});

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
