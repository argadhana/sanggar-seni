<template>
    <AdminLayout>
        <template #header>
            Jurnal & Berita
        </template>

        <section class="rounded-[1.8rem] border border-white/10 bg-[#181818] p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-stone-50">Manajemen Jurnal & Berita</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-7 text-stone-400">
                        Daftar artikel dibuat lebih ringkas agar admin cepat melihat status tayang, kategori, dan penulis tanpa harus membaca tabel lebar.
                    </p>
                </div>
                <Link
                    :href="route('admin.posts.create')"
                    class="inline-flex items-center justify-center rounded-full bg-[#a53a35] px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-[#bc4a44]"
                >
                    Tambah Artikel
                </Link>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Total Halaman Ini</p>
                    <p class="mt-2 text-3xl font-semibold text-stone-50">{{ posts.data.length }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Hasil Tersaring</p>
                    <p class="mt-2 text-3xl font-semibold text-stone-50">{{ filteredPosts.length }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Status Aktif</p>
                    <p class="mt-2 text-sm font-semibold uppercase tracking-[0.18em] text-stone-200">{{ statusLabel }}</p>
                </div>
            </div>
        </section>

        <section class="mt-6 rounded-[1.8rem] border border-white/10 bg-[#181818] p-5">
            <div class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_14rem_9rem]">
                <div>
                    <label for="post-search" class="mb-2 block text-[10px] uppercase tracking-[0.24em] text-stone-500">Cari Artikel</label>
                    <input
                        id="post-search"
                        v-model="searchQuery"
                        type="text"
                        class="block w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white placeholder:text-stone-500 focus:border-[#a53a35] focus:outline-none focus:ring-2 focus:ring-[#a53a35]/20"
                        placeholder="Cari judul, penulis, jenis, atau kategori..."
                    >
                </div>
                <div>
                    <label class="mb-2 block text-[10px] uppercase tracking-[0.24em] text-stone-500">Filter Status</label>
                    <select
                        v-model="statusFilter"
                        class="block w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white focus:border-[#a53a35] focus:outline-none focus:ring-2 focus:ring-[#a53a35]/20"
                    >
                        <option value="all">Semua status</option>
                        <option value="published">Dipublikasikan</option>
                        <option value="draft">Draf</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button
                        type="button"
                        class="w-full rounded-2xl border border-white/10 px-4 py-3 text-sm text-stone-300 transition-colors hover:bg-white/[0.04] hover:text-white"
                        @click="resetFilters"
                    >
                        Reset Filter
                    </button>
                </div>
            </div>
        </section>

        <div v-if="$page.props.flash?.message" class="mt-6 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-300">
            {{ $page.props.flash.message }}
        </div>

        <section v-if="posts.data.length === 0" class="mt-6 rounded-[1.8rem] border border-dashed border-white/10 bg-black/10 px-6 py-12 text-center text-stone-500">
            Belum ada artikel. Tambahkan artikel pertama untuk mulai.
        </section>

        <section v-else-if="filteredPosts.length === 0" class="mt-6 rounded-[1.8rem] border border-dashed border-white/10 bg-black/10 px-6 py-12 text-center text-stone-500">
            Tidak ada artikel yang cocok dengan pencarian Anda.
        </section>

        <section v-else class="mt-6 grid gap-4 xl:grid-cols-2">
            <article
                v-for="post in filteredPosts"
                :key="post.id"
                class="rounded-[1.7rem] border border-white/10 bg-[#181818] p-5"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-semibold text-stone-50">{{ post.title }}</h3>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.18em]" :class="statusClass(post.status)">
                                {{ formatStatus(post.status) }}
                            </span>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2 text-[11px] uppercase tracking-[0.2em] text-stone-500">
                            <span>{{ post.post_type }}</span>
                            <span v-if="post.category_name">• {{ post.category_name }}</span>
                            <span v-if="post.author_name">• {{ post.author_name }}</span>
                        </div>
                    </div>
                    <div class="text-right text-xs text-stone-500">
                        {{ post.created_at }}
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-2">
                    <a
                        v-if="post.preview_url"
                        :href="post.preview_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-full border border-emerald-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-300 transition-colors hover:bg-emerald-500/10"
                    >
                        Lihat Publik
                    </a>
                    <Link
                        :href="route('admin.posts.edit', post.id)"
                        class="inline-flex items-center rounded-full border border-indigo-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-300 transition-colors hover:bg-indigo-500/10"
                    >
                        Ubah
                    </Link>
                    <button
                        type="button"
                        class="inline-flex items-center rounded-full border border-rose-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-rose-300 transition-colors hover:bg-rose-500/10"
                        @click="deletePost(post.id)"
                    >
                        Hapus
                    </button>
                </div>
            </article>
        </section>

        <div class="mt-6 rounded-[1.6rem] border border-white/10 bg-[#181818] px-5 py-4" v-if="posts.links && posts.links.length > 3">
            <div class="flex justify-between gap-3 sm:hidden">
                <Link v-if="posts.prev_page_url" :href="posts.prev_page_url" class="rounded-xl border border-white/10 px-4 py-2 text-sm text-stone-300 hover:bg-white/[0.04]">Sebelumnya</Link>
                <Link v-if="posts.next_page_url" :href="posts.next_page_url" class="rounded-xl border border-white/10 px-4 py-2 text-sm text-stone-300 hover:bg-white/[0.04]">Berikutnya</Link>
            </div>
            <div class="hidden sm:flex sm:justify-center sm:gap-2">
                <Link
                    v-for="(link, index) in posts.links"
                    :key="index"
                    :href="link.url || undefined"
                    :as="link.url ? 'a' : 'span'"
                    class="rounded-xl border px-3 py-2 text-sm transition-colors"
                    :class="{
                        'border-[#a53a35] bg-[#a53a35] text-white': link.active,
                        'border-white/10 text-stone-300 hover:bg-white/[0.04]': !link.active && link.url,
                        'border-white/10 text-stone-600 cursor-not-allowed': !link.url
                    }"
                    v-html="link.label"
                />
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    posts: Object,
});

const searchQuery = ref('');
const statusFilter = ref('all');

const filteredPosts = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    return props.posts.data.filter((post) =>
        (statusFilter.value === 'all' || post.status === statusFilter.value) &&
        (
            !query ||
            [post.title, post.post_type, post.category_name, post.author_name, post.status]
                .filter(Boolean)
                .some((value) => value.toLowerCase().includes(query))
        )
    );
});

const statusLabel = computed(() => ({
    all: 'Semua status',
    published: 'Dipublikasikan',
    draft: 'Draf',
}[statusFilter.value]));

const resetFilters = () => {
    searchQuery.value = '';
    statusFilter.value = 'all';
};

const deletePost = (id) => {
    if (window.confirm('Hapus artikel ini dari sistem?')) {
        router.delete(route('admin.posts.destroy', id));
    }
};

const formatStatus = (status) => status === 'published' ? 'Tayang' : 'Draf';

const statusClass = (status) => status === 'published'
    ? 'bg-emerald-500/15 text-emerald-300'
    : 'bg-amber-500/15 text-amber-300';
</script>
