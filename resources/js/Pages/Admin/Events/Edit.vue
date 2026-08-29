<template>
    <AdminLayout>
        <template #header>
            Edit Agenda
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-3xl border border-white/10 bg-white/[0.03] p-6 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-[0.28em] text-white/35">Form Agenda</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">{{ event.title }}</h2>
                <p class="mt-2 text-sm leading-7 text-white/55">Saya sederhanakan tampilan edit supaya jadwal, pendaftaran, dan materi publikasi lebih cepat diakses.</p>
            </div>
            <Link :href="route('admin.events.index')" class="inline-flex items-center rounded-full border border-white/10 px-4 py-2 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
                &larr; Kembali ke daftar
            </Link>
        </div>

        <div class="grid gap-6 xl:grid-cols-12">
            <form @submit.prevent="submit" class="space-y-6 xl:col-span-8">
                
                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Judul Agenda</label>
                        <input type="text" v-model="form.title" @input="generateSlug" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p v-if="form.errors.title" class="mt-1 text-sm text-red-500">{{ form.errors.title }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Slug</label>
                        <input type="text" v-model="form.slug" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-gray-400 shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2" readonly>
                        <p v-if="form.errors.slug" class="mt-1 text-sm text-red-500">{{ form.errors.slug }}</p>
                    </div>
                </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Jenis Agenda</label>
                        <select v-model="form.event_type" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                            <option v-for="type in eventTypes" :key="type" :value="type">
                                {{ type }}
                            </option>
                        </select>
                        <p v-if="form.errors.event_type" class="mt-1 text-sm text-red-500">{{ form.errors.event_type }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Tipe Lokasi</label>
                        <select v-model="form.location_type" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                            <option v-for="type in locationTypes" :key="type" :value="type">
                                {{ type }}
                            </option>
                        </select>
                        <p v-if="form.errors.location_type" class="mt-1 text-sm text-red-500">{{ form.errors.location_type }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Status</label>
                        <select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                            <option value="draft">Draf</option>
                            <option value="published">Dipublikasikan</option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-sm text-red-500">{{ form.errors.status }}</p>
                    </div>
                </div>
                
                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Tanggal Mulai</label>
                        <input type="date" v-model="form.start_date" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p v-if="form.errors.start_date" class="mt-1 text-sm text-red-500">{{ form.errors.start_date }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Tanggal Selesai</label>
                        <input type="date" v-model="form.end_date" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p v-if="form.errors.end_date" class="mt-1 text-sm text-red-500">{{ form.errors.end_date }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Jam Acara</label>
                        <input type="time" v-model="form.event_time" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p class="mt-1 text-xs text-gray-500">Jam ini akan dipakai di halaman publik dan notifikasi WhatsApp.</p>
                        <p v-if="form.errors.event_time" class="mt-1 text-sm text-red-500">{{ form.errors.event_time }}</p>
                    </div>
                </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Nama Tempat</label>
                        <input type="text" v-model="form.venue" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p v-if="form.errors.venue" class="mt-1 text-sm text-red-500">{{ form.errors.venue }}</p>
                    </div>
                     <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Detail Alamat</label>
                        <textarea v-model="form.address" rows="3" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2"></textarea>
                        <p v-if="form.errors.address" class="mt-1 text-sm text-red-500">{{ form.errors.address }}</p>
                    </div>
                     <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Google Maps / Tautan Virtual</label>
                        <input type="url" v-model="form.map_url" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p v-if="form.errors.map_url" class="mt-1 text-sm text-red-500">{{ form.errors.map_url }}</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300">Deskripsi / Detail Agenda</label>
                    <textarea v-model="form.description" rows="5" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-900 text-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2"></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-500">{{ form.errors.description }}</p>
                </div>

                <div class="rounded-lg border border-gray-700 bg-gray-900/40 p-5 space-y-5">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <label class="block text-base font-medium text-white">Pengaturan Pembayaran</label>
                            <p class="mt-1 text-sm text-gray-400">Isi detail pembayaran bila event ini berbayar.</p>
                        </div>
                        <label class="inline-flex items-center gap-3 text-sm text-gray-300">
                            <input type="checkbox" v-model="form.is_paid" class="rounded border-gray-600 bg-gray-700 text-rose-600 focus:ring-rose-500">
                            Event Berbayar
                        </label>
                    </div>

                    <div v-if="form.is_paid" class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Harga</label>
                            <input type="number" min="0" v-model="form.price" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                            <p v-if="form.errors.price" class="mt-1 text-sm text-red-500">{{ form.errors.price }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Mata Uang</label>
                            <input type="text" v-model="form.currency" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2" placeholder="IDR">
                            <p v-if="form.errors.currency" class="mt-1 text-sm text-red-500">{{ form.errors.currency }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-300">Tujuan Pembayaran</label>
                            <input type="text" v-model="form.payment_destination" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2" placeholder="BCA 123456789 a.n. Sanggar Seni Samudra">
                            <p v-if="form.errors.payment_destination" class="mt-1 text-sm text-red-500">{{ form.errors.payment_destination }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-300">Petunjuk Pembayaran</label>
                            <textarea v-model="form.payment_instructions" rows="4" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2" placeholder="Contoh: transfer lalu unggah bukti pembayaran maksimal 1x24 jam setelah registrasi."></textarea>
                            <p v-if="form.errors.payment_instructions" class="mt-1 text-sm text-red-500">{{ form.errors.payment_instructions }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Batas Registrasi</label>
                            <input type="datetime-local" v-model="form.registration_deadline" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                            <p v-if="form.errors.registration_deadline" class="mt-1 text-sm text-red-500">{{ form.errors.registration_deadline }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">Kuota Agenda</label>
                    <input type="number" min="1" v-model="form.capacity" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2" placeholder="Kosongkan jika tanpa batas">
                    <p class="mt-1 text-xs text-gray-500">Sisa slot dihitung otomatis dari registrasi yang sudah valid.</p>
                    <p v-if="form.errors.capacity" class="mt-1 text-sm text-red-500">{{ form.errors.capacity }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">Artikel Jurnal Terkait</label>
                    <select v-model="form.recap_post_id" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <option :value="null">Belum ada artikel terkait</option>
                        <option v-for="post in publishedPosts" :key="post.id" :value="post.id">
                            {{ post.title }}
                        </option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Tombol artikel hanya tampil di publik bila event sudah lewat dan artikel ini terisi.</p>
                    <p v-if="form.errors.recap_post_id" class="mt-1 text-sm text-red-500">{{ form.errors.recap_post_id }}</p>
                </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-300">Flyer / Gambar Utama</label>
                    <div v-if="event.featured_image_url" class="mb-2 flex items-center gap-4">
                        <img :src="event.featured_image_url" class="h-32 w-auto object-cover border border-gray-600 rounded">
                        <label class="inline-flex items-center">
                            <input type="checkbox" v-model="form.delete_featured_image" class="rounded bg-gray-700 border-gray-600 text-rose-600 focus:ring-rose-500 h-4 w-4">
                            <span class="ml-2 text-sm text-red-400 hover:text-red-300 cursor-pointer">Hapus Gambar</span>
                        </label>
                    </div>
                    <input type="file" @change="e => form.featured_image = e.target.files[0]" accept="image/*" class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                    <p v-if="form.errors.featured_image" class="mt-1 text-sm text-red-500">{{ form.errors.featured_image }}</p>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block text-base font-medium text-white mb-2 pb-2 border-b border-gray-700">Meta SEO</label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Meta Title</label>
                        <input type="text" v-model="form.meta_title" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Meta Description</label>
                        <textarea v-model="form.meta_description" rows="2" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2"></textarea>
                    </div>
                </div>

            </form>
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
                            <input type="checkbox" v-model="form.delete_featured_image" class="h-4 w-4 rounded border-white/15 bg-white/5 text-rose-500 focus:ring-rose-500">
                            <span>Hapus flyer lama saat simpan</span>
                        </label>
                        <div v-if="event.featured_image_url" class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">
                            <img :src="event.featured_image_url" class="aspect-[4/3] w-full object-cover">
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
                                Simpan perubahan
                            </button>
                            <Link :href="route('admin.events.index')" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm text-white/70 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
                                Batal
                            </Link>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </AdminLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    event: Object,
    eventTypes: Array,
    locationTypes: Array,
    publishedPosts: Array,
});

const form = useForm({
    _method: 'PUT',
    title: props.event.title || '',
    slug: props.event.slug || '',
    event_type: props.event.event_type || 'Pameran Bersama',
    location_type: props.event.location_type || 'Fisik',
    start_date: props.event.start_date || '',
    end_date: props.event.end_date || '',
    event_time: props.event.event_time || '',
    venue: props.event.venue || '',
    address: props.event.address || '',
    map_url: props.event.map_url || '',
    description: props.event.description || '',
    is_paid: !!props.event.is_paid,
    price: props.event.price ?? '',
    currency: props.event.currency || 'IDR',
    payment_instructions: props.event.payment_instructions || '',
    payment_destination: props.event.payment_destination || '',
    registration_deadline: props.event.registration_deadline || '',
    capacity: props.event.capacity ?? '',
    recap_post_id: props.event.recap_post_id ?? null,
    status: props.event.status || 'draft',
    meta_title: props.event.meta_title || '',
    meta_description: props.event.meta_description || '',
    featured_image: null,
    delete_featured_image: false,
});

const generateSlug = () => {
    form.slug = form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
};

const submit = () => {
    form.post(route('admin.events.update', props.event.id));
};
</script>
