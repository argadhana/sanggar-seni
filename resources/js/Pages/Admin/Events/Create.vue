<template>
    <AdminLayout>
        <template #header>
            Tambah Agenda
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-3xl border border-white/10 bg-white/[0.03] p-6 sm:flex-row sm:items-start sm:justify-between">
            <div class="max-w-3xl">
                <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Form Agenda</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">Tambah agenda baru</h2>
                <p class="mt-2 text-sm leading-7 text-white/55">Bagian inti saya pecah jadi jadwal, lokasi, dan pendaftaran supaya lebih mudah diisi tanpa bolak-balik membaca form panjang.</p>
            </div>
            <Link :href="route('admin.events.index')" class="inline-flex items-center rounded-full border border-white/10 px-4 py-2 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
                &larr; Kembali ke daftar
            </Link>
        </div>

        <form @submit.prevent="submit" class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-6 xl:col-span-8">
                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                    <div class="mb-5">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Identitas</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Informasi dasar agenda</h3>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Judul agenda</label>
                            <input type="text" v-model="form.title" @input="generateSlug" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            <p v-if="form.errors.title" class="mt-2 text-sm text-red-400">{{ form.errors.title }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Slug</label>
                            <input type="text" v-model="form.slug" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.02] px-4 py-3 text-white/45 shadow-sm focus:border-rose-500 focus:ring-rose-500" readonly>
                            <p v-if="form.errors.slug" class="mt-2 text-sm text-red-400">{{ form.errors.slug }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/80">Jenis agenda</label>
                            <select v-model="form.event_type" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option v-for="type in eventTypes" :key="type" :value="type">{{ type }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/80">Tipe lokasi</label>
                            <select v-model="form.location_type" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option v-for="type in locationTypes" :key="type" :value="type">{{ type }}</option>
                            </select>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                    <div class="mb-5">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Jadwal dan lokasi</p>
                        <h3 class="mt-2 text-lg font-semibold text-white">Kapan dan di mana</h3>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-white/80">Tanggal mulai</label>
                            <input type="date" v-model="form.start_date" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/80">Tanggal selesai</label>
                            <input type="date" v-model="form.end_date" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Jam acara</label>
                            <input type="time" v-model="form.event_time" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Nama tempat</label>
                            <input type="text" v-model="form.venue" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Detail alamat</label>
                            <textarea v-model="form.address" rows="3" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Google Maps / tautan virtual</label>
                            <input type="url" v-model="form.map_url" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-white/80">Deskripsi agenda</label>
                            <textarea v-model="form.description" rows="6" class="mt-2 block w-full rounded-2xl border border-white/10 bg-[#111111] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                        </div>
                    </div>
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
                        </div>
                        <label class="inline-flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white/75">
                            <input type="checkbox" v-model="form.is_paid" class="h-4 w-4 rounded border-white/15 bg-white/5 text-rose-500 focus:ring-rose-500">
                            <span>Agenda berbayar</span>
                        </label>
                        <div v-if="form.is_paid" class="space-y-4 rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-[0.2em] text-white/40">Harga</label>
                                <input type="number" min="0" v-model="form.price" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-[0.2em] text-white/40">Mata uang</label>
                                <input type="text" v-model="form.currency" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-[0.2em] text-white/40">Tujuan pembayaran</label>
                                <input type="text" v-model="form.payment_destination" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-[0.2em] text-white/40">Petunjuk pembayaran</label>
                                <textarea v-model="form.payment_instructions" rows="4" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-[0.2em] text-white/40">Batas registrasi</label>
                                <input type="datetime-local" v-model="form.registration_deadline" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/80">Kuota</label>
                            <input type="number" min="1" v-model="form.capacity" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500" placeholder="Kosongkan jika tanpa batas">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/80">Artikel jurnal terkait</label>
                            <select v-model="form.recap_post_id" class="mt-2 block w-full rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <option :value="null">Belum ada artikel terkait</option>
                                <option v-for="post in publishedPosts" :key="post.id" :value="post.id">{{ post.title }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/80">Flyer / gambar utama</label>
                            <input type="file" @change="e => form.featured_image = e.target.files[0]" accept="image/*" class="mt-2 block w-full text-sm text-white/60 file:mr-4 file:rounded-2xl file:border-0 file:bg-white/10 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-white/15">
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
                                Simpan agenda
                            </button>
                            <Link :href="route('admin.events.index')" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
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
    eventTypes: Array,
    locationTypes: Array,
    publishedPosts: Array,
});

const form = useForm({
    title: '',
    slug: '',
    event_type: 'Pameran Bersama',
    location_type: 'Fisik',
    start_date: '',
    end_date: '',
    event_time: '',
    venue: '',
    address: '',
    map_url: '',
    description: '',
    is_paid: false,
    price: '',
    currency: 'IDR',
    payment_instructions: '',
    payment_destination: '',
    registration_deadline: '',
    capacity: '',
    recap_post_id: null,
    status: 'draft',
    meta_title: '',
    meta_description: '',
    featured_image: null,
});

const generateSlug = () => {
    form.slug = form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
};

const submit = () => {
    form.post(route('admin.events.store'));
};
</script>
