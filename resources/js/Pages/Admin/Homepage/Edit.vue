<template>
    <AdminLayout>
        <template #header>
            Beranda
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-gray-700 bg-gray-800/70 p-6 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">Pengaturan Beranda</h2>
                <p class="mt-2 text-sm text-gray-400">Atur teks hero dan pilih konten mana yang ingin dijadikan spotlight di landing page.</p>
            </div>
            <Link href="/" class="inline-flex items-center text-sm text-gray-400 transition-colors hover:text-white">
                Lihat Beranda
            </Link>
        </div>

        <div v-if="$page.props.flash?.message" class="mb-6 rounded-xl border border-green-800 bg-green-900/40 px-4 py-3 text-sm text-green-300">
            {{ $page.props.flash.message }}
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-2xl border border-gray-700 bg-gray-800 p-6 shadow-sm">
                <form @submit.prevent="submit" class="space-y-8">
                    <div>
                        <h3 class="text-lg font-semibold text-white">Identitas Situs</h3>
                        <p class="mt-1 text-sm text-gray-400">Nama situs ini akan dipakai di header, footer, dan title browser pada area user.</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Nama Situs</label>
                            <input v-model="form.site_name" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.site_name" class="mt-1 text-sm text-red-500">{{ form.errors.site_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Tagline</label>
                            <input v-model="form.site_tagline" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.site_tagline" class="mt-1 text-sm text-red-500">{{ form.errors.site_tagline }}</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-white">Halaman Kontak</h3>
                        <p class="mt-1 text-sm text-gray-400">Informasi ini akan tampil di halaman kontak publik dan area footer bila nanti dipakai ulang.</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Eyebrow Kontak</label>
                            <input v-model="form.contact_eyebrow" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.contact_eyebrow" class="mt-1 text-sm text-red-500">{{ form.errors.contact_eyebrow }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Judul Kontak</label>
                            <input v-model="form.contact_title" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.contact_title" class="mt-1 text-sm text-red-500">{{ form.errors.contact_title }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Deskripsi Kontak</label>
                        <textarea v-model="form.contact_description" rows="4" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                        <p v-if="form.errors.contact_description" class="mt-1 text-sm text-red-500">{{ form.errors.contact_description }}</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Email</label>
                            <input v-model="form.contact_email" type="email" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.contact_email" class="mt-1 text-sm text-red-500">{{ form.errors.contact_email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Telepon</label>
                            <input v-model="form.contact_phone" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.contact_phone" class="mt-1 text-sm text-red-500">{{ form.errors.contact_phone }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">WhatsApp</label>
                            <input v-model="form.contact_whatsapp" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.contact_whatsapp" class="mt-1 text-sm text-red-500">{{ form.errors.contact_whatsapp }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Jam Operasional</label>
                            <input v-model="form.contact_hours" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.contact_hours" class="mt-1 text-sm text-red-500">{{ form.errors.contact_hours }}</p>
                        </div>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Alamat</label>
                            <textarea v-model="form.contact_address" rows="3" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                            <p v-if="form.errors.contact_address" class="mt-1 text-sm text-red-500">{{ form.errors.contact_address }}</p>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-300">Link Peta</label>
                                <input v-model="form.contact_map_url" type="url" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <p v-if="form.errors.contact_map_url" class="mt-1 text-sm text-red-500">{{ form.errors.contact_map_url }}</p>
                            </div>
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300">Label CTA</label>
                                    <input v-model="form.contact_primary_cta_label" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300">URL CTA</label>
                                    <input v-model="form.contact_primary_cta_url" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-white">Narasi Hero</h3>
                        <p class="mt-1 text-sm text-gray-400">Bagian ini tampil paling atas di beranda dan menjadi first impression untuk pengunjung.</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Eyebrow</label>
                            <input v-model="form.hero_eyebrow" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.hero_eyebrow" class="mt-1 text-sm text-red-500">{{ form.errors.hero_eyebrow }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Judul Hero</label>
                            <input v-model="form.hero_title" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.hero_title" class="mt-1 text-sm text-red-500">{{ form.errors.hero_title }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Deskripsi Hero</label>
                        <textarea v-model="form.hero_description" rows="4" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                        <p v-if="form.errors.hero_description" class="mt-1 text-sm text-red-500">{{ form.errors.hero_description }}</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div class="rounded-xl border border-gray-700 bg-gray-900/40 p-4">
                            <h4 class="text-sm font-semibold text-white">CTA Utama</h4>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300">Label</label>
                                    <input v-model="form.hero_primary_cta_label" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300">URL</label>
                                    <input v-model="form.hero_primary_cta_url" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl border border-gray-700 bg-gray-900/40 p-4">
                            <h4 class="text-sm font-semibold text-white">CTA Sekunder</h4>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300">Label</label>
                                    <input v-model="form.hero_secondary_cta_label" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300">URL</label>
                                    <input v-model="form.hero_secondary_cta_url" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-white">Spotlight Konten</h3>
                        <p class="mt-1 text-sm text-gray-400">Pilih konten utama yang ingin diprioritaskan tampil di landing page.</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Spotlight Karya</label>
                            <select v-model="form.spotlight_artwork_id" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Otomatis dari karya terbaru</option>
                                <option v-for="artwork in publishedArtworks" :key="artwork.id" :value="artwork.id">{{ artwork.label }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Highlight Motion / Video</label>
                            <select v-model="form.motion_artwork_id" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Otomatis dari karya video terbaru</option>
                                <option v-for="artwork in publishedArtworks" :key="`motion-${artwork.id}`" :value="artwork.id">{{ artwork.label }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Artist Spotlight</label>
                            <select v-model="form.highlight_artist_id" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Otomatis dari seniman terbaru</option>
                                <option v-for="artist in publishedArtists" :key="artist.id" :value="artist.id">{{ artist.label }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Highlight Event</label>
                            <select v-model="form.highlight_event_id" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Otomatis dari event terdekat</option>
                                <option v-for="event in publishedEvents" :key="event.id" :value="event.id">{{ event.label }}</option>
                            </select>
                        </div>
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
                    <p class="text-xs uppercase tracking-[0.24em] text-gray-500">Preview Arah Beranda</p>
                    <p class="mt-4 text-xs uppercase tracking-[0.22em] text-rose-300">{{ form.site_name || 'Nama Situs' }}</p>
                    <h3 class="mt-4 font-serif text-3xl text-white">{{ form.hero_title || 'Judul hero akan tampil di sini.' }}</h3>
                    <p class="mt-4 text-sm leading-7 text-gray-300">{{ form.hero_description || 'Deskripsi singkat untuk membangun atmosfer landing page.' }}</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-neutral-900">{{ form.hero_primary_cta_label || 'CTA Utama' }}</span>
                        <span class="rounded-full border border-gray-600 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-gray-200">{{ form.hero_secondary_cta_label || 'CTA Sekunder' }}</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-700 bg-gray-800 p-6">
                    <h3 class="text-lg font-semibold text-white">Catatan UX</h3>
                    <ul class="mt-4 space-y-3 text-sm leading-6 text-gray-300">
                        <li>Pilih spotlight karya yang punya image kuat atau video aktif agar hero terasa hidup.</li>
                        <li>Gunakan CTA utama untuk tujuan paling penting, biasanya `Galeri` atau `Event`.</li>
                        <li>Judul hero sebaiknya singkat, puitis, dan tidak lebih dari dua baris di desktop.</li>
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
    artworks: Array,
    artists: Array,
    events: Array,
});

const form = useForm({
    site_name: props.settings.site_name ?? '',
    site_tagline: props.settings.site_tagline ?? '',
    contact_eyebrow: props.settings.contact_eyebrow ?? '',
    contact_title: props.settings.contact_title ?? '',
    contact_description: props.settings.contact_description ?? '',
    contact_email: props.settings.contact_email ?? '',
    contact_phone: props.settings.contact_phone ?? '',
    contact_whatsapp: props.settings.contact_whatsapp ?? '',
    contact_address: props.settings.contact_address ?? '',
    contact_hours: props.settings.contact_hours ?? '',
    contact_map_url: props.settings.contact_map_url ?? '',
    contact_primary_cta_label: props.settings.contact_primary_cta_label ?? '',
    contact_primary_cta_url: props.settings.contact_primary_cta_url ?? '',
    hero_eyebrow: props.settings.hero_eyebrow ?? '',
    hero_title: props.settings.hero_title ?? '',
    hero_description: props.settings.hero_description ?? '',
    hero_primary_cta_label: props.settings.hero_primary_cta_label ?? '',
    hero_primary_cta_url: props.settings.hero_primary_cta_url ?? '',
    hero_secondary_cta_label: props.settings.hero_secondary_cta_label ?? '',
    hero_secondary_cta_url: props.settings.hero_secondary_cta_url ?? '',
    spotlight_artwork_id: props.settings.spotlight_artwork_id ?? null,
    motion_artwork_id: props.settings.motion_artwork_id ?? null,
    highlight_artist_id: props.settings.highlight_artist_id ?? null,
    highlight_event_id: props.settings.highlight_event_id ?? null,
});

const publishedArtworks = computed(() => props.artworks.filter((item) => item.status === 'published'));
const publishedArtists = computed(() => props.artists.filter((item) => item.status === 'published'));
const publishedEvents = computed(() => props.events.filter((item) => item.status === 'published'));

const submit = () => {
    form.put(route('admin.homepage.update'));
};
</script>
