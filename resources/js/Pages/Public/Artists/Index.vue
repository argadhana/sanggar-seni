<template>
    <AppLayout>
        <section class="relative overflow-hidden border-b border-neutral-200 bg-[radial-gradient(circle_at_top_right,#efe2d4_0%,#f7f2e9_42%,#fbfaf7_100%)]">
            <div
                v-if="featuredArtist?.profile_picture_url"
                class="absolute inset-y-0 right-0 hidden w-[42%] opacity-[0.14] lg:block"
                :style="{ backgroundImage: `url(${featuredArtist.profile_picture_url})`, backgroundSize: 'cover', backgroundPosition: 'center' }"
            ></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-18">
                <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.34em] text-neutral-400">{{ pageSettings?.eyebrow || 'Daftar Seniman' }}</p>
                        <h1 class="mt-5 font-serif text-4xl leading-tight text-neutral-900 md:text-6xl">{{ pageSettings?.title || 'Seniman yang membentuk ritme dan identitas ruang pamer digital ini.' }}</h1>
                        <p class="mt-5 max-w-xl text-sm leading-7 text-neutral-600 md:text-base">
                            {{ pageSettings?.description || 'Halaman ini dirancang agar pengunjung tidak hanya melihat nama, tetapi juga mengenali pendekatan, bahasa visual, dan karakter tiap seniman.' }}
                        </p>
                    </div>

                    <div v-if="featuredArtist" class="relative rounded-[2rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_50px_rgba(30,24,20,0.06)] backdrop-blur-sm">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Seniman Sorotan</p>
                        <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-start">
                            <img v-if="featuredArtist.profile_picture_url" :src="featuredArtist.profile_picture_url" :alt="featuredArtist.name" class="h-28 w-28 rounded-full object-cover ring-1 ring-neutral-200">
                            <div class="min-w-0">
                                <h2 class="font-serif text-3xl text-neutral-900">{{ featuredArtist.name }}</h2>
                                <p class="mt-3 text-sm leading-7 text-neutral-600">{{ featuredArtist.biography }}</p>
                                <Link :href="`/artists/${featuredArtist.slug}`" class="mt-4 inline-flex items-center text-xs font-semibold uppercase tracking-[0.22em] text-neutral-900 border-b border-neutral-900 pb-1 transition-colors hover:text-rose-700 hover:border-rose-700">
                                    Buka Profil
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div v-if="artists.length === 0" class="text-center text-neutral-500 py-16">
                <p class="text-lg font-serif">Belum ada profil seniman yang dipublikasikan.</p>
            </div>

            <div v-else>
                <div class="mb-10 grid gap-5 rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_18px_40px_rgba(30,24,20,0.04)] lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-end">
                    <div class="max-w-3xl">
                        <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Daftar Seniman</p>
                        <h2 class="mt-4 font-serif text-3xl text-neutral-900 md:text-4xl">Temukan profil seniman yang terlibat dalam karya, program, dan kegiatan di situs ini.</h2>
                        <p class="mt-4 text-sm leading-7 text-neutral-600">
                            Setiap profil diringkas agar pengunjung dapat mengenali nama, foto, dan gambaran praktik artistiknya dengan cepat.
                        </p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 px-4 py-4">
                            <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Total Seniman</p>
                            <p class="mt-2 font-serif text-2xl text-neutral-900">{{ artists.length }}</p>
                        </div>
                        <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 px-4 py-4">
                            <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Spotlight</p>
                            <p class="mt-2 text-sm font-semibold uppercase tracking-[0.18em] text-neutral-700">{{ featuredArtist ? featuredArtist.name : 'Belum ada' }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <div v-for="artist in artists" :key="artist.id" class="group">
                        <Link :href="`/artists/${artist.slug}`" class="block overflow-hidden rounded-[1.8rem] border border-neutral-200 bg-white shadow-[0_18px_40px_rgba(30,24,20,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_rgba(30,24,20,0.08)]">
                            <div class="relative overflow-hidden bg-neutral-100 aspect-[4/5]">
                                <img 
                                    v-if="artist.profile_picture_url" 
                                    :src="artist.profile_picture_url" 
                                    :alt="artist.name" 
                                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                >
                                <div v-else class="w-full h-full flex items-center justify-center bg-neutral-200">
                                    <span class="text-neutral-400 text-sm">Foto belum tersedia</span>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <h3 class="text-2xl font-serif text-neutral-900 transition-colors group-hover:text-rose-700">
                                    {{ artist.name }}
                                </h3>
                                <p class="mt-4 text-sm leading-7 text-neutral-600 line-clamp-4">
                                    {{ artist.biography || 'Profil belum tersedia.' }}
                                </p>
                                
                                <div class="mt-6 flex items-center justify-between border-t border-neutral-200 pt-4">
                                    <span class="text-[10px] uppercase tracking-[0.2em] text-neutral-400">Profil lengkap</span>
                                    <span class="inline-block text-xs font-semibold tracking-[0.22em] uppercase text-neutral-900 border-b border-neutral-900 pb-1 transition-colors group-hover:border-rose-700 group-hover:text-rose-700">
                                        Lihat Profil
                                    </span>
                                </div>
                            </div>
                        </Link>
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
    artists: Array,
    featuredArtist: Object,
    pageSettings: Object,
});
</script>
