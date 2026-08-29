<template>
    <AppLayout>
        <section class="border-b border-neutral-200 bg-[linear-gradient(180deg,#f7f2e9_0%,#fbfaf7_100%)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-18">
                <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.34em] text-neutral-400">{{ pageSettings?.eyebrow || 'Jurnal' }}</p>
                        <h1 class="mt-5 font-serif text-4xl leading-tight text-neutral-900 md:text-6xl">{{ pageSettings?.title || 'Tulisan, liputan, dan catatan yang memperluas pengalaman sebuah karya dan peristiwa seni.' }}</h1>
                        <p class="mt-5 max-w-xl text-sm leading-7 text-neutral-600 md:text-base">
                            {{ pageSettings?.description || 'Halaman jurnal menampung artikel, berita, dan refleksi yang mendampingi program, karya, dan kegiatan yang telah berlangsung.' }}
                        </p>
                    </div>

                    <Link v-if="featuredPost" :href="`/journal/${featuredPost.slug}`" class="group overflow-hidden rounded-[2rem] border border-neutral-200 bg-white shadow-[0_22px_50px_rgba(30,24,20,0.06)]">
                        <div class="aspect-[16/10] overflow-hidden bg-neutral-100">
                            <img v-if="featuredPost.image_url" :src="featuredPost.image_url" :alt="featuredPost.title" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="p-6">
                            <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Tulisan Sorotan</p>
                            <h2 class="mt-4 font-serif text-3xl text-neutral-900">{{ featuredPost.title }}</h2>
                            <p class="mt-3 text-sm leading-7 text-neutral-600">{{ featuredPost.excerpt || 'Buka artikel untuk membaca narasi lengkapnya.' }}</p>
                            <p class="mt-4 text-xs uppercase tracking-[0.2em] text-neutral-500">{{ featuredPost.published_at }}<span v-if="featuredPost.author_name"> · {{ featuredPost.author_name }}</span></p>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div v-if="posts.data.length === 0" class="text-center text-neutral-500 py-16">
                <p class="text-lg font-serif">Belum ada jurnal yang dipublikasikan.</p>
            </div>

            <div v-else>
                <div class="mb-10 grid gap-5 rounded-[1.9rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_18px_40px_rgba(30,24,20,0.04)] lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-end">
                    <div class="max-w-3xl">
                        <p class="text-[11px] uppercase tracking-[0.3em] text-neutral-400">Daftar Tulisan</p>
                        <h2 class="mt-4 font-serif text-3xl text-neutral-900 md:text-4xl">Baca artikel, berita, dan catatan yang tersusun rapi dalam satu alur editorial.</h2>
                        <p class="mt-4 text-sm leading-7 text-neutral-600">
                            Informasi utama ditampilkan lebih dulu agar pembaca mudah memilih tulisan yang ingin dibuka tanpa terdistraksi elemen yang tidak perlu.
                        </p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 px-4 py-4">
                            <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Total Tulisan</p>
                            <p class="mt-2 font-serif text-2xl text-neutral-900">{{ posts.total ?? posts.data.length }}</p>
                        </div>
                        <div class="rounded-2xl border border-neutral-200 bg-neutral-50/80 px-4 py-4">
                            <p class="text-[10px] uppercase tracking-[0.22em] text-neutral-400">Sorotan</p>
                            <p class="mt-2 text-sm font-semibold uppercase tracking-[0.18em] text-neutral-700">{{ featuredPost ? 'Ada' : 'Belum ada' }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <article v-for="post in posts.data" :key="post.id" class="group overflow-hidden rounded-[1.8rem] border border-neutral-200 bg-white shadow-[0_18px_40px_rgba(30,24,20,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_rgba(30,24,20,0.08)]">
                        <Link :href="`/journal/${post.slug}`" class="block flex-1">
                            <div class="relative overflow-hidden bg-neutral-100 aspect-[16/10]">
                                <img 
                                    v-if="post.image_url" 
                                    :src="post.image_url" 
                                    :alt="post.title" 
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                >
                                <div v-else class="w-full h-full flex items-center justify-center bg-neutral-200">
                                    <span class="text-neutral-400 text-sm">Gambar belum tersedia</span>
                                </div>
                                <div v-if="post.category" class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-neutral-900 shadow-sm backdrop-blur-sm">
                                    {{ post.category }}
                                </div>
                            </div>
                            
                            <div class="flex h-full min-h-[17rem] flex-col justify-between p-6">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 text-[11px] text-neutral-500 uppercase tracking-[0.2em]">
                                        <span>{{ post.published_at }}</span>
                                        <span>{{ post.author_name }}</span>
                                        <span class="text-rose-600 font-semibold">{{ post.post_type.replace('_', ' ') }}</span>
                                    </div>
                                    <h3 class="mt-4 text-2xl font-serif text-neutral-900 group-hover:text-rose-700 transition-colors leading-snug">
                                        {{ post.title }}
                                    </h3>
                                    <p class="mt-4 text-sm text-neutral-600 line-clamp-4 leading-7">
                                        {{ post.excerpt || 'Baca artikel lengkapnya.' }}
                                    </p>
                                </div>
                                
                                <div class="mt-6 flex items-center justify-between border-t border-neutral-200 pt-4">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-neutral-400">Lanjut baca</span>
                                    <span class="inline-flex items-center text-xs tracking-widest uppercase font-semibold text-neutral-900 group-hover:text-rose-700 transition-colors">
                                        Baca Artikel <span class="ml-2 transition-transform group-hover:translate-x-1">&rarr;</span>
                                    </span>
                                </div>
                            </div>
                        </Link>
                    </article>
                </div>
            </div>

            <div class="mt-20 pt-10 flex border-t border-neutral-200 items-center justify-between" v-if="posts.links && posts.links.length > 3">
                <div class="flex-1 flex justify-between">
                    <Link v-if="posts.prev_page_url" :href="posts.prev_page_url" class="relative inline-flex items-center px-4 py-2 border border-neutral-300 text-sm font-medium text-neutral-700 bg-white hover:bg-neutral-50 transition-colors">Sebelumnya</Link>
                    <span v-else></span>
                    <Link v-if="posts.next_page_url" :href="posts.next_page_url" class="relative inline-flex items-center px-4 py-2 border border-neutral-300 text-sm font-medium text-neutral-700 bg-white hover:bg-neutral-50 transition-colors">Berikutnya</Link>
                </div>
            </div>
            
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

const props = defineProps({
    posts: Object,
    featuredPost: Object,
    pageSettings: Object,
});
</script>
