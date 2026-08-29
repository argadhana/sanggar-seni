<template>
    <AdminLayout>
        <template #header>
            Tambah Artikel
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-3xl border border-white/10 bg-white/[0.03] p-6 sm:flex-row sm:items-start sm:justify-between">
            <div class="max-w-3xl">
                <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Form Jurnal</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">Tambah artikel baru</h2>
                <p class="mt-2 text-sm leading-7 text-white/55">Saya buat lebih ringkas: informasi dasar di atas, isi tulisan di tengah, lalu pengaturan tayang dan media di sisi kanan.</p>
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
                    <textarea v-model="form.content" rows="16" placeholder="Tulis isi artikel, berita, atau catatan jurnal di sini..." class="font-mono mt-2 block w-full rounded-2xl border border-white/10 bg-[#111111] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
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

                        <div>
                            <label class="block text-sm font-medium text-white/80">Gambar artikel</label>
                            <input type="file" @change="e => form.featured_images = Array.from(e.target.files || [])" accept="image/*" multiple class="mt-2 block w-full text-sm text-white/60 file:mr-4 file:rounded-2xl file:border-0 file:bg-white/10 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-white/15">
                            <p class="mt-2 text-xs text-white/35">Gambar pertama akan dipakai sebagai visual utama artikel.</p>
                            <p v-if="form.featured_images.length" class="mt-2 text-xs text-white/45">{{ form.featured_images.length }} file dipilih.</p>
                            <p v-if="form.errors.featured_images" class="mt-2 text-sm text-red-400">{{ form.errors.featured_images }}</p>
                            <p v-if="form.errors['featured_images.0']" class="mt-2 text-sm text-red-400">{{ form.errors['featured_images.0'] }}</p>
                        </div>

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
                                Simpan artikel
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
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    categories: Array,
    postTypes: Array,
});

const form = useForm({
    title: '',
    slug: '',
    post_type: 'Berita',
    category_id: null,
    status: 'draft',
    excerpt: '',
    content: '',
    meta_title: '',
    meta_description: '',
    featured_images: [],
});

const generateSlug = () => {
    form.slug = form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
};

const submit = () => {
    form.post(route('admin.posts.store'));
};
</script>
