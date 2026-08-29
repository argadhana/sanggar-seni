<template>
    <AdminLayout>
        <template #header>
            Ringkasan
        </template>

        <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-[radial-gradient(circle_at_top_left,rgba(164,84,64,0.24),transparent_35%),linear-gradient(180deg,#1b1b1b_0%,#141414_100%)] p-6 sm:p-8">
            <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr] xl:items-end">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.34em] text-stone-500">Dashboard CMS</p>
                    <h2 class="mt-4 max-w-3xl font-serif text-3xl leading-tight text-stone-50 sm:text-4xl">
                        Pusat kendali untuk konten, agenda, dan ritme operasional Sanggar Seni Samudra.
                    </h2>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-stone-400">
                        Ringkasan ini disusun agar tim bisa langsung membaca apa yang sudah rapi, apa yang masih tertunda, dan halaman mana yang perlu dibuka lebih dulu.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <Link :href="route('admin.homepage.edit')" class="inline-flex items-center rounded-full bg-[#a53a35] px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-[#bc4a44]">
                            Atur Beranda
                        </Link>
                        <Link :href="route('admin.events.index')" class="inline-flex items-center rounded-full border border-white/10 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-stone-200 transition-colors hover:bg-white/[0.04]">
                            Pantau Agenda
                        </Link>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-3 xl:grid-cols-1">
                    <div class="rounded-2xl border border-white/10 bg-black/20 px-5 py-4">
                        <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Konten Tayang</p>
                        <p class="mt-2 text-3xl font-semibold text-stone-50">{{ totalPublished }}</p>
                        <p class="mt-2 text-sm text-stone-400">Gabungan karya, seniman, jurnal, dan agenda yang sudah tampil di publik.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/20 px-5 py-4">
                        <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Draft Aktif</p>
                        <p class="mt-2 text-3xl font-semibold text-amber-300">{{ totalDrafts }}</p>
                        <p class="mt-2 text-sm text-stone-400">Item yang masih menunggu sentuhan akhir sebelum dipublikasikan.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/20 px-5 py-4">
                        <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Registrasi Masuk</p>
                        <p class="mt-2 text-3xl font-semibold text-stone-50">{{ stats.total_registrations }}</p>
                        <p class="mt-2 text-sm text-stone-400">Termasuk peserta yang masih menunggu pembayaran atau konfirmasi.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <Link
                v-for="link in quick_links"
                :key="link.title"
                :href="link.url"
                class="group rounded-[1.6rem] border border-white/10 bg-[#181818] p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#a53a35]/50 hover:bg-[#1d1d1d]"
            >
                <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Aksi Cepat</p>
                <h3 class="mt-3 text-lg font-semibold text-stone-50">{{ link.title }}</h3>
                <p class="mt-2 text-sm leading-6 text-stone-400">{{ link.description }}</p>
                <span class="mt-5 inline-flex text-xs font-semibold uppercase tracking-[0.22em] text-[#d98b7f] transition-transform duration-200 group-hover:translate-x-1">
                    {{ link.label }}
                </span>
            </Link>
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-12">
            <div class="rounded-[1.8rem] border border-white/10 bg-[#181818] p-6 xl:col-span-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Kondisi Konten</p>
                        <h3 class="mt-3 text-2xl font-semibold text-stone-50">Empat area utama yang paling sering berubah</h3>
                    </div>
                    <p class="max-w-md text-sm leading-6 text-stone-400">
                        Angka dibuat sesingkat mungkin agar tim cepat melihat area yang padat draft atau sudah stabil.
                    </p>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <div v-for="item in contentCards" :key="item.label" class="rounded-2xl border border-white/10 bg-black/20 p-5">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-stone-500">{{ item.label }}</p>
                        <p class="mt-3 text-3xl font-semibold text-stone-50">{{ item.published }}</p>
                        <p class="mt-2 text-sm text-stone-400">{{ item.helper }}</p>
                        <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-4 text-xs uppercase tracking-[0.2em]">
                            <span class="text-stone-500">Draft</span>
                            <span :class="item.draft > 0 ? 'text-amber-300' : 'text-emerald-300'">{{ item.draft }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-[1.8rem] border border-white/10 bg-[#181818] p-6 xl:col-span-4">
                <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Sorotan Agenda</p>
                <div class="mt-5 space-y-4">
                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                        <p class="text-sm text-stone-400">Agenda bulan ini</p>
                        <p class="mt-2 text-4xl font-semibold text-stone-50">{{ stats.events_this_month }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                            <p class="text-[10px] uppercase tracking-[0.18em] text-stone-500">Berbayar</p>
                            <p class="mt-2 text-2xl font-semibold text-stone-50">{{ stats.paid_events }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                            <p class="text-[10px] uppercase tracking-[0.18em] text-stone-500">Pendaftaran Buka</p>
                            <p class="mt-2 text-2xl font-semibold text-stone-50">{{ stats.open_registration_events }}</p>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                        <p class="text-[10px] uppercase tracking-[0.18em] text-stone-500">Status Pembayaran</p>
                        <div class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-stone-400">Menunggu pembayaran</span>
                                <span class="font-semibold text-amber-300">{{ stats.awaiting_payment }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-stone-400">Menunggu review</span>
                                <span class="font-semibold text-orange-300">{{ stats.pending_payment_review }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-stone-400">Terverifikasi</span>
                                <span class="font-semibold text-emerald-300">{{ stats.payment_verified }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-12">
            <div class="rounded-[1.8rem] border border-white/10 bg-[#181818] p-6 xl:col-span-7">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-stone-50">Registrasi Terbaru</h3>
                        <p class="mt-1 text-sm text-stone-400">Daftar singkat peserta terbaru berikut catatan dan status pembayarannya.</p>
                    </div>
                    <Link :href="route('admin.events.index')" class="text-sm text-stone-400 transition-colors hover:text-white">
                        Buka Manajemen Agenda
                    </Link>
                </div>

                <div v-if="recent_registrations.length > 0" class="space-y-3">
                    <article
                        v-for="reg in recent_registrations"
                        :key="reg.id"
                        class="rounded-2xl border border-white/10 bg-black/20 p-4"
                    >
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="text-base font-medium text-stone-50">{{ reg.visitor_name }}</h4>
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.18em]" :class="registrationStatusClass(reg.status)">
                                        {{ formatRegistrationStatus(reg.status) }}
                                    </span>
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.18em]" :class="paymentStatusClass(reg.payment_status)">
                                        {{ formatPaymentStatus(reg.payment_status) }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm text-stone-400">{{ reg.event_title }}</p>
                                <p v-if="reg.notes" class="mt-3 max-w-2xl text-sm leading-6 text-stone-300">
                                    {{ reg.notes }}
                                </p>
                            </div>
                            <div class="text-sm text-stone-500">
                                {{ reg.created_at }}
                            </div>
                        </div>
                    </article>
                </div>
                <div v-else class="rounded-2xl border border-dashed border-white/10 bg-black/10 px-5 py-8 text-center text-sm text-stone-500">
                    Belum ada registrasi terbaru.
                </div>
            </div>

            <div class="rounded-[1.8rem] border border-white/10 bg-[#181818] p-6 xl:col-span-5">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-stone-50">Agenda Mendatang</h3>
                        <p class="mt-1 text-sm text-stone-400">Agenda yang paling dekat dan perlu dipantau dari sisi publikasi maupun registrasi.</p>
                    </div>
                    <Link :href="route('admin.events.index')" class="text-sm text-stone-400 transition-colors hover:text-white">
                        Lihat Semua
                    </Link>
                </div>

                <div v-if="upcoming_events.length > 0" class="space-y-3">
                    <article
                        v-for="event in upcoming_events"
                        :key="event.id"
                        class="rounded-2xl border border-white/10 bg-black/20 p-4"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <Link :href="route('admin.events.show', event.id)" class="text-base font-medium text-stone-50 transition-colors hover:text-[#d98b7f]">
                                    {{ event.title }}
                                </Link>
                                <p class="mt-2 text-sm text-stone-400">{{ event.start_date }}</p>
                                <p class="mt-1 text-sm text-stone-500">{{ event.venue || 'Lokasi belum diisi' }}</p>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.18em]" :class="event.status === 'published' ? 'bg-emerald-500/15 text-emerald-300' : 'bg-stone-500/15 text-stone-300'">
                                {{ event.status === 'published' ? 'Tayang' : 'Draf' }}
                            </span>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-4 text-sm">
                            <span class="text-stone-400">{{ event.is_paid ? 'Berbayar' : 'Gratis' }}</span>
                            <span class="text-stone-300">{{ event.registrations_count }} registrasi</span>
                        </div>
                    </article>
                </div>
                <div v-else class="rounded-2xl border border-dashed border-white/10 bg-black/10 px-5 py-8 text-center text-sm text-stone-500">
                    Belum ada agenda mendatang.
                </div>
            </div>
        </section>

        <section class="mt-6 rounded-[1.8rem] border border-white/10 bg-[#181818] p-6">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-stone-50">Perlu Perhatian</h3>
                    <p class="mt-1 text-sm text-stone-400">Checklist singkat agar tim tahu mana yang perlu ditindaklanjuti lebih dulu.</p>
                </div>
                <span class="rounded-full border border-white/10 bg-white/[0.03] px-3 py-1.5 text-[11px] uppercase tracking-[0.22em] text-stone-400">
                    {{ attention_items.length ? `${attention_items.length} item` : 'Semua aman' }}
                </span>
            </div>

            <div v-if="attention_items.length" class="grid gap-4 lg:grid-cols-3">
                <article v-for="(item, index) in attention_items" :key="index" class="rounded-2xl border border-white/10 bg-black/20 p-5">
                    <p class="text-sm font-semibold text-stone-50">{{ item.title }}</p>
                    <p class="mt-3 text-sm leading-6 text-stone-400">{{ item.description }}</p>
                    <Link :href="item.action_url" class="mt-5 inline-flex items-center text-xs font-semibold uppercase tracking-[0.2em] text-[#d98b7f] transition-colors hover:text-[#ebb0a5]">
                        {{ item.action_label }}
                    </Link>
                </article>
            </div>
            <div v-else class="rounded-2xl border border-emerald-500/20 bg-emerald-500/8 px-5 py-6 text-sm text-emerald-300">
                Tidak ada item mendesak saat ini. Dashboard dalam kondisi rapi dan siap dipakai tim.
            </div>
        </section>
    </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    stats: Object,
    recent_registrations: Array,
    upcoming_events: Array,
    attention_items: Array,
    quick_links: Array,
});

const contentCards = computed(() => [
    {
        label: 'Galeri Karya',
        published: props.stats.artworks_published,
        draft: props.stats.artworks_draft,
        helper: 'Karya yang tampil di galeri publik.',
    },
    {
        label: 'Seniman',
        published: props.stats.artists_published,
        draft: props.stats.artists_draft,
        helper: 'Profil seniman yang sudah siap dibaca pengunjung.',
    },
    {
        label: 'Jurnal',
        published: props.stats.posts_published,
        draft: props.stats.posts_draft,
        helper: 'Tulisan editorial, berita, dan ulasan yang sudah tayang.',
    },
    {
        label: 'Agenda',
        published: props.stats.events_published,
        draft: props.stats.events_draft,
        helper: 'Agenda publik yang sudah tersedia di halaman event.',
    },
]);

const totalPublished = computed(() =>
    props.stats.artworks_published
    + props.stats.artists_published
    + props.stats.posts_published
    + props.stats.events_published
);

const totalDrafts = computed(() =>
    props.stats.artworks_draft
    + props.stats.artists_draft
    + props.stats.posts_draft
    + props.stats.events_draft
);

const registrationStatusClass = (status) => ({
    'bg-amber-500/15 text-amber-300': status === 'pending',
    'bg-emerald-500/15 text-emerald-300': status === 'confirmed',
    'bg-sky-500/15 text-sky-300': status === 'attended',
    'bg-rose-500/15 text-rose-300': status === 'cancelled',
});

const paymentStatusClass = (status) => ({
    'bg-amber-500/15 text-amber-300': status === 'awaiting_payment',
    'bg-orange-500/15 text-orange-300': status === 'pending_review',
    'bg-emerald-500/15 text-emerald-300': status === 'verified' || !status,
    'bg-rose-500/15 text-rose-300': status === 'rejected',
});

const formatRegistrationStatus = (status) => ({
    pending: 'Menunggu',
    confirmed: 'Terkonfirmasi',
    attended: 'Hadir',
    cancelled: 'Dibatalkan',
}[status] || status);

const formatPaymentStatus = (status) => ({
    awaiting_payment: 'Menunggu Bayar',
    pending_review: 'Menunggu Review',
    verified: 'Terverifikasi',
    rejected: 'Ditolak',
}[status || 'verified'] || status);
</script>
