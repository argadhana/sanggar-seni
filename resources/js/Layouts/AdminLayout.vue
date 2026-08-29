<template>
    <div class="min-h-screen bg-[#161616] text-white">
        <div class="flex min-h-screen">
            <aside
                class="fixed inset-y-0 left-0 z-40 w-64 border-r border-white/10 bg-[#111111]/95 backdrop-blur-md transition-transform duration-200 lg:translate-x-0"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            >
                <div class="flex h-full flex-col">
                    <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.28em] text-white/40">CMS</p>
                            <h1 class="mt-1 text-base font-semibold text-white">Sanggar Seni Samudra</h1>
                        </div>
                        <button
                            type="button"
                            class="rounded-full border border-white/10 px-2 py-1 text-xs text-white/70 lg:hidden"
                            @click="sidebarOpen = false"
                        >
                            Tutup
                        </button>
                    </div>

                    <nav class="flex-1 space-y-8 overflow-y-auto px-4 py-5">
                        <div>
                            <p class="px-3 text-[10px] uppercase tracking-[0.28em] text-white/35">Utama</p>
                            <div class="mt-3 space-y-1">
                                <Link :href="route('admin.dashboard')" :class="navClass('admin.dashboard')">Dashboard</Link>
                            </div>
                        </div>

                        <div>
                            <p class="px-3 text-[10px] uppercase tracking-[0.28em] text-white/35">Pengaturan Halaman</p>
                            <div class="mt-3 space-y-1">
                                <Link :href="route('admin.homepage.edit')" :class="navClass('admin.homepage')">Beranda</Link>
                                <Link :href="route('admin.gallery-page.edit')" :class="navClass('admin.gallery-page')">Galeri</Link>
                                <Link :href="route('admin.artist-page.edit')" :class="navClass('admin.artist-page')">Seniman</Link>
                                <Link :href="route('admin.event-page.edit')" :class="navClass('admin.event-page')">Agenda</Link>
                                <Link :href="route('admin.journal-page.edit')" :class="navClass('admin.journal-page')">Jurnal</Link>
                            </div>
                        </div>

                        <div>
                            <p class="px-3 text-[10px] uppercase tracking-[0.28em] text-white/35">Konten</p>
                            <div class="mt-3 space-y-1">
                                <Link :href="route('admin.artworks.index')" :class="navClass('admin.artworks')">Karya</Link>
                                <Link :href="route('admin.artists.index')" :class="navClass('admin.artists')">Seniman</Link>
                                <Link :href="route('admin.events.index')" :class="navClass('admin.events')">Agenda</Link>
                                <Link :href="route('admin.posts.index')" :class="navClass('admin.posts')">Jurnal</Link>
                            </div>
                        </div>
                    </nav>

                    <div class="space-y-3 border-t border-white/10 px-4 py-4">
                        <a
                            href="/"
                            target="_blank"
                            class="flex items-center justify-between rounded-2xl border border-white/10 px-4 py-3 text-sm text-white/75 transition hover:border-white/20 hover:bg-white/5 hover:text-white"
                        >
                            <span>Lihat Situs</span>
                            <span class="text-xs text-white/35">Publik</span>
                        </a>

                        <Link
                            :href="route('admin.logout')"
                            method="post"
                            as="button"
                            class="w-full rounded-2xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-left text-sm font-medium text-rose-100 transition hover:border-rose-400/30 hover:bg-rose-500/20"
                        >
                            Keluar
                        </Link>
                    </div>
                </div>
            </aside>

            <div class="flex min-h-screen flex-1 flex-col lg:pl-64">
                <header class="sticky top-0 z-30 border-b border-white/10 bg-[#161616]/88 backdrop-blur-md">
                    <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                class="rounded-2xl border border-white/10 px-3 py-2 text-sm text-white/80 transition hover:border-white/20 hover:bg-white/5 lg:hidden"
                                @click="sidebarOpen = true"
                            >
                                Menu
                            </button>
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Dashboard CMS</p>
                                <h2 class="mt-1 text-xl font-semibold text-white">
                                    <slot name="header">Panel Admin</slot>
                                </h2>
                            </div>
                        </div>

                        <div class="hidden items-center gap-3 sm:flex">
                            <a
                                href="/"
                                target="_blank"
                                class="rounded-full border border-white/10 px-4 py-2 text-sm text-white/75 transition hover:border-white/20 hover:bg-white/5 hover:text-white"
                            >
                                Lihat Situs
                            </a>
                        </div>
                    </div>
                </header>

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <slot />
                </main>
            </div>
        </div>

        <button
            v-if="sidebarOpen"
            type="button"
            class="fixed inset-0 z-30 bg-black/50 lg:hidden"
            @click="sidebarOpen = false"
        ></button>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const sidebarOpen = ref(false);

const navClass = (prefix) => {
    const current = page.component || '';
    const active = current.startsWith(prefix);

    return [
        'flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm transition',
        active
            ? 'bg-white text-neutral-950 shadow-sm'
            : 'text-white/72 hover:bg-white/5 hover:text-white',
    ];
};
</script>
