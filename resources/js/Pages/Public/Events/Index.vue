<template>
    <AppLayout>
        <section class="relative overflow-hidden border-b border-neutral-200 bg-[radial-gradient(circle_at_top_left,#eadccf_0%,#f6efe6_45%,#fbfaf7_100%)]">
            <div class="pointer-events-none absolute inset-0 opacity-70">
                <div class="absolute left-[-3rem] top-12 h-52 w-52 rounded-full bg-amber-200/40 blur-3xl"></div>
                <div class="absolute right-[-4rem] top-24 h-72 w-72 rounded-full bg-stone-300/45 blur-3xl"></div>
            </div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-18">
                <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-end">
                    <div class="max-w-2xl">
                        <p class="text-[11px] uppercase tracking-[0.34em] text-neutral-400">{{ pageSettings.eyebrow }}</p>
                        <h1 class="mt-5 font-serif text-4xl leading-tight text-neutral-900 md:text-6xl">{{ pageSettings.title }}</h1>
                        <p class="mt-5 text-sm leading-7 text-neutral-600 md:text-base">
                            {{ pageSettings.description }}
                        </p>
                    </div>

                    <div v-if="featuredEvent" class="rounded-[2rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_50px_rgba(30,24,20,0.06)] backdrop-blur-sm">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Agenda Sorotan</p>
                        <div class="mt-5 grid gap-5 sm:grid-cols-[0.9fr_1fr] sm:items-center">
                            <div class="overflow-hidden rounded-[1.5rem] bg-neutral-100">
                                <img
                                    v-if="featuredEvent.image_url"
                                    :src="featuredEvent.image_url"
                                    :alt="featuredEvent.title"
                                    class="aspect-[4/5] h-full w-full object-cover"
                                >
                                <div v-else class="flex aspect-[4/5] h-full w-full items-center justify-center bg-[linear-gradient(135deg,#201b17,#342920)] p-6 text-center text-white">
                                    <div>
                                        <p class="text-[11px] uppercase tracking-[0.24em] text-white/50">{{ featuredEvent.event_type }}</p>
                                        <h3 class="mt-4 font-serif text-2xl">{{ featuredEvent.title }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-neutral-500">{{ featuredEvent.event_type }}</p>
                                <h2 class="mt-3 font-serif text-3xl text-neutral-900">{{ featuredEvent.title }}</h2>
                                <p class="mt-3 text-sm leading-7 text-neutral-600">
                                    {{ featuredEvent.start_date }} - {{ featuredEvent.end_date }}
                                    <span v-if="featuredEvent.event_time"> • {{ featuredEvent.event_time }} WIB</span>
                                </p>
                                <p class="mt-2 text-sm leading-7 text-neutral-600">{{ featuredEvent.venue || featuredEvent.location_type }}</p>
                                <p class="mt-4 text-sm leading-7 text-neutral-600">{{ featuredEvent.description }}</p>
                                <div class="mt-5 flex flex-wrap gap-3">
                                    <span class="inline-flex rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-600">
                                        {{ featuredEvent.is_paid ? formatPrice(featuredEvent.price, featuredEvent.currency) : 'Gratis' }}
                                    </span>
                                    <span v-if="featuredEvent.capacity" class="inline-flex rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-600">
                                        Sisa {{ featuredEvent.remaining_slots }} / {{ featuredEvent.capacity }} slot
                                    </span>
                                    <span v-if="featuredEvent.registration_closed" class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-rose-700">
                                        Pendaftaran ditutup
                                    </span>
                                </div>
                                <Link :href="`/events/${featuredEvent.slug}`" class="mt-5 inline-flex items-center rounded-full bg-neutral-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-rose-700">
                                    Lihat Agenda
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

            <div v-if="events.data.length === 0 && pastEvents.length === 0" class="text-center text-neutral-500 py-16">
                <p class="text-lg font-serif">Belum ada agenda event yang dijadwalkan.</p>
            </div>

            <div v-else class="space-y-12">
                <div v-if="events.data.length === 0" class="rounded-[1.8rem] border border-neutral-200 bg-white/90 px-6 py-8 text-center text-neutral-500 shadow-[0_18px_40px_rgba(30,24,20,0.04)]">
                    <p class="text-lg font-serif text-neutral-900">Belum ada agenda aktif saat ini.</p>
                    <p class="mt-2 text-sm leading-7">Anda tetap bisa menelusuri arsip kegiatan di bawah untuk melihat aktivitas yang sudah berlangsung.</p>
                </div>

                <template v-if="events.data.length">
                    <div class="grid gap-6 xl:grid-cols-2">
                        <article v-for="event in events.data" :key="event.id" class="group overflow-hidden rounded-[1.8rem] border border-neutral-200 bg-white shadow-[0_18px_40px_rgba(30,24,20,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_rgba(30,24,20,0.08)]">
                            <div class="relative overflow-hidden bg-neutral-100">
                                <img 
                                    v-if="event.image_url" 
                                    :src="event.image_url" 
                                    :alt="event.title" 
                                    class="aspect-[16/10] w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                >
                                <div v-else class="flex aspect-[16/10] items-center justify-center bg-[linear-gradient(135deg,#201b17,#342920)]">
                                    <span class="text-sm uppercase tracking-[0.24em] text-white/60">Event Flyer</span>
                                </div>
                            </div>
                            
                            <div class="p-6 sm:p-7">
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold tracking-[0.2em] uppercase text-neutral-500">
                                    <span class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-rose-700">{{ event.event_type }}</span>
                                    <span class="rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-neutral-700">
                                        {{ event.is_paid ? formatPrice(event.price, event.currency) : 'Gratis' }}
                                    </span>
                                </div>
                                
                                <h3 class="mt-5 text-2xl font-serif text-neutral-900 transition-colors group-hover:text-rose-700">
                                    {{ event.title }}
                                </h3>
                                
                                <p class="mt-4 text-sm leading-7 text-neutral-600 line-clamp-3">
                                    {{ event.description }}
                                </p>

                                <div class="mt-5 grid gap-3 text-sm text-neutral-700 sm:grid-cols-2">
                                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3">
                                        <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Tanggal</p>
                                        <p class="mt-2">{{ event.start_date }} - {{ event.end_date }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3">
                                        <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Lokasi</p>
                                        <p class="mt-2">{{ event.venue }}</p>
                                    </div>
                                    <div v-if="event.event_time" class="rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3">
                                        <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Jam</p>
                                        <p class="mt-2">{{ event.event_time }} WIB</p>
                                    </div>
                                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3">
                                        <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Tipe Lokasi</p>
                                        <p class="mt-2">{{ event.location_type }}</p>
                                    </div>
                                </div>

                                <div class="mt-6 flex flex-wrap gap-3">
                                    <Link :href="`/events/${event.slug}`" class="inline-flex items-center rounded-full border border-neutral-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900 transition-colors hover:border-neutral-900">
                                        Lihat Detail
                                    </Link>
                                    <Link
                                        v-if="!event.registration_closed"
                                        :href="`/events/${event.slug}/register`"
                                        class="inline-flex items-center rounded-full border border-neutral-900 bg-neutral-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:border-rose-700 hover:bg-rose-700"
                                    >
                                        RSVP / Register
                                    </Link>
                                    <span
                                        v-else
                                        class="inline-flex items-center rounded-full border border-neutral-200 bg-neutral-100 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-neutral-400"
                                    >
                                        Pendaftaran Ditutup
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                </template>

                <section v-if="pastEvents.length" class="pt-6">
                    <div class="mb-8 flex flex-col gap-4 border-t border-neutral-200 pt-12 md:flex-row md:items-end md:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Kegiatan Terdahulu</p>
                            <h2 class="mt-4 font-serif text-3xl text-neutral-900 md:text-4xl">Arsip kegiatan yang telah berlangsung, lengkap dengan tautan ke dokumentasi atau jurnal terkait.</h2>
                        </div>
                        <p class="max-w-xl text-sm leading-7 text-neutral-600">
                            Pengunjung dapat melihat kembali kegiatan yang telah selesai dan melanjutkan ke artikel jurnal bila tersedia.
                        </p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-2">
                        <article v-for="event in pastEvents" :key="event.id" class="overflow-hidden rounded-[1.8rem] border border-neutral-200 bg-white shadow-[0_18px_40px_rgba(30,24,20,0.04)]">
                            <div class="grid gap-0 sm:grid-cols-[0.9fr_1.1fr]">
                                <div class="relative overflow-hidden bg-neutral-100">
                                    <img
                                        v-if="event.image_url"
                                        :src="event.image_url"
                                        :alt="event.title"
                                        class="h-full w-full object-cover"
                                    >
                                    <div v-else class="flex h-full min-h-56 items-center justify-center bg-[linear-gradient(135deg,#201b17,#342920)] p-6 text-center text-white">
                                        <div>
                                            <p class="text-[11px] uppercase tracking-[0.24em] text-white/55">Arsip</p>
                                            <h3 class="mt-4 font-serif text-2xl">{{ event.title }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-col justify-between p-6">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2 text-[11px] uppercase tracking-[0.22em] text-neutral-500">
                                            <span class="rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1">{{ event.event_type }}</span>
                                            <span>{{ event.start_date }} - {{ event.end_date }}</span>
                                        </div>
                                        <h3 class="mt-4 font-serif text-2xl text-neutral-900">{{ event.title }}</h3>
                                        <p class="mt-3 text-sm leading-7 text-neutral-600">{{ event.description }}</p>
                                        <p class="mt-4 text-xs uppercase tracking-[0.22em] text-neutral-500">{{ event.venue }}</p>
                                    </div>
                                    <div class="mt-6 flex flex-wrap gap-3">
                                        <Link :href="`/events/${event.slug}`" class="inline-flex items-center rounded-full border border-neutral-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900 transition-colors hover:border-neutral-900">
                                            Lihat Arsip
                                        </Link>
                                        <Link
                                            v-if="event.recap_post"
                                            :href="`/journal/${event.recap_post.slug}`"
                                            class="inline-flex items-center rounded-full bg-neutral-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-rose-700"
                                        >
                                            Baca Artikel Jurnal
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                </section>

            </div>

            <!-- Pagination -->
            <div class="mt-20 pt-10 flex border-t border-neutral-200 items-center justify-between" v-if="events.data.length > 0 && events.links && events.links.length > 3">
                <div class="flex-1 flex justify-between">
                    <Link v-if="events.prev_page_url" :href="events.prev_page_url" class="relative inline-flex items-center px-4 py-2 border border-neutral-300 text-sm font-medium text-neutral-700 bg-white hover:bg-neutral-50 transition-colors">Sebelumnya</Link>
                    <span v-else></span>
                    <Link v-if="events.next_page_url" :href="events.next_page_url" class="relative inline-flex items-center px-4 py-2 border border-neutral-300 text-sm font-medium text-neutral-700 bg-white hover:bg-neutral-50 transition-colors">Berikutnya</Link>
                </div>
            </div>
            
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

const props = defineProps({
    events: Object,
    featuredEvent: Object,
    pastEvents: Array,
    pageSettings: Object,
});

const formatPrice = (value, currency = 'IDR') => {
    if (value === null || value === undefined) {
        return 'By request';
    }

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency,
        maximumFractionDigits: 0,
    }).format(value);
};
</script>
