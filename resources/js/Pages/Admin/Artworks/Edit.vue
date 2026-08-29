<template>
    <AdminLayout>
        <template #header>
            Edit Karya
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-3xl border border-white/10 bg-white/[0.03] p-6 sm:flex-row sm:items-start sm:justify-between">
            <div class="max-w-3xl">
                <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Form Karya</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">{{ artwork.title }}</h2>
                <p class="mt-2 text-sm leading-7 text-white/55">Saya rapikan halaman edit agar media, narasi, dan pengaturan publikasi bisa diperbarui lebih cepat tanpa perlu turun terlalu jauh.</p>
            </div>
            <Link :href="route('admin.artworks.index')" class="inline-flex items-center rounded-full border border-white/10 px-4 py-2 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
                &larr; Kembali ke daftar
            </Link>
        </div>

        <form @submit.prevent="submit" class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-6 xl:col-span-8">
                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                    <div class="mb-5">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Identitas</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Informasi utama karya</h3>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Judul</label>
                            <input type="text" v-model="form.title" @input="generateSlug" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.title" class="mt-2 text-sm text-red-400">{{ form.errors.title }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Slug</label>
                            <input type="text" v-model="form.slug" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.02] px-4 py-3 text-white/45 shadow-sm focus:border-rose-500 focus:ring-rose-500" readonly>
                            <p v-if="form.errors.slug" class="mt-2 text-sm text-red-400">{{ form.errors.slug }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Jenis karya</label>
                            <select v-model="form.art_form" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option v-for="(label, value) in artForms" :key="value" :value="value">{{ label }}</option>
                            </select>
                            <p v-if="form.errors.art_form" class="mt-2 text-sm text-red-400">{{ form.errors.art_form }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Status</label>
                            <select v-model="form.status" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option value="draft">Draf</option>
                                <option value="published">Dipublikasikan</option>
                            </select>
                            <p v-if="form.errors.status" class="mt-2 text-sm text-red-400">{{ form.errors.status }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Seniman utama</label>
                            <input
                                v-model="primaryArtistQuery"
                                type="text"
                                class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                placeholder="Cari seniman utama"
                            >
                            <div class="mt-3 overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-4 py-3 text-left text-sm transition hover:bg-white/[0.05]"
                                    :class="form.artist_id === null ? 'bg-white/[0.06] text-white' : 'text-white/75'"
                                    @click="selectPrimaryArtist(null)"
                                >
                                    <span>Tidak diketahui / anonim</span>
                                    <span v-if="form.artist_id === null" class="text-rose-300">Terpilih</span>
                                </button>
                                <div class="max-h-56 overflow-y-auto border-t border-white/10">
                                    <button
                                        v-for="artist in filteredPrimaryArtists"
                                        :key="artist.id"
                                        type="button"
                                        class="flex w-full items-center justify-between px-4 py-3 text-left text-sm transition hover:bg-white/[0.05]"
                                        :class="form.artist_id === artist.id ? 'bg-white/[0.06] text-white' : 'text-white/75'"
                                        @click="selectPrimaryArtist(artist.id)"
                                    >
                                        <span>{{ artist.first_name }} {{ artist.last_name }}</span>
                                        <span v-if="form.artist_id === artist.id" class="text-rose-300">Terpilih</span>
                                    </button>
                                    <p v-if="filteredPrimaryArtists.length === 0" class="px-4 py-3 text-sm text-white/40">Tidak ada seniman yang cocok.</p>
                                </div>
                            </div>
                            <p v-if="form.errors.artist_id" class="mt-2 text-sm text-red-400">{{ form.errors.artist_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Agenda terkait</label>
                            <select v-model="form.event_id" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Tanpa agenda</option>
                                <option v-for="event in events" :key="event.id" :value="event.id">
                                    {{ event.title }}
                                </option>
                            </select>
                            <p v-if="form.errors.event_id" class="mt-2 text-sm text-red-400">{{ form.errors.event_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Kategori</label>
                            <select v-model="form.category_id" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Tanpa kategori</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.category_id" class="mt-2 text-sm text-red-400">{{ form.errors.category_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Kategori baru</label>
                            <input type="text" v-model="form.new_category_name" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500" placeholder="Opsional">
                            <p v-if="form.errors.new_category_name" class="mt-2 text-sm text-red-400">{{ form.errors.new_category_name }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                    <div class="mb-5">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Narasi</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Deskripsi dan informasi katalog</h3>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-white/80">Medium</label>
                            <input type="text" v-model="form.medium" list="medium-suggestions" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500" placeholder="Contoh: cat minyak di atas kanvas">
                            <datalist id="medium-suggestions">
                                <option v-for="medium in mediums" :key="medium" :value="medium"></option>
                            </datalist>
                            <p v-if="form.errors.medium" class="mt-2 text-sm text-red-400">{{ form.errors.medium }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Tahun dibuat</label>
                            <input type="number" v-model="form.year_created" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.year_created" class="mt-2 text-sm text-red-400">{{ form.errors.year_created }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Dimensi</label>
                            <input type="text" v-model="form.dimensions" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.dimensions" class="mt-2 text-sm text-red-400">{{ form.errors.dimensions }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Ringkasan singkat</label>
                            <input type="text" v-model="form.excerpt" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.excerpt" class="mt-2 text-sm text-red-400">{{ form.errors.excerpt }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Deskripsi atau konsep</label>
                            <textarea v-model="form.description" rows="6" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                            <p v-if="form.errors.description" class="mt-2 text-sm text-red-400">{{ form.errors.description }}</p>
                        </div>

                        <div v-if="showTextContent" class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Teks atau naskah karya</label>
                            <textarea v-model="form.text_content" rows="10" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                            <p v-if="form.errors.text_content" class="mt-2 text-sm text-red-400">{{ form.errors.text_content }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                    <div class="mb-5">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Media</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Galeri dan aksesibilitas</h3>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div v-if="galleryImages.length" class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Galeri yang sudah ada</label>
                            <div class="mt-2 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <div
                                    v-for="(image, index) in galleryImages"
                                    :key="image.id"
                                    draggable="true"
                                    class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]"
                                    :class="dragImageId === image.id ? 'opacity-60' : ''"
                                    @dragstart="handleDragStart(image.id)"
                                    @dragover.prevent
                                    @drop="handleDrop(image.id)"
                                >
                                    <img :src="image.url" class="aspect-[4/5] w-full object-cover">
                                    <div class="space-y-3 border-t border-white/10 px-3 py-3">
                                        <div class="flex items-center justify-between gap-3 text-xs text-white/55">
                                            <span v-if="index === 0" class="rounded-full bg-rose-500/15 px-2 py-1 font-semibold uppercase tracking-[0.18em] text-rose-200">Cover</span>
                                            <span v-else>Urutan {{ index + 1 }}</span>
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" class="rounded-full border border-white/10 px-3 py-1 text-[11px] text-white/70 transition hover:border-white/20 hover:text-white" @click="moveImage(index, -1)" :disabled="index === 0">Naik</button>
                                            <button type="button" class="rounded-full border border-white/10 px-3 py-1 text-[11px] text-white/70 transition hover:border-white/20 hover:text-white" @click="moveImage(index, 1)" :disabled="index === galleryImages.length - 1">Turun</button>
                                            <button type="button" class="rounded-full border border-rose-400/20 px-3 py-1 text-[11px] text-rose-300 transition hover:bg-rose-500/10" @click="removeImage(image.id)">Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-2 text-xs text-white/35">Geser gambar untuk mengubah urutan. Posisi paling atas akan menjadi cover karya.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Tambah gambar baru</label>
                            <input type="file" @change="e => form.images = Array.from(e.target.files || [])" accept="image/*" multiple class="mt-2 block w-full text-sm text-white/60 file:mr-4 file:rounded-2xl file:border-0 file:bg-white/10 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-white/15">
                            <p class="mt-2 text-xs text-white/35">Gambar baru akan ditambahkan ke galeri yang ada.</p>
                            <p v-if="form.images.length" class="mt-2 text-xs text-white/45">{{ form.images.length }} file baru dipilih.</p>
                            <p v-if="form.errors.images" class="mt-2 text-sm text-red-400">{{ form.errors.images }}</p>
                            <p v-if="form.errors['images.0']" class="mt-2 text-sm text-red-400">{{ form.errors['images.0'] }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Alt text</label>
                            <input type="text" v-model="form.alt_text" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500" placeholder="Deskripsi singkat gambar untuk aksesibilitas">
                            <p v-if="form.errors.alt_text" class="mt-2 text-sm text-red-400">{{ form.errors.alt_text }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Video URL</label>
                            <input type="url" v-model="form.video_url" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.video_url" class="mt-2 text-sm text-red-400">{{ form.errors.video_url }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Audio URL</label>
                            <input type="url" v-model="form.audio_url" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.audio_url" class="mt-2 text-sm text-red-400">{{ form.errors.audio_url }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Embed atau external URL</label>
                            <input type="url" v-model="form.external_embed_url" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.external_embed_url" class="mt-2 text-sm text-red-400">{{ form.errors.external_embed_url }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Durasi performance</label>
                            <input type="text" v-model="form.performance_duration" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.performance_duration" class="mt-2 text-sm text-red-400">{{ form.errors.performance_duration }}</p>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="space-y-6 xl:col-span-4">
                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6 xl:sticky xl:top-24">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Ringkasan</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Pengaturan cepat</h3>
                    </div>

                    <div class="mt-5 space-y-5">
                        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                            <p class="text-[10px] uppercase tracking-[0.24em] text-white/35">Media</p>
                            <p class="mt-2 text-sm leading-6 text-white/65">Urutkan gambar langsung dari sini dan tentukan cover tanpa perlu berpindah halaman.</p>
                        </div>

                        <div>
                            <label class="inline-flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white/75">
                                <input type="checkbox" v-model="form.delete_existing_images" class="h-4 w-4 rounded border-white/15 bg-white/5 text-rose-500 focus:ring-rose-500">
                                <span>Hapus semua gambar lama saat simpan</span>
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Seniman kolaborator</label>
                            <input
                                v-model="collaboratorQuery"
                                type="text"
                                class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                placeholder="Cari nama seniman kolaborator"
                            >
                            <div v-if="selectedCollaborators.length" class="mt-3 flex flex-wrap gap-2">
                                <button
                                    v-for="artist in selectedCollaborators"
                                    :key="artist.id"
                                    type="button"
                                    class="inline-flex items-center gap-2 rounded-full border border-rose-400/20 bg-rose-500/10 px-3 py-1.5 text-xs text-rose-100 transition hover:bg-rose-500/20"
                                    @click="toggleCollaborator(artist.id)"
                                >
                                    <span>{{ artist.first_name }} {{ artist.last_name }}</span>
                                    <span class="text-rose-200/70">×</span>
                                </button>
                            </div>
                            <div class="mt-3 max-h-72 space-y-2 overflow-y-auto rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                                <label
                                    v-for="artist in filteredCollaboratorOptions"
                                    :key="artist.id"
                                    class="flex items-start gap-3 rounded-xl px-3 py-2 text-sm text-white/75 transition hover:bg-white/[0.05]"
                                >
                                    <input
                                        type="checkbox"
                                        :checked="form.artist_ids.includes(artist.id)"
                                        class="mt-0.5 h-4 w-4 rounded border-white/15 bg-white/5 text-rose-500 focus:ring-rose-500"
                                        @change="toggleCollaborator(artist.id)"
                                    >
                                    <span>{{ artist.first_name }} {{ artist.last_name }}</span>
                                </label>
                                <p v-if="filteredCollaboratorOptions.length === 0" class="px-3 py-2 text-sm text-white/40">Tidak ada seniman yang cocok dengan pencarian.</p>
                            </div>
                            <p v-if="form.errors.artist_ids" class="mt-2 text-sm text-red-400">{{ form.errors.artist_ids }}</p>
                            <p v-if="form.errors['artist_ids.0']" class="mt-2 text-sm text-red-400">{{ form.errors['artist_ids.0'] }}</p>
                        </div>

                        <div class="flex flex-col gap-3 border-t border-white/10 pt-5">
                            <button type="submit" :disabled="form.processing" class="inline-flex items-center justify-center rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-60">
                                Simpan perubahan
                            </button>
                            <Link :href="route('admin.artworks.index')" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
                                Batal
                            </Link>
                        </div>
                    </div>
                </section>
            </aside>
        </form>
    </AdminLayout>
</template>

<script setup>
import { useForm, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    artwork: Object,
    artists: Array,
    categories: Array,
    events: Array,
    mediums: Array,
    artForms: Object,
});

const form = useForm({
    _method: 'PUT',
    title: props.artwork.title || '',
    slug: props.artwork.slug || '',
    art_form: props.artwork.art_form || 'visual',
    artist_id: props.artwork.artist_id || null,
    artist_ids: props.artwork.artist_ids || [],
    category_id: props.artwork.category_id || null,
    new_category_name: '',
    event_id: props.artwork.event_id || null,
    medium: props.artwork.medium || '',
    year_created: props.artwork.year_created || new Date().getFullYear(),
    dimensions: props.artwork.dimensions || '',
    description: props.artwork.description || '',
    excerpt: props.artwork.excerpt || '',
    text_content: props.artwork.text_content || '',
    video_url: props.artwork.video_url || '',
    audio_url: props.artwork.audio_url || '',
    external_embed_url: props.artwork.external_embed_url || '',
    performance_duration: props.artwork.performance_duration || '',
    status: props.artwork.status || 'draft',
    alt_text: props.artwork.alt_text || '',
    images: [],
    delete_existing_images: false,
});

const textHeavyForms = ['poetry', 'drama', 'music', 'text', 'mixed'];
const showTextContent = computed(() => textHeavyForms.includes(form.art_form));
const primaryArtistQuery = ref('');
const filteredPrimaryArtists = computed(() => {
    const query = primaryArtistQuery.value.trim().toLowerCase();

    if (!query) {
        return props.artists;
    }

    return props.artists.filter((artist) =>
        `${artist.first_name} ${artist.last_name}`.toLowerCase().includes(query),
    );
});
const collaboratorOptions = computed(() => props.artists.filter((artist) => artist.id !== form.artist_id));
const collaboratorQuery = ref('');
const filteredCollaboratorOptions = computed(() => {
    const query = collaboratorQuery.value.trim().toLowerCase();

    if (!query) {
        return collaboratorOptions.value;
    }

    return collaboratorOptions.value.filter((artist) =>
        `${artist.first_name} ${artist.last_name}`.toLowerCase().includes(query),
    );
});
const selectedCollaborators = computed(() =>
    props.artists.filter((artist) => form.artist_ids.includes(artist.id)),
);
const galleryImages = ref([...(props.artwork.images || [])]);
const dragImageId = ref(null);

watch(() => form.artist_id, (artistId) => {
    if (artistId === null) {
        return;
    }

    form.artist_ids = form.artist_ids.filter((id) => id !== artistId);
});

const toggleCollaborator = (artistId) => {
    form.artist_ids = form.artist_ids.includes(artistId)
        ? form.artist_ids.filter((id) => id !== artistId)
        : [...form.artist_ids, artistId];
};

const selectPrimaryArtist = (artistId) => {
    form.artist_id = artistId;
};

const generateSlug = () => {
    form.slug = form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
};

const persistImageOrder = () => {
    if (galleryImages.value.length < 2) {
        return;
    }

    router.post(route('admin.artworks.images.reorder', props.artwork.id), {
        image_ids: galleryImages.value.map((image) => image.id),
    }, {
        preserveScroll: true,
        preserveState: true,
    });
};

const moveImage = (index, direction) => {
    const targetIndex = index + direction;

    if (targetIndex < 0 || targetIndex >= galleryImages.value.length) {
        return;
    }

    const reordered = [...galleryImages.value];
    const [moved] = reordered.splice(index, 1);
    reordered.splice(targetIndex, 0, moved);
    galleryImages.value = reordered;
    persistImageOrder();
};

const handleDragStart = (imageId) => {
    dragImageId.value = imageId;
};

const handleDrop = (targetImageId) => {
    if (dragImageId.value === null || dragImageId.value === targetImageId) {
        dragImageId.value = null;
        return;
    }

    const reordered = [...galleryImages.value];
    const sourceIndex = reordered.findIndex((image) => image.id === dragImageId.value);
    const targetIndex = reordered.findIndex((image) => image.id === targetImageId);

    if (sourceIndex === -1 || targetIndex === -1) {
        dragImageId.value = null;
        return;
    }

    const [moved] = reordered.splice(sourceIndex, 1);
    reordered.splice(targetIndex, 0, moved);
    galleryImages.value = reordered;
    dragImageId.value = null;
    persistImageOrder();
};

const removeImage = (imageId) => {
    router.delete(route('admin.artworks.images.destroy', [props.artwork.id, imageId]), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            galleryImages.value = galleryImages.value.filter((image) => image.id !== imageId);
        },
    });
};

const submit = () => {
    form.post(route('admin.artworks.update', props.artwork.id));
};
</script>
