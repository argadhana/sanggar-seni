<template>
    <AdminLayout>
        <template #header>
            Edit Artikel
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-3xl border border-white/10 bg-white/[0.03] p-6 sm:flex-row sm:items-start sm:justify-between">
            <div class="max-w-3xl">
                <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Form Jurnal</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">{{ post.title }}</h2>
                <p class="mt-2 text-sm leading-7 text-white/55">Halaman edit saya ringkas supaya urusan isi tulisan, gambar cover, dan metadata bisa diatur dari satu alur yang lebih pendek.</p>
            </div>
            <Link :href="route('admin.posts.index')" class="inline-flex items-center rounded-full border border-white/10 px-4 py-2 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
                &larr; Kembali ke daftar
            </Link>
        </div>

        <form @submit.prevent="submit" class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-6 xl:col-span-8">
                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                    <div class="mb-5">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Identitas</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Informasi dasar artikel</h3>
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
                            <label class="block text-sm font-medium text-white/80">Jenis tulisan</label>
                            <select v-model="form.post_type" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option v-for="type in postTypes" :key="type" :value="type">{{ type }}</option>
                            </select>
                            <p v-if="form.errors.post_type" class="mt-2 text-sm text-red-400">{{ form.errors.post_type }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/80">Kategori</label>
                            <select v-model="form.category_id" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Tanpa kategori</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                            </select>
                            <p v-if="form.errors.category_id" class="mt-2 text-sm text-red-400">{{ form.errors.category_id }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Ringkasan singkat</label>
                            <textarea v-model="form.excerpt" rows="3" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                            <p v-if="form.errors.excerpt" class="mt-2 text-sm text-red-400">{{ form.errors.excerpt }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                    <div class="mb-5">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Isi</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Konten utama</h3>
                    </div>

                    <label class="block text-sm font-medium text-white/80">Isi tulisan</label>
                    <textarea v-model="form.content" rows="16" placeholder="Perbarui isi artikel, berita, atau catatan jurnal di sini..." class="font-mono mt-2 block w-full rounded-2xl border border-white/10 bg-[#111111] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                    <p class="mt-2 text-xs text-white/35">Anda bisa memakai HTML dasar atau Markdown.</p>
                    <p v-if="form.errors.content" class="mt-2 text-sm text-red-400">{{ form.errors.content }}</p>
                </section>
            </div>

            <aside class="space-y-6 xl:col-span-4">
                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6 xl:sticky xl:top-24">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Publikasi</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Pengaturan cepat</h3>
                    </div>

                    <div class="mt-5 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-white/80">Status</label>
                            <select v-model="form.status" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option value="draft">Draf</option>
                                <option value="published">Dipublikasikan</option>
                            </select>
                            <p v-if="form.errors.status" class="mt-2 text-sm text-red-400">{{ form.errors.status }}</p>
                        </div>

                        <div v-if="galleryImages.length">
                            <label class="block text-sm font-medium text-white/80">Galeri saat ini</label>
                            <div class="mt-2 grid gap-3">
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
                                    <img :src="image.url" class="aspect-[4/3] w-full object-cover">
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
                            <p class="mt-2 text-xs text-white/35">Geser untuk mengubah urutan. Posisi pertama akan menjadi cover artikel.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white/80">Tambah gambar baru</label>
                            <input type="file" @change="e => form.featured_images = Array.from(e.target.files || [])" accept="image/*" multiple class="mt-2 block w-full text-sm text-white/60 file:mr-4 file:rounded-2xl file:border-0 file:bg-white/10 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-white/15">
                            <p v-if="form.featured_images.length" class="mt-2 text-xs text-white/45">{{ form.featured_images.length }} file baru dipilih.</p>
                            <p v-if="form.errors.featured_images" class="mt-2 text-sm text-red-400">{{ form.errors.featured_images }}</p>
                            <p v-if="form.errors['featured_images.0']" class="mt-2 text-sm text-red-400">{{ form.errors['featured_images.0'] }}</p>
                        </div>

                        <label class="inline-flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white/75">
                            <input type="checkbox" v-model="form.delete_featured_images" class="h-4 w-4 rounded border-white/15 bg-white/5 text-rose-500 focus:ring-rose-500">
                            <span>Hapus semua gambar lama saat simpan</span>
                        </label>

                        <div class="space-y-4 rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                            <p class="text-sm font-medium text-white/80">Meta SEO</p>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-[0.2em] text-white/40">Meta title</label>
                                <input type="text" v-model="form.meta_title" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-[0.2em] text-white/40">Meta description</label>
                                <textarea v-model="form.meta_description" rows="3" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 border-t border-white/10 pt-5">
                            <button type="submit" :disabled="form.processing" class="inline-flex items-center justify-center rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-60">
                                Simpan perubahan
                            </button>
                            <Link :href="route('admin.posts.index')" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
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
import { ref } from 'vue';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    post: Object,
    categories: Array,
    postTypes: Array,
});

const form = useForm({
    _method: 'PUT',
    title: props.post.title || '',
    slug: props.post.slug || '',
    post_type: props.post.post_type || 'Berita',
    category_id: props.post.category_id || null,
    status: props.post.status || 'draft',
    excerpt: props.post.excerpt || '',
    content: props.post.content || '',
    meta_title: props.post.meta_title || '',
    meta_description: props.post.meta_description || '',
    featured_images: [],
    delete_featured_images: false,
});

const galleryImages = ref([...(props.post.featured_images || [])]);
const dragImageId = ref(null);

const generateSlug = () => {
    form.slug = form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
};

const persistImageOrder = () => {
    if (galleryImages.value.length < 2) {
        return;
    }

    router.post(route('admin.posts.images.reorder', props.post.id), {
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
    router.delete(route('admin.posts.images.destroy', [props.post.id, imageId]), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            galleryImages.value = galleryImages.value.filter((image) => image.id !== imageId);
        },
    });
};

const submit = () => {
    form.post(route('admin.posts.update', props.post.id));
};
</script>
