<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-18">
            <div class="mb-10">
                <Link href="/artists" class="inline-flex items-center text-sm tracking-widest uppercase text-neutral-500 hover:text-rose-700 transition-colors">
                    <span class="mr-2">&larr;</span> Kembali ke Daftar Seniman
                </Link>
            </div>

            <div class="grid grid-cols-1 gap-8 xl:grid-cols-[22rem_minmax(0,1fr)] xl:items-start">
                <div class="space-y-6 xl:sticky xl:top-28">
                    <div class="overflow-hidden rounded-[2rem] border border-neutral-200 bg-white p-4 shadow-[0_20px_45px_rgba(30,24,20,0.05)]">
                        <div class="relative overflow-hidden bg-neutral-100 aspect-square rounded-[1.5rem]">
                        <img 
                            v-if="artist.profile_picture_url" 
                            :src="artist.profile_picture_url" 
                            :alt="artist.name" 
                            class="w-full h-full object-cover"
                        >
                        <div v-else class="w-full h-full flex items-center justify-center bg-neutral-200">
                            <span class="text-neutral-400">Foto belum tersedia</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_45px_rgba(30,24,20,0.05)]">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Profil Seniman</p>
                        <h1 class="mt-4 text-3xl font-serif text-neutral-900 md:text-4xl">{{ artist.name }}</h1>

                        <div class="mt-6 space-y-4 text-sm text-neutral-600">
                            <div v-if="artist.instagram_url">
                                <a :href="artist.instagram_url" target="_blank" class="flex items-center hover:text-rose-700 transition-colors">
                                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    Instagram
                                </a>
                            </div>
                            <div v-if="artist.website_url">
                                <a :href="artist.website_url" target="_blank" class="flex items-center hover:text-rose-700 transition-colors">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                    Situs atau Portofolio
                                </a>
                            </div>
                            <div v-if="artist.cv_url" class="pt-4 mt-4 border-t border-neutral-200">
                                <a :href="artist.cv_url" target="_blank" class="inline-flex py-2 px-4 shadow-sm text-sm font-medium rounded-md text-white bg-neutral-900 border border-transparent hover:bg-rose-700 transition-colors">
                                    Unduh CV / Portofolio
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_45px_rgba(30,24,20,0.05)] sm:p-8">
                        <div class="prose prose-neutral max-w-none prose-p:leading-8 prose-p:text-neutral-600 prose-headings:font-serif prose-headings:text-neutral-900 lg:prose-lg">
                        <template v-if="artist.biography">
                            <h3>Biografi dan Perjalanan Praktik</h3>
                            <div v-html="artist.biography" class="whitespace-pre-line"></div>
                        </template>

                        <template v-if="artist.philosophy">
                            <h3 class="mt-12">Pendekatan Artistik</h3>
                            <div v-html="artist.philosophy" class="whitespace-pre-line italic border-l-4 border-neutral-300 pl-6 text-neutral-500"></div>
                        </template>
                        </div>
                    </div>
                    
                    <div class="rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_45px_rgba(30,24,20,0.05)] sm:p-8">
                        <div class="mb-8 flex flex-col gap-4 border-b border-neutral-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Karya Seniman</p>
                                <h2 class="mt-4 text-3xl font-serif text-neutral-900">Galeri karya dari seniman ini.</h2>
                            </div>
                            <span class="rounded-full border border-neutral-200 bg-neutral-50 px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-600">
                                {{ artworks.length }} karya
                            </span>
                        </div>
                        
                        <div v-if="artworks.length === 0" class="text-center text-neutral-500 py-8">
                            Belum ada karya yang diunggah untuk seniman ini.
                        </div>

                        <div v-else class="grid gap-6 md:grid-cols-2">
                            <div v-for="art in artworks" :key="art.id" class="group">
                                <Link :href="`/artworks/${art.slug}`" class="block overflow-hidden rounded-[1.6rem] border border-neutral-200 bg-neutral-50">
                                    <img 
                                        v-if="art.image_url" 
                                        :src="art.image_url" 
                                        :alt="art.title" 
                                        class="aspect-[4/5] w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                    >
                                    <div v-else class="flex aspect-[4/5] items-center justify-center bg-neutral-200 text-neutral-400">
                                        Gambar belum tersedia
                                    </div>
                                </Link>
                                <div class="pt-4">
                                    <h3 class="text-xl font-serif text-neutral-900">{{ art.title }}</h3>
                                    <p class="mt-2 text-sm text-neutral-600">{{ art.medium }}<span v-if="art.year">, {{ art.year }}</span></p>
                                    <Link :href="`/artworks/${art.slug}`" class="mt-4 inline-flex items-center text-xs font-semibold uppercase tracking-[0.18em] text-neutral-900 border-b border-neutral-900 pb-1 hover:text-rose-700 hover:border-rose-700 transition-colors">
                                        Lihat Detail Karya
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

const props = defineProps({
    artist: Object,
    artworks: Array,
});
</script>
