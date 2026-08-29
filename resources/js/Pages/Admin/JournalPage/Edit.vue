<template>
    <AdminLayout>
        <template #header>
            Halaman Jurnal
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-gray-700 bg-gray-800/70 p-6 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">Pengaturan Halaman Jurnal</h2>
                <p class="mt-2 text-sm text-gray-400">Atur narasi pembuka halaman jurnal agar sesuai dengan karakter editorial situs.</p>
            </div>
            <Link href="/journal" class="inline-flex items-center text-sm text-gray-400 transition-colors hover:text-white">
                Lihat Halaman Jurnal
            </Link>
        </div>

        <div v-if="$page.props.flash?.message" class="mb-6 rounded-xl border border-green-800 bg-green-900/40 px-4 py-3 text-sm text-green-300">
            {{ $page.props.flash.message }}
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
            <div class="rounded-2xl border border-gray-700 bg-gray-800 p-6 shadow-sm">
                <form @submit.prevent="submit" class="space-y-8">
                    <div>
                        <h3 class="text-lg font-semibold text-white">Header Halaman</h3>
                        <p class="mt-1 text-sm text-gray-400">Konten ini tampil di bagian atas halaman jurnal publik.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Eyebrow</label>
                        <input v-model="form.journal_page_eyebrow" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        <p v-if="form.errors.journal_page_eyebrow" class="mt-1 text-sm text-red-500">{{ form.errors.journal_page_eyebrow }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Judul Halaman</label>
                        <input v-model="form.journal_page_title" type="text" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500">
                        <p v-if="form.errors.journal_page_title" class="mt-1 text-sm text-red-500">{{ form.errors.journal_page_title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Deskripsi Halaman</label>
                        <textarea v-model="form.journal_page_description" rows="5" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500"></textarea>
                        <p v-if="form.errors.journal_page_description" class="mt-1 text-sm text-red-500">{{ form.errors.journal_page_description }}</p>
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
                    <p class="text-xs uppercase tracking-[0.24em] text-gray-500">Preview Header</p>
                    <p class="mt-4 text-xs uppercase tracking-[0.22em] text-rose-300">{{ form.journal_page_eyebrow || 'Jurnal' }}</p>
                    <h3 class="mt-4 font-serif text-3xl text-white">{{ form.journal_page_title || 'Judul halaman jurnal.' }}</h3>
                    <p class="mt-4 text-sm leading-7 text-gray-300">{{ form.journal_page_description || 'Deskripsi halaman jurnal akan tampil di sini.' }}</p>
                </div>

                <div class="rounded-2xl border border-gray-700 bg-gray-800 p-6">
                    <h3 class="text-lg font-semibold text-white">Catatan</h3>
                    <ul class="mt-4 space-y-3 text-sm leading-6 text-gray-300">
                        <li>Bagian hero jurnal kini bisa dikelola dari dashboard dan tidak lagi bergantung pada copy hardcoded.</li>
                        <li>Artikel sorotan tetap dipilih otomatis dari tulisan terbaru yang berstatus published.</li>
                        <li>Gunakan judul yang ringkas agar halaman jurnal tetap terasa editorial dan mudah dibaca.</li>
                    </ul>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    settings: Object,
});

const form = useForm({
    journal_page_eyebrow: props.settings.journal_page_eyebrow ?? '',
    journal_page_title: props.settings.journal_page_title ?? '',
    journal_page_description: props.settings.journal_page_description ?? '',
});

const submit = () => {
    form.put(route('admin.journal-page.update'));
};
</script>
