<template>
    <AppLayout>
        <section class="relative overflow-hidden border-b border-neutral-200 bg-[radial-gradient(circle_at_top_left,#e7d8c4_0%,#f6f0e6_42%,#fbfaf7_100%)]">
            <div class="pointer-events-none absolute inset-0 opacity-70">
                <div class="absolute left-[-3rem] top-10 h-48 w-48 rounded-full bg-amber-200/40 blur-3xl"></div>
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

                    <div v-if="featuredArtwork" class="rounded-[2rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_50px_rgba(30,24,20,0.06)] backdrop-blur-sm">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Karya Sorotan</p>
                        <div class="mt-5 grid gap-5 sm:grid-cols-[0.8fr_1fr] sm:items-center">
                            <div class="overflow-hidden rounded-[1.5rem] bg-neutral-100">
                                <img
                                    v-if="featuredArtwork.image_url"
                                    :src="featuredArtwork.image_url"
                                    :alt="featuredArtwork.title"
                                    class="aspect-[4/5] h-full w-full object-cover"
                                >
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-neutral-500">{{ featuredArtwork.artist_name }}</p>
                                <h2 class="mt-3 font-serif text-3xl text-neutral-900">{{ featuredArtwork.title }}</h2>
                                <p class="mt-3 text-sm leading-7 text-neutral-600">{{ featuredArtwork.medium }}<span v-if="featuredArtwork.year">, {{ featuredArtwork.year }}</span></p>
                                <Link :href="`/artworks/${featuredArtwork.slug}`" class="mt-5 inline-flex items-center rounded-full bg-neutral-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-rose-700">
                                    Buka Karya
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div v-if="artworks.data.length === 0" class="text-center text-neutral-500 py-32">
                <p class="text-xl font-serif">Koleksi sedang dipersiapkan.</p>
                <p class="mt-2 text-sm tracking-wide">Silakan kembali lagi nanti.</p>
            </div>

            <div v-else>
                <div class="mb-10 grid gap-5 rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_18px_40px_rgba(30,24,20,0.04)] lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-end">
                    <div class="max-w-3xl">
                        <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Daftar Karya</p>
                        <h2 class="mt-4 font-serif text-3xl text-neutral-900 md:text-4xl">Jelajahi karya berdasarkan medium, kategori, dan nama seniman.</h2>
                        <p class="mt-4 text-sm leading-7 text-neutral-600">
                            Struktur galeri dibuat ringkas agar pengunjung lebih mudah membaca informasi utama dan masuk ke detail karya yang relevan.
                        </p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                        <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 px-4 py-4">
                            <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Total Karya</p>
                            <p class="mt-2 font-serif text-2xl text-neutral-900">{{ artworks.total ?? artworks.data.length }}</p>
                        </div>
                        <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 px-4 py-4">
                            <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Kategori Aktif</p>
                            <p class="mt-2 font-serif text-2xl text-neutral-900">{{ categories.length }}</p>
                        </div>
                        <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 px-4 py-4">
                            <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Filter</p>
                            <p class="mt-2 text-sm font-semibold uppercase tracking-[0.18em] text-neutral-700">{{ selectedCategory || 'Semua' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-10 flex flex-col gap-4 rounded-[1.75rem] border border-neutral-200 bg-white/90 p-5 shadow-[0_18px_40px_rgba(30,24,20,0.04)] lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Filter Kategori</p>
                        <p class="mt-2 text-sm leading-7 text-neutral-600">Pilih satu kategori untuk menyederhanakan pembacaan koleksi, atau tetap di semua agar bisa menjelajah lebih bebas.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <Link
                            :href="galleryHref()"
                            class="rounded-full border px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] transition-colors"
                            :class="selectedCategory ? 'border-neutral-200 text-neutral-500 hover:border-neutral-900 hover:text-neutral-900' : 'border-neutral-900 bg-neutral-900 text-white'"
                        >
                            Semua
                        </Link>
                        <Link
                            v-for="category in categories"
                            :key="category.id"
                            :href="galleryHref(category.slug)"
                            class="rounded-full border px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] transition-colors"
                            :class="selectedCategory === category.slug ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 text-neutral-500 hover:border-neutral-900 hover:text-neutral-900'"
                        >
                            {{ category.name }}
                        </Link>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-12">
                    <article
                        v-for="(art, index) in artworks.data"
                        :key="art.id"
                        class="group overflow-hidden rounded-[1.8rem] border border-neutral-200 bg-white shadow-[0_18px_40px_rgba(30,24,20,0.05)]"
                        :class="cardClass(index)"
                    >
                        <Link :href="`/artworks/${art.slug}`" class="block">
                            <div class="relative overflow-hidden bg-neutral-100" :class="mediaClass(index)">
                                <img
                                    v-if="art.image_url"
                                    :src="art.image_url"
                                    :alt="art.title"
                                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                    loading="lazy"
                                >
                                <div v-else class="flex h-full w-full items-center justify-center bg-[linear-gradient(135deg,#201b17,#342920)] p-6 text-center">
                                    <div class="max-w-xs text-white">
                                        <p class="text-[11px] uppercase tracking-[0.24em] text-white/50">{{ art.art_form || 'multiformat' }}</p>
                                        <h3 class="mt-4 font-serif text-2xl">{{ art.title }}</h3>
                                        <p class="mt-3 text-sm leading-6 text-white/70">Karya ini ditampilkan dalam format non-visual atau lintas media.</p>
                                    </div>
                                </div>
                                <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(15,12,10,0.04),rgba(15,12,10,0.52))]"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-white/65">{{ art.artist_name }}</p>
                                    <h3 class="mt-2 font-serif text-2xl">{{ art.title }}</h3>
                                </div>
                            </div>
                        </Link>

                        <div class="grid gap-4 p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-lg font-serif text-neutral-900">{{ art.title }}<span v-if="art.year">, {{ art.year }}</span></p>
                                    <p class="mt-2 text-xs uppercase tracking-[0.2em] text-neutral-400">{{ art.medium }}</p>
                                    <p v-if="art.category_name" class="mt-3 inline-flex rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-600">{{ art.category_name }}</p>
                                </div>
                                <span class="rounded-full bg-neutral-100 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-600">
                                    {{ index === 0 ? 'Sorotan' : 'Koleksi' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-4 border-t border-neutral-200 pt-4">
                                <Link :href="`/artists/${art.artist_slug}`" class="text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900 transition-colors hover:text-rose-700">
                                    {{ art.artist_name }}
                                </Link>
                                <Link :href="`/artworks/${art.slug}`" class="inline-flex items-center text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900 border-b border-neutral-900 pb-1 transition-colors hover:text-rose-700 hover:border-rose-700">
                                    Lihat Detail
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="mt-20 flex justify-center pb-12" v-if="artworks.last_page > 1">
                    <nav class="flex items-center space-x-2">
                        <Link
                            v-for="(link, index) in artworks.links"
                            :key="index"
                            :href="link.url || undefined"
                            class="px-4 py-2 text-sm border transition-colors duration-200"
                            :class="{
                                'bg-neutral-900 text-white border-neutral-900': link.active,
                                'text-neutral-600 border-neutral-200 hover:border-neutral-900 hover:text-neutral-900': !link.active && link.url,
                                'text-neutral-400 border-neutral-200 cursor-not-allowed': !link.url
                            }"
                            :as="link.url ? 'a' : 'span'"
                            v-html="link.label"
                        />
                    </nav>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

defineProps({
    artworks: Object,
    featuredArtwork: Object,
    categories: Array,
    pageSettings: Object,
    selectedCategory: String,
});

const cardClass = (index) => {
    if (index === 0) {
        return 'xl:col-span-7';
    }

    if (index === 1 || index === 2) {
        return 'xl:col-span-5';
    }

    return 'xl:col-span-4';
};

const mediaClass = (index) => {
    if (index === 0) {
        return 'aspect-[16/10]';
    }

    return 'aspect-[4/5]';
};

const galleryHref = (categorySlug = null) => {
    if (!categorySlug) {
        return '/gallery';
    }

    return `/gallery?category=${encodeURIComponent(categorySlug)}`;
};
</script>
