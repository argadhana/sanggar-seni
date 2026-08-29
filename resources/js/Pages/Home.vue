<template>
    <AppLayout>
        <section class="relative overflow-hidden border-b border-neutral-200 bg-[radial-gradient(circle_at_top_left,#efe3d1_0%,#f8f5ef_42%,#faf9f6_100%)]">
            <div class="pointer-events-none absolute inset-0 opacity-60">
                <div class="absolute left-[-6rem] top-12 h-64 w-64 rounded-full bg-amber-200/30 blur-3xl"></div>
                <div class="absolute right-[-3rem] top-24 h-72 w-72 rounded-full bg-stone-300/40 blur-3xl"></div>
                <div class="absolute bottom-0 left-1/3 h-48 w-48 rounded-full bg-rose-200/20 blur-3xl"></div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
                <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_0.85fr] gap-8 lg:gap-10 items-stretch">
                    <div class="relative overflow-hidden rounded-[2.5rem] bg-neutral-950 min-h-[30rem] lg:min-h-[42rem] shadow-[0_30px_80px_rgba(28,22,18,0.18)]">
                        <video
                            v-if="heroVideoUrl"
                            :src="heroVideoUrl"
                            class="absolute inset-0 h-full w-full object-cover opacity-75 scale-105"
                            autoplay
                            muted
                            loop
                            playsinline
                        ></video>
                        <img
                            v-else-if="featuredArtwork?.image_url"
                            :src="featuredArtwork.image_url"
                            :alt="featuredArtwork.title"
                            class="absolute inset-0 h-full w-full object-cover opacity-70 scale-105"
                        >

                        <div class="absolute inset-0 bg-[linear-gradient(125deg,rgba(11,10,9,0.88),rgba(11,10,9,0.46)_45%,rgba(11,10,9,0.15)_100%)]"></div>
                        <div class="absolute inset-x-0 top-0 h-40 bg-[linear-gradient(180deg,rgba(255,255,255,0.08),transparent)]"></div>

                        <div class="relative z-10 flex h-full flex-col justify-between p-8 md:p-12 lg:p-14 text-white">
                            <div class="max-w-2xl">
                                <p class="text-[11px] uppercase tracking-[0.38em] text-white/60">{{ homepageSettings?.hero_eyebrow || 'Ruang Pamer Digital' }}</p>
                                <h1 class="mt-6 font-serif text-4xl leading-[1.05] md:text-6xl lg:text-7xl">
                                    {{ homepageSettings?.hero_title || 'Karya, cahaya, dan gerak yang disusun seperti pengalaman ruang.' }}
                                </h1>
                                <p class="mt-6 max-w-xl text-sm leading-7 text-white/72 md:text-base">
                                    {{ homepageSettings?.hero_description || 'Galeri ini merangkai pameran digital dengan rasa yang lebih sinematik: tenang, taktis, dan memberi ruang untuk karya berbicara pelan-pelan.' }}
                                </p>
                            </div>

                            <div class="flex flex-col gap-6">
                                <div class="flex flex-wrap gap-4">
                                    <Link :href="homepageSettings?.hero_primary_cta_url || '/gallery'" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-xs font-semibold uppercase tracking-[0.24em] text-neutral-900 transition-transform hover:-translate-y-0.5">
                                        {{ homepageSettings?.hero_primary_cta_label || 'Masuk Galeri' }}
                                    </Link>
                                    <Link v-if="homepageSettings?.hero_secondary_cta_label && homepageSettings?.hero_secondary_cta_url" :href="homepageSettings.hero_secondary_cta_url" class="inline-flex items-center justify-center rounded-full border border-white/25 px-6 py-3 text-xs font-semibold uppercase tracking-[0.24em] text-white transition-colors hover:bg-white/10">
                                        {{ homepageSettings.hero_secondary_cta_label }}
                                    </Link>
                                </div>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                    <div class="rounded-2xl border border-white/12 bg-white/6 px-4 py-4 backdrop-blur-sm">
                                        <p class="text-[11px] uppercase tracking-[0.24em] text-white/45">Atmosphere</p>
                                        <p class="mt-2 text-sm text-white/75">Editorial, tenang, dan berlapis tekstur visual.</p>
                                    </div>
                                    <div class="rounded-2xl border border-white/12 bg-white/6 px-4 py-4 backdrop-blur-sm">
                                        <p class="text-[11px] uppercase tracking-[0.24em] text-white/45">Media</p>
                                        <p class="mt-2 text-sm text-white/75">Image, video art, dan narasi kuratorial.</p>
                                    </div>
                                    <div class="rounded-2xl border border-white/12 bg-white/6 px-4 py-4 backdrop-blur-sm">
                                        <p class="text-[11px] uppercase tracking-[0.24em] text-white/45">Ritme</p>
                                        <p class="mt-2 text-sm text-white/75">Dirancang untuk penjelajahan yang pelan, fokus, dan nyaman dibaca.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-6">
                        <article class="rounded-[2rem] border border-neutral-200 bg-white/90 p-6 md:p-8 shadow-[0_24px_60px_rgba(30,24,20,0.07)] backdrop-blur-sm">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Karya Sorotan</p>
                            <div v-if="featuredArtwork" class="mt-5">
                                <p class="text-sm uppercase tracking-[0.18em] text-neutral-500">{{ featuredArtwork.artist_name }}</p>
                                <h2 class="mt-3 font-serif text-3xl text-neutral-900">{{ featuredArtwork.title }}</h2>
                                <p class="mt-4 text-sm leading-7 text-neutral-600">
                                    {{ featuredArtwork.description || 'Karya pilihan dengan pendekatan visual yang tenang, tajam, dan berlapis pembacaan.' }}
                                </p>
                                <div class="mt-6 flex items-center justify-between gap-4 border-t border-neutral-200 pt-5">
                                    <div>
                                        <p class="text-[11px] uppercase tracking-[0.2em] text-neutral-400">Medium</p>
                                        <p class="mt-1 text-sm text-neutral-700">{{ featuredArtwork.medium || 'Praktik Multimedium' }}</p>
                                    </div>
                                    <Link :href="`/artworks/${featuredArtwork.slug}`" class="inline-flex items-center text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900 border-b border-neutral-900 pb-1 hover:text-rose-700 hover:border-rose-700 transition-colors">
                                        Lihat Karya
                                    </Link>
                                </div>
                            </div>
                        </article>

                        <article v-if="upcomingEvent" class="rounded-[2rem] border border-neutral-200 bg-[#e9dfd0] p-6 md:p-8 shadow-[0_24px_60px_rgba(30,24,20,0.06)]">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-500">Agenda Mendatang</p>
                            <h2 class="mt-4 font-serif text-2xl text-neutral-900">{{ upcomingEvent.title }}</h2>
                            <p class="mt-4 text-sm leading-7 text-neutral-700">
                                {{ upcomingEvent.start_date }}
                                <span v-if="upcomingEvent.event_time"> • {{ upcomingEvent.event_time }} WIB</span>
                                <span> di {{ upcomingEvent.venue }}</span>
                            </p>
                            <Link :href="`/events/${upcomingEvent.slug}`" class="mt-6 inline-flex items-center rounded-full bg-neutral-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white hover:bg-rose-700 transition-colors">
                                Detail Event
                            </Link>
                        </article>

                        <article v-if="featuredArtist" class="rounded-[2rem] border border-neutral-200 bg-white/90 p-6 md:p-8 shadow-[0_24px_60px_rgba(30,24,20,0.07)] backdrop-blur-sm">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Seniman Sorotan</p>
                            <div class="mt-5 flex items-start gap-4">
                                <img
                                    v-if="featuredArtist.profile_picture_url"
                                    :src="featuredArtist.profile_picture_url"
                                    :alt="featuredArtist.name"
                                    class="h-20 w-20 rounded-full object-cover ring-1 ring-neutral-200"
                                >
                                <div class="min-w-0">
                                    <h2 class="font-serif text-2xl text-neutral-900">{{ featuredArtist.name }}</h2>
                                    <p class="mt-3 text-sm leading-7 text-neutral-600">{{ featuredArtist.biography }}</p>
                                    <Link :href="`/artists/${featuredArtist.slug}`" class="mt-4 inline-flex items-center text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900 border-b border-neutral-900 pb-1 hover:text-rose-700 hover:border-rose-700 transition-colors">
                                        Baca Profil
                                    </Link>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden border-b border-neutral-200 bg-neutral-950 text-white">
            <div class="absolute inset-0 opacity-40">
                <div class="absolute left-0 top-0 h-full w-full bg-[linear-gradient(135deg,rgba(255,255,255,0.08),transparent_42%)]"></div>
            </div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                <div class="grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-10 items-center">
                    <div>
                    <p class="text-[11px] uppercase tracking-[0.34em] text-white/45">Karya Bergerak</p>
                        <h2 class="mt-5 font-serif text-3xl md:text-5xl leading-tight">
                            Saat medium bergerak, pengalaman melihat juga ikut berubah.
                        </h2>
                                <p class="mt-5 max-w-xl text-sm leading-7 text-white/68">
                            Kami memberi ruang untuk video art dan karya berbasis waktu, supaya pengalaman menjelajah {{ homepageSettings?.site_name || 'galeri ini' }} tidak berhenti pada still image saja.
                        </p>
                    </div>

                    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-3 shadow-[0_30px_80px_rgba(0,0,0,0.35)]">
                        <div class="aspect-[16/10] overflow-hidden rounded-[1.4rem] bg-neutral-900">
                            <video
                                v-if="featuredVideoUrl"
                                :src="featuredVideoUrl"
                                class="h-full w-full object-cover"
                                autoplay
                                muted
                                loop
                                playsinline
                            ></video>
                            <img
                                v-else-if="featuredVideoArtwork?.image_url"
                                :src="featuredVideoArtwork.image_url"
                                :alt="featuredVideoArtwork.title"
                                class="h-full w-full object-cover opacity-80"
                            >
                            <div v-else class="flex h-full items-center justify-center text-sm text-white/45">
                                Video karya akan tampil di sini.
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 px-4 py-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.24em] text-white/45">Sorotan Video</p>
                                <p class="mt-2 font-serif text-2xl">{{ featuredVideoArtwork?.title || 'Karya Bergerak Pilihan' }}</p>
                                <p class="mt-1 text-sm text-white/60">{{ featuredVideoArtwork?.artist_name || `${homepageSettings?.site_name || 'Ruang Seni'}` }}</p>
                            </div>
                            <Link v-if="featuredVideoArtwork?.slug" :href="`/artworks/${featuredVideoArtwork.slug}`" class="inline-flex items-center rounded-full border border-white/15 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white hover:bg-white/8 transition-colors">
                                Lihat Detail
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="mb-12 grid grid-cols-1 gap-6 lg:grid-cols-[1fr_auto] lg:items-end">
                <div class="max-w-3xl">
                    <p class="text-[11px] uppercase tracking-[0.35em] text-neutral-400">Koleksi Pilihan</p>
                    <h2 class="mt-4 font-serif text-3xl md:text-5xl text-neutral-900 leading-tight">
                        Pilihan karya yang tidak hanya dilihat, tetapi juga dirasakan ritmenya.
                    </h2>
                </div>
                <Link href="/gallery" class="inline-flex items-center text-xs font-semibold uppercase tracking-[0.22em] text-neutral-900 border-b border-neutral-900 pb-1 hover:text-rose-700 hover:border-rose-700 transition-colors">
                    Jelajahi Seluruh Galeri
                </Link>
            </div>

            <div v-if="artworks.length === 0" class="text-center text-neutral-500 py-32">
                <p class="text-xl font-serif">Koleksi sedang dipersiapkan.</p>
                <p class="mt-2 text-sm tracking-wide">Silakan kembali lagi nanti.</p>
            </div>

            <div v-else class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-12">
                <Link
                    v-for="(art, index) in artworks"
                    :key="art.id"
                    :href="`/artworks/${art.slug}`"
                    class="group overflow-hidden rounded-[1.8rem] border border-neutral-200 bg-white shadow-[0_18px_40px_rgba(32,25,20,0.06)]"
                    :class="homeCardClass(index)"
                >
                    <div class="relative overflow-hidden bg-neutral-100" :class="homeMediaClass(index)">
                        <img
                            v-if="art.image_url"
                            :src="art.image_url"
                            :alt="art.title"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        >
                        <div v-else class="flex h-full w-full items-center justify-center bg-[linear-gradient(135deg,#201b17,#342920)] p-6 text-center">
                            <div class="max-w-xs text-white">
                                <p class="text-[11px] uppercase tracking-[0.24em] text-white/50">{{ art.art_form || 'multiformat' }}</p>
                                <h3 class="mt-4 font-serif text-2xl">{{ art.title }}</h3>
                                <p class="mt-3 text-sm leading-6 text-white/70">Karya lintas medium tetap hadir sebagai bagian dari susunan utama.</p>
                            </div>
                        </div>

                        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(10,10,10,0.04),rgba(10,10,10,0.62))] opacity-95"></div>
                        <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                            <p class="text-[11px] uppercase tracking-[0.26em] text-white/65">{{ art.artist_name }}</p>
                            <h3 class="mt-3 font-serif text-2xl">{{ art.title }}</h3>
                            <p class="mt-2 text-sm text-white/74">{{ art.medium }}<span v-if="art.year">, {{ art.year }}</span></p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-t border-neutral-200 px-5 py-4">
                        <span class="text-xs uppercase tracking-[0.2em] text-neutral-500">{{ index === 0 ? 'Pilihan Kurasi' : 'Karya Pilihan' }}</span>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900 transition-colors group-hover:text-rose-700">Lihat Detail</span>
                    </div>
                </Link>
            </div>
        </section>
    </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../Layouts/Public/AppLayout.vue';

const props = defineProps({
    artworks: Array,
    featuredArtwork: Object,
    featuredVideoArtwork: Object,
    upcomingEvent: Object,
    featuredArtist: Object,
    homepageSettings: Object,
});

const resolveDirectVideoUrl = (url) => {
    if (!url) {
        return null;
    }

    return /\.(mp4|webm|ogg)$/i.test(url) ? url : null;
};

const heroVideoUrl = computed(() => {
    return resolveDirectVideoUrl(props.featuredArtwork?.video_url ?? '') || resolveDirectVideoUrl(props.featuredVideoArtwork?.video_url ?? '');
});

const featuredVideoUrl = computed(() => {
    return resolveDirectVideoUrl(props.featuredVideoArtwork?.video_url ?? '');
});

const homeCardClass = (index) => {
    if (index === 0) {
        return 'xl:col-span-7';
    }

    if (index === 1 || index === 2) {
        return 'xl:col-span-5';
    }

    return 'xl:col-span-4';
};

const homeMediaClass = (index) => {
    if (index === 0) {
        return 'aspect-[16/10]';
    }

    return 'aspect-[4/5]';
};
</script>
