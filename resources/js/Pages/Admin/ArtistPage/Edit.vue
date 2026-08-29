<template>
    <AdminLayout>
        <template #header>
            Halaman Seniman
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-gray-700 bg-gray-800/70 p-6 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">Pengaturan Halaman Seniman</h2>
                <p class="mt-2 text-sm text-gray-400">Atur banner, narasi, dan spotlight artist khusus untuk halaman seniman.</p>
            </div>
            <Link href="/artists" class="inline-flex items-center text-sm text-gray-400 transition-colors hover:text-white">
                Lihat Halaman Seniman
            </Link>
        </div>

        <div v-if="$page.props.flash?.message" class="mb-6 rounded-xl border border-green-800 bg-green-900/40 px-4 py-3 text-sm text-green-300">
            {{ $page.props.flash.message }}
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
            <div class="rounded-2xl border border-gray-700 bg-gray-800 p-6 shadow-sm">
                <form @submit.prevent="submit" class="space-y-8">
                    <div>
                        <h3 class="text-lg font-semibold text-white">Banner Halaman</h3>
                        <p class="mt-1 text-sm text-gray-400">Konten ini tampil di header halaman seniman, terpisah dari beranda.</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Eyebrow</label>
                            <input v-model="form.artists_page_eyebrow" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.artists_page_eyebrow" class="mt-1 text-sm text-red-500">{{ form.errors.artists_page_eyebrow }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Spotlight Seniman</label>
                            <select v-model="form.artists_page_spotlight_artist_id" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Otomatis dari seniman terbaru</option>
                                <option v-for="artist in publishedArtists" :key="artist.id" :value="artist.id">{{ artist.label }}</option>
                            </select>
                            <p v-if="form.errors.artists_page_spotlight_artist_id" class="mt-1 text-sm text-red-500">{{ form.errors.artists_page_spotlight_artist_id }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Judul Banner</label>
                        <input v-model="form.artists_page_title" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        <p v-if="form.errors.artists_page_title" class="mt-1 text-sm text-red-500">{{ form.errors.artists_page_title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Deskripsi Banner</label>
                        <textarea v-model="form.artists_page_description" rows="5" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                        <p v-if="form.errors.artists_page_description" class="mt-1 text-sm text-red-500">{{ form.errors.artists_page_description }}</p>
                    </div>

                    <div class="flex justify-end border-t border-gray-700 pt-5">
                        <button type="submit" :disabled="form.processing" class="inline-flex justify-center rounded-md border border-transparent bg-rose-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 focus:ring-offset-gray-900">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-gray-700 bg-gray-800 p-6">
                    <p class="text-xs uppercase tracking-[0.24em] text-gray-500">Preview Banner</p>
                    <p class="mt-4 text-xs uppercase tracking-[0.22em] text-rose-300">{{ form.artists_page_eyebrow || 'Daftar Seniman' }}</p>
                    <h3 class="mt-4 font-serif text-3xl text-white">{{ form.artists_page_title || 'Judul halaman seniman.' }}</h3>
                    <p class="mt-4 text-sm leading-7 text-gray-300">{{ form.artists_page_description || 'Deskripsi halaman seniman akan tampil di sini.' }}</p>
                </div>

                <div class="rounded-2xl border border-gray-700 bg-gray-800 p-6">
                    <h3 class="text-lg font-semibold text-white">Catatan</h3>
                    <ul class="mt-4 space-y-3 text-sm leading-6 text-gray-300">
                        <li>Spotlight artist di sini tidak lagi terikat ke pengaturan beranda.</li>
                        <li>Background ambience halaman seniman tetap mengikuti foto dari spotlight artist yang dipilih.</li>
                        <li>Jika spotlight dikosongkan, sistem akan fallback ke seniman published terbaru.</li>
                    </ul>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    settings: Object,
    artists: Array,
});

const form = useForm({
    artists_page_eyebrow: props.settings.artists_page_eyebrow ?? '',
    artists_page_title: props.settings.artists_page_title ?? '',
    artists_page_description: props.settings.artists_page_description ?? '',
    artists_page_spotlight_artist_id: props.settings.artists_page_spotlight_artist_id ?? null,
});

const publishedArtists = computed(() => props.artists.filter((item) => item.status === 'published'));

const submit = () => {
    form.put(route('admin.artist-page.update'));
};
</script>
