<template>
    <AdminLayout>
        <template #header>
            Edit Seniman
        </template>

        <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-gray-700 bg-gray-800/70 p-6 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">{{ artist.first_name }} {{ artist.last_name }}</h2>
                <p class="mt-2 text-sm text-gray-400">Perbarui narasi profil, media, dan tautan publik untuk seniman ini.</p>
            </div>
            <Link :href="route('admin.artists.index')" class="inline-flex items-center text-sm text-gray-400 hover:text-white transition-colors">
                &larr; Kembali ke Daftar
            </Link>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-sm border border-gray-700 p-6 max-w-4xl mt-6">
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Basic Info -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Nama Depan</label>
                        <input type="text" v-model="form.first_name" @input="generateSlug" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p v-if="form.errors.first_name" class="mt-1 text-sm text-red-500">{{ form.errors.first_name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Nama Belakang</label>
                        <input type="text" v-model="form.last_name" @input="generateSlug" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                        <p v-if="form.errors.last_name" class="mt-1 text-sm text-red-500">{{ form.errors.last_name }}</p>
                    </div>
                    
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Slug</label>
                        <input type="text" v-model="form.slug" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-gray-400 shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2" readonly>
                        <p v-if="form.errors.slug" class="mt-1 text-sm text-red-500">{{ form.errors.slug }}</p>
                    </div>
                </div>

                <!-- Text Areas -->
                <div>
                    <label class="block text-sm font-medium text-gray-300">Biografi</label>
                    <textarea v-model="form.biography" rows="4" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2"></textarea>
                    <p v-if="form.errors.biography" class="mt-1 text-sm text-red-500">{{ form.errors.biography }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300">Pernyataan Artistik</label>
                    <textarea v-model="form.philosophy" rows="2" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2"></textarea>
                    <p v-if="form.errors.philosophy" class="mt-1 text-sm text-red-500">{{ form.errors.philosophy }}</p>
                </div>

                <!-- URLs -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Instagram URL</label>
                        <input type="url" v-model="form.instagram_url" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Website URL</label>
                        <input type="url" v-model="form.website_url" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                    </div>
                </div>

                <!-- SEO & Status -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Meta Title</label>
                        <input type="text" v-model="form.meta_title" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Status</label>
                        <select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 px-3 py-2">
                            <option value="draft">Draf</option>
                            <option value="published">Dipublikasikan</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-sm font-medium text-gray-300">Meta Description</label>
                        <textarea v-model="form.meta_description" rows="2" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm px-3 py-2"></textarea>
                    </div>
                </div>

                <!-- Media Files -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Foto Profil</label>
                        <div v-if="artist.profile_picture_url" class="mb-2 flex items-center gap-4">
                            <img :src="artist.profile_picture_url" class="h-20 w-20 rounded-full object-cover border border-gray-600">
                            <label class="inline-flex items-center">
                                <input type="checkbox" v-model="form.delete_profile_picture" class="rounded bg-gray-700 border-gray-600 text-rose-600 focus:ring-rose-500 h-4 w-4">
                                <span class="ml-2 text-sm text-red-400 hover:text-red-300 cursor-pointer">Hapus</span>
                            </label>
                        </div>
                        <input type="file" @change="e => form.profile_picture = e.target.files[0]" accept="image/*" class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                        <p v-if="form.errors.profile_picture" class="mt-1 text-sm text-red-500">{{ form.errors.profile_picture }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">CV (PDF saja)</label>
                        <div v-if="artist.cv_url" class="mb-2 flex items-center gap-4">
                            <a :href="artist.cv_url" target="_blank" class="text-indigo-400 hover:text-indigo-300 text-sm">Lihat CV Saat Ini</a>
                            <label class="inline-flex items-center">
                                <input type="checkbox" v-model="form.delete_cv" class="rounded bg-gray-700 border-gray-600 text-rose-600 focus:ring-rose-500 h-4 w-4">
                                <span class="ml-2 text-sm text-red-400 hover:text-red-300 cursor-pointer">Hapus</span>
                            </label>
                        </div>
                        <input type="file" @change="e => form.cv = e.target.files[0]" accept=".pdf" class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                        <p v-if="form.errors.cv" class="mt-1 text-sm text-red-500">{{ form.errors.cv }}</p>
                    </div>
                </div>

                <div class="flex justify-end pt-5 border-t border-gray-700">
                    <button type="submit" :disabled="form.processing" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-rose-600 hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 focus:ring-offset-gray-900 ml-3">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    artist: Object,
});

const form = useForm({
    _method: 'PUT',
    first_name: props.artist.first_name || '',
    last_name: props.artist.last_name || '',
    slug: props.artist.slug || '',
    biography: props.artist.biography || '',
    philosophy: props.artist.philosophy || '',
    instagram_url: props.artist.instagram_url || '',
    website_url: props.artist.website_url || '',
    status: props.artist.status || 'draft',
    meta_title: props.artist.meta_title || '',
    meta_description: props.artist.meta_description || '',
    profile_picture: null,
    cv: null,
    delete_profile_picture: false,
    delete_cv: false,
});

const generateSlug = () => {
    const full = `${form.first_name} ${form.last_name || ''}`.trim();
    form.slug = full.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
};

const submit = () => {
    form.post(route('admin.artists.update', props.artist.id));
};
</script>
