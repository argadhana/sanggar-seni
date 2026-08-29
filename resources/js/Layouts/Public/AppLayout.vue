<template>
    <div class="min-h-screen bg-neutral-50 text-neutral-900 font-sans selection:bg-rose-200">
        <Head :title="siteName" />
        
        <header
            class="sticky top-0 z-50 border-b border-neutral-200 bg-white/80 text-center shadow-sm backdrop-blur-md transition-transform duration-300"
            :class="isHeaderVisible ? 'translate-y-0' : '-translate-y-full'"
        >
            <div class="px-4 py-6 transition-all duration-300" :class="isCompactHeader ? 'md:py-4' : 'md:py-10'">
            <Link href="/">
                <h1 class="text-4xl md:text-5xl font-serif tracking-widest text-neutral-900 hover:text-rose-900 transition-colors">{{ displaySiteName }}</h1>
            </Link>
            <p class="mt-3 text-neutral-500 uppercase tracking-[0.2em] text-xs font-semibold">{{ siteTagline }}</p>
            
            <nav class="mt-6 flex flex-wrap justify-center gap-y-4 gap-x-6 text-sm font-medium md:mt-8 md:space-x-8 md:gap-x-0">
                <Link href="/" class="tracking-wide transition-colors whitespace-nowrap" :class="{ 'text-rose-700 border-b border-rose-700 pb-1': $page.url === '/', 'text-neutral-500 hover:text-neutral-900': $page.url !== '/' }">
                    Beranda
                </Link>
                <Link href="/gallery" class="tracking-wide transition-colors whitespace-nowrap" :class="{ 'text-rose-700 border-b border-rose-700 pb-1': $page.url.startsWith('/gallery') || $page.url.startsWith('/artworks'), 'text-neutral-500 hover:text-neutral-900': !$page.url.startsWith('/gallery') && !$page.url.startsWith('/artworks') }">
                    Galeri
                </Link>
                <Link href="/artists" class="tracking-wide transition-colors whitespace-nowrap" :class="{ 'text-rose-700 border-b border-rose-700 pb-1': $page.url.startsWith('/artists'), 'text-neutral-500 hover:text-neutral-900': !$page.url.startsWith('/artists') }">
                    Seniman
                </Link>
                <Link href="/events" class="tracking-wide transition-colors whitespace-nowrap" :class="{ 'text-rose-700 border-b border-rose-700 pb-1': $page.url.startsWith('/events'), 'text-neutral-500 hover:text-neutral-900': !$page.url.startsWith('/events') }">
                    Agenda
                </Link>
                <Link href="/journal" class="tracking-wide transition-colors whitespace-nowrap" :class="{ 'text-rose-700 border-b border-rose-700 pb-1': $page.url.startsWith('/journal'), 'text-neutral-500 hover:text-neutral-900': !$page.url.startsWith('/journal') }">
                    Jurnal Seni
                </Link>
                <Link href="/contact" class="tracking-wide transition-colors whitespace-nowrap" :class="{ 'text-rose-700 border-b border-rose-700 pb-1': $page.url.startsWith('/contact'), 'text-neutral-500 hover:text-neutral-900': !$page.url.startsWith('/contact') }">
                    Kontak
                </Link>
            </nav>
            </div>
        </header>

        <main class="min-h-[70vh]">
            <slot></slot>
        </main>

        <footer class="bg-neutral-900 text-neutral-400 py-12 text-center text-sm border-t border-neutral-800">
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="text-2xl font-serif tracking-widest text-white mb-6">{{ displaySiteName }}</h2>
                <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}. Seluruh hak cipta dilindungi.</p>
                <p class="mt-2 text-neutral-500 text-xs text-center">Ruang digital untuk karya, gagasan, dan program seni.</p>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, Head, usePage } from '@inertiajs/vue3';

const page = usePage();

const siteName = computed(() => page.props.site?.name || 'Ruang Seni');
const siteTagline = computed(() => page.props.site?.tagline || 'Galeri, jurnal, dan program seni');
const displaySiteName = computed(() => siteName.value.toUpperCase());
const isHeaderVisible = ref(true);
const isCompactHeader = ref(false);

let lastScrollY = 0;

const handleScroll = () => {
    const currentScrollY = window.scrollY;

    isCompactHeader.value = currentScrollY > 24;

    if (currentScrollY <= 24) {
        isHeaderVisible.value = true;
        lastScrollY = currentScrollY;
        return;
    }

    if (currentScrollY > lastScrollY + 8) {
        isHeaderVisible.value = false;
    } else if (currentScrollY < lastScrollY - 8) {
        isHeaderVisible.value = true;
    }

    lastScrollY = currentScrollY;
};

onMounted(() => {
    lastScrollY = window.scrollY;
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>
