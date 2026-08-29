<template>
    <AdminLayout>
        <template #header>
            Agenda
        </template>

        <section class="rounded-[1.8rem] border border-white/10 bg-[#181818] p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-stone-50">Manajemen Agenda</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-7 text-stone-400">
                        Halaman agenda saya rapikan agar admin cepat membaca jadwal, kuota, dan tekanan operasional tanpa berpindah ke banyak kolom tabel.
                    </p>
                </div>
                <Link
                    :href="route('admin.events.create')"
                    class="inline-flex items-center justify-center rounded-full bg-[#a53a35] px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-[#bc4a44]"
                >
                    Tambah Agenda
                </Link>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-4">
                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Total Agenda</p>
                    <p class="mt-2 text-3xl font-semibold text-stone-50">{{ stats.total }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Dipublikasikan</p>
                    <p class="mt-2 text-3xl font-semibold text-stone-50">{{ stats.published }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Agenda Berbayar</p>
                    <p class="mt-2 text-3xl font-semibold text-stone-50">{{ stats.paid }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">Registrasi Aktif</p>
                    <p class="mt-2 text-3xl font-semibold text-stone-50">{{ stats.open_registration }}</p>
                </div>
            </div>
        </section>

        <section class="mt-6 rounded-[1.8rem] border border-white/10 bg-[#181818] p-5">
            <div class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_14rem_9rem]">
                <div>
                    <label for="event-search" class="mb-2 block text-[10px] uppercase tracking-[0.24em] text-stone-500">Cari Agenda</label>
                    <input
                        id="event-search"
                        v-model="searchQuery"
                        type="text"
                        class="block w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white placeholder:text-stone-500 focus:border-[#a53a35] focus:outline-none focus:ring-2 focus:ring-[#a53a35]/20"
                        placeholder="Cari judul, tipe, lokasi, atau venue..."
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

        <section v-if="events.data.length === 0" class="mt-6 rounded-[1.8rem] border border-dashed border-white/10 bg-black/10 px-6 py-12 text-center text-stone-500">
            Belum ada agenda. Tambahkan agenda pertama untuk mulai.
        </section>

        <section v-else-if="filteredEvents.length === 0" class="mt-6 rounded-[1.8rem] border border-dashed border-white/10 bg-black/10 px-6 py-12 text-center text-stone-500">
            Tidak ada agenda yang cocok dengan pencarian Anda.
        </section>

        <section v-else class="mt-6 grid gap-4 xl:grid-cols-2">
            <article
                v-for="event in filteredEvents"
                :key="event.id"
                class="rounded-[1.7rem] border border-white/10 bg-[#181818] p-5"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-semibold text-stone-50">{{ event.title }}</h3>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.18em]" :class="statusClass(event.status)">
                                {{ formatStatus(event.status) }}
                            </span>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2 text-[11px] uppercase tracking-[0.2em] text-stone-500">
                            <span>{{ event.event_type }}</span>
                            <span>• {{ event.location_type }}</span>
                            <span v-if="event.event_time">• {{ event.event_time }} WIB</span>
                        </div>
                    </div>
                    <div class="text-right text-xs text-stone-500">
                        <div>{{ event.start_date }}</div>
                        <div class="mt-1">{{ event.end_date }}</div>
                    </div>
                </div>

                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-black/20 px-4 py-3">
                        <p class="text-[10px] uppercase tracking-[0.18em] text-stone-500">Venue</p>
                        <p class="mt-2 text-sm text-stone-300">{{ event.venue || 'Belum diisi' }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/20 px-4 py-3">
                        <p class="text-[10px] uppercase tracking-[0.18em] text-stone-500">Biaya</p>
                        <p class="mt-2 text-sm text-stone-300">{{ event.is_paid ? formatPrice(event.price, event.currency) : 'Gratis' }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/20 px-4 py-3">
                        <p class="text-[10px] uppercase tracking-[0.18em] text-stone-500">Registrasi</p>
                        <p class="mt-2 text-sm text-stone-300">{{ event.registrations_count }} masuk</p>
                        <p class="mt-1 text-xs text-stone-500">{{ event.payment_pending_count }} perlu follow-up</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-2">
                    <a
                        v-if="event.preview_url"
                        :href="event.preview_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-full border border-sky-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-sky-300 transition-colors hover:bg-sky-500/10"
                    >
                        Lihat Publik
                    </a>
                    <Link
                        :href="route('admin.events.show', event.id)"
                        class="inline-flex items-center rounded-full border border-emerald-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-300 transition-colors hover:bg-emerald-500/10"
                    >
                        Registrasi
                    </Link>
                    <Link
                        :href="route('admin.events.edit', event.id)"
                        class="inline-flex items-center rounded-full border border-indigo-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-300 transition-colors hover:bg-indigo-500/10"
                    >
                        Ubah
                    </Link>
                    <button
                        type="button"
                        class="inline-flex items-center rounded-full border border-rose-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-rose-300 transition-colors hover:bg-rose-500/10"
                        @click="deleteEvent(event.id)"
                    >
                        Hapus
                    </button>
                </div>
            </article>
        </section>

        <div class="mt-6 rounded-[1.6rem] border border-white/10 bg-[#181818] px-5 py-4" v-if="events.links && events.links.length > 3">
            <div class="flex justify-between gap-3 sm:hidden">
                <Link v-if="events.prev_page_url" :href="events.prev_page_url" class="rounded-xl border border-white/10 px-4 py-2 text-sm text-stone-300 hover:bg-white/[0.04]">Sebelumnya</Link>
                <Link v-if="events.next_page_url" :href="events.next_page_url" class="rounded-xl border border-white/10 px-4 py-2 text-sm text-stone-300 hover:bg-white/[0.04]">Berikutnya</Link>
            </div>
            <div class="hidden sm:flex sm:justify-center sm:gap-2">
                <Link
                    v-for="(link, index) in events.links"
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
    events: Object,
    stats: Object,
});

const searchQuery = ref('');
const statusFilter = ref('all');

const filteredEvents = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    return props.events.data.filter((event) =>
        (statusFilter.value === 'all' || event.status === statusFilter.value) &&
        (
            !query ||
            [event.title, event.event_type, event.location_type, event.venue, event.status]
                .filter(Boolean)
                .some((value) => value.toLowerCase().includes(query))
        )
    );
});

const resetFilters = () => {
    searchQuery.value = '';
    statusFilter.value = 'all';
};

const deleteEvent = (id) => {
    if (window.confirm('Hapus agenda ini beserta data registrasinya?')) {
        router.delete(route('admin.events.destroy', id));
    }
};

const formatPrice = (value, currency = 'IDR') => {
    if (value === null || value === undefined) {
        return 'Sesuai permintaan';
    }

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency,
        maximumFractionDigits: 0,
    }).format(value);
};

const formatStatus = (status) => status === 'published' ? 'Tayang' : 'Draf';

const statusClass = (status) => status === 'published'
    ? 'bg-emerald-500/15 text-emerald-300'
    : 'bg-amber-500/15 text-amber-300';
</script>
