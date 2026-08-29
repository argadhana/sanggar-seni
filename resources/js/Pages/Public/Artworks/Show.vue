<template>
    <AppLayout>
        <section class="border-b border-neutral-200 bg-[radial-gradient(circle_at_top,#efe7da_0%,#f8f4ec_45%,#fbfaf7_100%)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
                <div class="grid gap-8 xl:grid-cols-[minmax(0,1.15fr)_24rem] xl:items-start">
                    <div class="space-y-6">
                        <div class="rounded-[2rem] border border-neutral-200/70 bg-white/85 p-4 shadow-[0_24px_70px_rgba(25,20,15,0.08)] sm:p-5">
                            <div class="relative overflow-hidden rounded-[1.6rem] bg-neutral-950">
                                <div v-if="showVideoSurface" class="relative h-[min(70vh,42rem)] w-full overflow-hidden bg-black">
                                    <iframe
                                        v-if="embedVideoUrl"
                                        :src="embedVideoUrl"
                                        class="absolute inset-0 h-full w-full"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen
                                    ></iframe>
                                    <video
                                        v-else-if="directVideoUrl"
                                        :src="directVideoUrl"
                                        class="absolute inset-0 h-full w-full object-contain"
                                        controls
                                        playsinline
                                    ></video>
                                </div>
                                <div v-else-if="currentImageUrl" class="flex max-h-[calc(100vh-8rem)] min-h-[20rem] items-center justify-center">
                                    <img
                                        :src="currentImageUrl"
                                        :alt="artwork.title"
                                        class="max-h-[calc(100vh-8rem)] w-full object-contain"
                                    >
                                </div>
                                <div v-else-if="showTextSurface" class="flex min-h-[26rem] items-center justify-center bg-[linear-gradient(135deg,#1c1815,#322822)] p-10">
                                    <div class="max-w-2xl text-center text-white">
                                        <p class="text-[11px] uppercase tracking-[0.3em] text-white/45">{{ artwork.art_form_label }}</p>
                                        <h2 class="mt-5 font-serif text-4xl leading-tight">{{ artwork.title }}</h2>
                                        <p class="mt-5 text-sm leading-7 text-white/70">{{ artwork.excerpt || 'Karya berbasis teks dan pertunjukan ditampilkan dengan pendekatan yang lebih naratif.' }}</p>
                                    </div>
                                </div>
                                <div v-else class="flex aspect-[4/5] items-center justify-center bg-neutral-200">
                                    <span class="text-neutral-400 text-lg">Media Belum Tersedia</span>
                                </div>
                            </div>
                        </div>

                        <div v-if="galleryImages.length > 1 && !showVideoSurface" class="rounded-[1.8rem] border border-neutral-200 bg-white/90 p-4 shadow-[0_16px_34px_rgba(30,24,20,0.05)] sm:p-5">
                            <div class="flex items-end justify-between gap-4">
                                <div>
                                    <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Dokumentasi Visual</p>
                                    <p class="mt-2 text-sm text-neutral-600">Pilih gambar untuk mengubah tampilan utama karya.</p>
                                </div>
                                <span class="rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-600">
                                    {{ galleryImages.length }} gambar
                                </span>
                            </div>
                            <div class="mt-4 grid grid-cols-4 gap-2 sm:grid-cols-5 sm:gap-3 lg:grid-cols-4">
                                <button
                                    v-for="(imageUrl, index) in galleryImages"
                                    :key="`${imageUrl}-${index}`"
                                    type="button"
                                    class="overflow-hidden rounded-2xl border transition-all duration-200"
                                    :class="activeImageIndex === index ? 'border-neutral-900 ring-2 ring-neutral-900/10' : 'border-neutral-200 hover:border-neutral-500'"
                                    @click="openImageLightbox(index)"
                                >
                                    <img :src="imageUrl" :alt="`${artwork.title} ${index + 1}`" class="aspect-square h-full w-full object-cover sm:aspect-[4/5]">
                                </button>
                            </div>
                        </div>

                        <div v-if="artwork.description" class="rounded-[1.8rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_18px_40px_rgba(30,24,20,0.05)] sm:p-8">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Tentang Karya</p>
                            <div class="prose prose-sm mt-4 max-w-none prose-neutral text-neutral-700 sm:prose-base" v-html="artwork.description"></div>
                        </div>

                        <div v-if="galleryImages.length > 1 && showVideoSurface" class="rounded-[1.8rem] border border-neutral-200 bg-white/90 p-4 shadow-[0_18px_40px_rgba(30,24,20,0.05)] sm:p-6">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Dokumentasi Visual</p>
                            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <button
                                    v-for="(imageUrl, index) in galleryImages"
                                    :key="`${imageUrl}-${index}`"
                                    type="button"
                                    class="overflow-hidden rounded-2xl"
                                    @click="openImageLightbox(index)"
                                >
                                    <img
                                        :src="imageUrl"
                                        :alt="`${artwork.title} ${index + 1}`"
                                        class="aspect-square w-full object-cover sm:aspect-[4/5]"
                                    >
                                </button>
                            </div>
                        </div>

                        <div v-if="artwork.text_content" class="rounded-[1.8rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_18px_40px_rgba(30,24,20,0.05)] sm:p-8">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Teks Karya</p>
                            <div class="mt-5 whitespace-pre-line font-serif text-lg leading-9 text-neutral-800">{{ artwork.text_content }}</div>
                        </div>
                    </div>

                    <div class="lg:sticky lg:top-28">
                        <div class="rounded-[1.9rem] border border-neutral-200 bg-white/92 p-6 shadow-[0_22px_50px_rgba(30,24,20,0.07)] sm:p-7">
                            <div class="space-y-2">
                                <p class="text-[11px] uppercase tracking-[0.32em] text-neutral-500">Seniman</p>
                                <div class="flex flex-wrap gap-2">
                                    <Link
                                        v-for="artist in artwork.artists"
                                        :key="artist.slug"
                                        :href="`/artists/${artist.slug}`"
                                        class="inline-flex items-center rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-700 transition-colors hover:border-rose-700 hover:text-rose-700"
                                    >
                                        {{ artist.name }}
                                    </Link>
                                </div>
                            </div>
                            <h1 class="mt-5 font-serif text-4xl leading-tight text-neutral-900 md:text-5xl">
                                {{ artwork.title }}
                            </h1>
                            <p class="mt-4 text-sm leading-7 text-neutral-600 md:text-base">
                                {{ artwork.excerpt || 'Karya ini dihadirkan sebagai bagian dari eksplorasi artistik yang memberi ruang untuk pembacaan, pendengaran, atau pengalaman pertunjukan yang lebih lambat.' }}
                            </p>

                            <div class="mt-7 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 p-4">
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Format</p>
                                    <p class="mt-2 text-sm text-neutral-800">{{ artwork.art_form_label || 'Karya Seni' }}</p>
                                </div>
                                <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 p-4">
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Tahun</p>
                                    <p class="mt-2 text-sm text-neutral-800">{{ artwork.year || 'N/A' }}</p>
                                </div>
                                <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 p-4">
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Medium</p>
                                    <p class="mt-2 text-sm text-neutral-800">{{ artwork.medium || 'Mixed Practice' }}</p>
                                </div>
                                <div v-if="artwork.performance_duration" class="rounded-2xl border border-neutral-200 bg-neutral-50/80 p-4">
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Durasi</p>
                                    <p class="mt-2 text-sm text-neutral-800">{{ artwork.performance_duration }}</p>
                                </div>
                                <div v-if="artwork.dimensions" class="rounded-2xl border border-neutral-200 bg-neutral-50/80 p-4">
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Dimensi</p>
                                    <p class="mt-2 text-sm text-neutral-800">{{ artwork.dimensions }}</p>
                                </div>
                                <div v-if="artwork.category" class="rounded-2xl border border-neutral-200 bg-neutral-50/80 p-4">
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Kategori</p>
                                    <p class="mt-2 text-sm text-neutral-800">{{ artwork.category }}</p>
                                </div>
                            </div>

                            <div v-if="artwork.audio_url" class="mt-6 rounded-[1.5rem] border border-neutral-200 bg-neutral-50/80 p-5">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Audio</p>
                                <audio :src="artwork.audio_url" controls class="mt-4 w-full"></audio>
                            </div>

                            <div v-if="artwork.external_embed_url && !showVideoSurface" class="mt-6 rounded-[1.5rem] border border-neutral-200 bg-neutral-50/80 p-5">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Tautan Eksternal</p>
                                <a :href="artwork.external_embed_url" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center rounded-full bg-neutral-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-rose-700">
                                    Buka Karya di Platform Asal
                                </a>
                            </div>

                            <div class="mt-7 flex flex-wrap gap-3">
                                <Link href="/gallery" class="inline-flex items-center rounded-full border border-neutral-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-900 transition-colors hover:border-rose-700 hover:text-rose-700">
                                    Kembali ke Galeri
                                </Link>
                                <Link
                                    v-if="artwork.artists?.length === 1"
                                    :href="`/artists/${artwork.artists[0].slug}`"
                                    class="inline-flex items-center rounded-full bg-neutral-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-rose-700"
                                >
                                    Lihat Profil Seniman
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="relatedArtworks?.length" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="mb-8 flex items-end justify-between gap-6">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Karya Terkait</p>
                    <h2 class="mt-4 font-serif text-3xl text-neutral-900">Karya lain dari jalur pembacaan yang berdekatan.</h2>
                </div>
                <Link href="/gallery" class="text-xs font-semibold uppercase tracking-[0.22em] text-neutral-900 border-b border-neutral-900 pb-1 transition-colors hover:text-rose-700 hover:border-rose-700">
                    Jelajahi Galeri
                </Link>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <Link v-for="item in relatedArtworks" :key="item.id" :href="`/artworks/${item.slug}`" class="group overflow-hidden rounded-[1.6rem] border border-neutral-200 bg-white shadow-[0_18px_40px_rgba(30,24,20,0.05)]">
                    <div class="aspect-[4/5] overflow-hidden bg-neutral-100">
                        <img v-if="item.image_url" :src="item.image_url" :alt="item.title" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-serif text-2xl text-neutral-900">{{ item.title }}</h3>
                        <p class="mt-2 text-[11px] uppercase tracking-[0.2em] text-neutral-500">{{ item.artist_name }}</p>
                        <p class="mt-2 text-sm text-neutral-500">{{ item.year || 'Untitled Year' }}</p>
                    </div>
                </Link>
            </div>
        </section>

        <Teleport to="body">
            <Transition
                enter-active-class="duration-200 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="lightboxOpen"
                    class="fixed inset-0 z-50 bg-neutral-950/90 backdrop-blur-sm"
                    @click="closeImageLightbox"
                />
            </Transition>

            <Transition
                enter-active-class="duration-200 ease-out"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="duration-150 ease-in"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
            >
                <div
                    v-if="lightboxOpen && lightboxImageUrl"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-8"
                    @click.self="closeImageLightbox"
                >
                    <button
                        type="button"
                        class="absolute right-4 top-4 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10 text-2xl text-white transition-colors hover:bg-white/20"
                        @click="closeImageLightbox"
                    >
                        <span class="sr-only">Tutup</span>
                        ×
                    </button>

                    <button
                        v-if="galleryImages.length > 1"
                        type="button"
                        class="absolute left-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-white/10 text-2xl text-white transition-colors hover:bg-white/20"
                        @click.stop="showPreviousImage"
                    >
                        <span class="sr-only">Sebelumnya</span>
                        ‹
                    </button>

                    <div class="max-h-[90vh] max-w-[90vw] overflow-hidden rounded-[1.75rem] border border-white/10 bg-black shadow-[0_24px_80px_rgba(0,0,0,0.45)]">
                        <img
                            :src="lightboxImageUrl"
                            :alt="artwork.title"
                            class="max-h-[90vh] max-w-[90vw] object-contain"
                        >
                    </div>

                    <button
                        v-if="galleryImages.length > 1"
                        type="button"
                        class="absolute right-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-white/10 text-2xl text-white transition-colors hover:bg-white/20"
                        @click.stop="showNextImage"
                    >
                        <span class="sr-only">Berikutnya</span>
                        ›
                    </button>
                </div>
            </Transition>
        </Teleport>
    </AppLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

const props = defineProps({
    artwork: Object,
    relatedArtworks: Array,
});

const activeImageIndex = ref(0);
const lightboxOpen = ref(false);

const galleryImages = computed(() => {
    if (props.artwork?.image_urls?.length) {
        return props.artwork.image_urls;
    }

    return props.artwork?.image_url ? [props.artwork.image_url] : [];
});

const currentImageUrl = computed(() => galleryImages.value[activeImageIndex.value] || galleryImages.value[0] || null);
const lightboxImageUrl = computed(() => galleryImages.value[activeImageIndex.value] || null);

const directVideoUrl = computed(() => {
    const candidates = [props.artwork?.video_url, props.artwork?.external_embed_url].filter(Boolean);
    const direct = candidates.find((url) => /\.(mp4|webm|ogg)$/i.test(url));
    return direct || null;
});

const embedVideoUrl = computed(() => {
    const url = props.artwork?.external_embed_url || props.artwork?.video_url;

    if (!url) {
        return null;
    }

    if (url.includes('youtube.com/watch?v=')) {
        return `https://www.youtube.com/embed/${url.split('v=')[1].split('&')[0]}`;
    }

    if (url.includes('youtu.be/')) {
        return `https://www.youtube.com/embed/${url.split('youtu.be/')[1].split('?')[0]}`;
    }

    if (url.includes('vimeo.com/')) {
        return `https://player.vimeo.com/video/${url.split('vimeo.com/')[1].split('?')[0]}`;
    }

    return null;
});

const showVideoSurface = computed(() => Boolean(directVideoUrl.value || embedVideoUrl.value));
const showTextSurface = computed(() => ['poetry', 'drama', 'music', 'text'].includes(props.artwork?.art_form));

const openImageLightbox = (index) => {
    activeImageIndex.value = index;
    lightboxOpen.value = true;
};

const closeImageLightbox = () => {
    lightboxOpen.value = false;
};

const showPreviousImage = () => {
    if (!galleryImages.value.length) {
        return;
    }

    activeImageIndex.value = (activeImageIndex.value - 1 + galleryImages.value.length) % galleryImages.value.length;
};

const showNextImage = () => {
    if (!galleryImages.value.length) {
        return;
    }

    activeImageIndex.value = (activeImageIndex.value + 1) % galleryImages.value.length;
};
</script>
