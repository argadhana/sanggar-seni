<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-18">
            <div class="mb-10">
                <Link href="/journal" class="inline-flex items-center text-sm tracking-widest uppercase text-neutral-500 transition-colors hover:text-rose-700">
                    <span class="mr-2">&larr;</span> Kembali ke Jurnal
                </Link>
            </div>

            <div class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_19rem] xl:items-start">
                <article class="rounded-[2rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(30,24,20,0.06)] sm:p-8 lg:p-10">
                    <div class="border-b border-neutral-200 pb-8">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-neutral-500 uppercase tracking-widest font-semibold">
                            <span class="rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1">{{ post.category || 'Uncategorized' }}</span>
                            <span>{{ post.published_at }}</span>
                        </div>

                        <h1 class="mt-6 text-4xl md:text-5xl font-serif text-neutral-900 leading-tight">
                            {{ post.title }}
                        </h1>

                        <div class="mt-6 flex flex-wrap items-center gap-2 text-sm text-neutral-600">
                            <span>Ditulis oleh</span>
                            <span class="font-semibold text-neutral-900">{{ post.author_name }}</span>
                        </div>
                    </div>

                    <div v-if="primaryImageUrl" class="mt-8 relative aspect-[16/9] overflow-hidden rounded-[1.6rem] bg-neutral-100">
                        <img 
                            :src="primaryImageUrl" 
                            :alt="post.title" 
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="prose prose-neutral mt-8 max-w-none prose-p:leading-8 prose-p:text-neutral-700 prose-headings:font-serif prose-headings:text-neutral-900 prose-a:text-rose-700 hover:prose-a:text-rose-900 lg:prose-lg">
                        <div v-html="post.content" class="whitespace-pre-line"></div>
                    </div>

                    <div v-if="galleryImages.length > 1" class="mt-12 border-t border-neutral-200 pt-8">
                        <div class="flex items-end justify-between gap-4">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Galeri Dokumentasi</p>
                                <p class="mt-2 text-sm text-neutral-600">Dokumentasi tambahan yang melengkapi cerita utama.</p>
                            </div>
                            <span class="rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-600">
                                {{ galleryImages.length - 1 }} tambahan
                            </span>
                        </div>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <img
                                v-for="(imageUrl, index) in galleryImages.slice(1)"
                                :key="`${imageUrl}-${index}`"
                                :src="imageUrl"
                                :alt="`${post.title} ${index + 2}`"
                                class="aspect-[4/3] w-full rounded-[1.2rem] object-cover"
                            >
                        </div>
                    </div>
                </article>

                <aside class="xl:sticky xl:top-28">
                    <div class="rounded-[1.8rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_45px_rgba(30,24,20,0.05)]">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Ringkasan</p>
                        <dl class="mt-5 space-y-5 text-sm">
                            <div>
                                <dt class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Kategori</dt>
                                <dd class="mt-2 text-neutral-800">{{ post.category || 'Uncategorized' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Tanggal Terbit</dt>
                                <dd class="mt-2 text-neutral-800">{{ post.published_at }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Penulis</dt>
                                <dd class="mt-2 text-neutral-800">{{ post.author_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Tipe</dt>
                                <dd class="mt-2 text-neutral-800">#{{ post.post_type.toUpperCase() }}</dd>
                            </div>
                        </dl>

                        <div class="mt-8 border-t border-neutral-200 pt-6">
                            <p class="text-[11px] uppercase tracking-[0.24em] text-neutral-400">Bagikan</p>
                            <div class="mt-4 flex flex-col gap-3 text-sm">
                                <a :href="shareLinks.whatsapp" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between rounded-full border border-neutral-200 px-4 py-3 text-neutral-700 transition-colors hover:border-rose-200 hover:text-rose-700">
                                    WhatsApp
                                    <span>&rarr;</span>
                                </a>
                                <a :href="shareLinks.facebook" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between rounded-full border border-neutral-200 px-4 py-3 text-neutral-700 transition-colors hover:border-rose-200 hover:text-rose-700">
                                    Facebook
                                    <span>&rarr;</span>
                                </a>
                                <button type="button" @click="copyLink" class="inline-flex items-center justify-between rounded-full border border-neutral-200 px-4 py-3 text-left text-neutral-700 transition-colors hover:border-rose-200 hover:text-rose-700">
                                    {{ copied ? 'Link Tersalin' : 'Salin Link' }}
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '../../../Layouts/Public/AppLayout.vue';

const props = defineProps({
    post: Object,
});

const page = usePage();
const copied = ref(false);

const galleryImages = computed(() => {
    if (props.post?.image_urls?.length) {
        return props.post.image_urls;
    }

    return props.post?.image_url ? [props.post.image_url] : [];
});

const primaryImageUrl = computed(() => galleryImages.value[0] || null);

const currentUrl = computed(() => {
    if (typeof window !== 'undefined') {
        return window.location.href;
    }

    return page.url;
});

const shareLinks = computed(() => {
    const url = encodeURIComponent(currentUrl.value);
    const title = encodeURIComponent(props.post.title);

    return {
        whatsapp: `https://wa.me/?text=${title}%20${url}`,
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${url}`,
    };
});

const copyLink = async () => {
    if (typeof navigator === 'undefined' || !navigator.clipboard) {
        return;
    }

    await navigator.clipboard.writeText(currentUrl.value);
    copied.value = true;

    window.setTimeout(() => {
        copied.value = false;
    }, 2000);
};
</script>
