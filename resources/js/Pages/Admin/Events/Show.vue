<template>
    <AdminLayout>
        <template #header>
            Registrasi Event
        </template>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div v-if="$page.props.flash?.message" class="md:col-span-3 rounded-lg border border-green-800 bg-green-900/30 px-4 py-3 text-sm text-green-300">
                {{ $page.props.flash.message }}
            </div>
            <div v-if="$page.props.errors?.capacity" class="md:col-span-3 rounded-lg border border-red-800 bg-red-900/30 px-4 py-3 text-sm text-red-300">
                {{ $page.props.errors.capacity }}
            </div>

            <div class="md:col-span-3 flex flex-col gap-4 rounded-2xl border border-gray-700 bg-gray-800/70 p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.24em] text-gray-500">Event</p>
                        <h1 class="mt-2 text-2xl font-semibold text-white">{{ event.title }}</h1>
                        <p class="mt-2 text-sm text-gray-400">
                            {{ event.start_date }}
                            <span v-if="event.event_time"> • {{ event.event_time }} WIB</span>
                            <span> • {{ event.location_type }}</span>
                        </p>
                    </div>
                    <Link :href="route('admin.events.index')" class="inline-flex items-center text-sm text-gray-400 hover:text-white transition-colors">
                        &larr; Kembali ke Event
                    </Link>
                </div>
            </div>
            
            <!-- Event Summary -->
            <div class="bg-gray-800 rounded-2xl shadow-sm border border-gray-700 p-6">
                <h3 class="text-lg font-medium text-white mb-4">Detail Event</h3>
                <div v-if="event.featured_image_url" class="mb-4">
                     <img :src="event.featured_image_url" class="rounded border border-gray-600 w-full h-auto object-cover max-h-48">
                </div>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500">Tipe</dt>
                        <dd class="text-gray-300 font-medium">{{ event.event_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Jam</dt>
                        <dd class="text-gray-300 font-medium">{{ event.event_time ? `${event.event_time} WIB` : 'Belum diatur' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd class="text-gray-300">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" :class="event.status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'">
                                {{ event.status }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Total Registrasi</dt>
                        <dd class="text-rose-400 font-bold text-lg">{{ event.registrations_count }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Kuota</dt>
                        <dd class="text-gray-300 font-medium">{{ event.capacity ? `${event.remaining_slots} / ${event.capacity} slot tersisa` : 'Tanpa batas kuota' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Pengaturan Pembayaran</dt>
                        <dd class="text-gray-300 font-medium">
                            {{ event.is_paid ? formatPrice(event.price, event.currency) : 'Event Gratis' }}
                        </dd>
                    </div>
                    <div v-if="event.payment_destination">
                        <dt class="text-gray-500">Tujuan Pembayaran</dt>
                        <dd class="text-gray-300 leading-relaxed">{{ event.payment_destination }}</dd>
                    </div>
                    <div v-if="event.registration_deadline">
                        <dt class="text-gray-500">Batas Registrasi</dt>
                        <dd class="text-gray-300">{{ event.registration_deadline }}</dd>
                    </div>
                </dl>

                <div v-if="event.payment_instructions" class="mt-5 rounded-2xl border border-gray-700 bg-gray-900/50 p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Petunjuk Pembayaran</p>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-300">{{ event.payment_instructions }}</p>
                </div>
                
                <div class="mt-6 pt-6 border-t border-gray-700">
                     <Link :href="route('admin.events.edit', event.id)" class="w-full flex justify-center py-2 px-4 border border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-300 hover:bg-gray-700">
                        Edit Event
                    </Link>
                </div>
            </div>

            <!-- Registrations List -->
            <div class="md:col-span-2 bg-gray-800 rounded-2xl shadow-sm border border-gray-700 overflow-hidden">
                <div class="border-b border-gray-700 bg-gray-900/50 px-6 py-4">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-white">Daftar Pengunjung</h3>
                            <p class="mt-1 text-sm text-gray-400">
                                Menampilkan {{ filteredRegistrations.length }} dari {{ event.registrations_count }} pengunjung
                            </p>
                        </div>
                        <div class="grid w-full gap-3 sm:grid-cols-3 lg:max-w-3xl">
                            <div class="sm:col-span-1">
                                <label for="registration-search" class="sr-only">Cari Pengunjung</label>
                                <input
                                    id="registration-search"
                                    v-model="searchQuery"
                                    type="text"
                                    class="block w-full rounded-lg border border-gray-600 bg-gray-900 px-3 py-2 text-sm text-white placeholder:text-gray-500 focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/30"
                                    placeholder="Cari nama pengunjung..."
                                >
                            </div>
                            <div>
                                <label for="attendance-filter" class="sr-only">Filter Status Kehadiran</label>
                                <select
                                    id="attendance-filter"
                                    v-model="statusFilter"
                                    class="block w-full rounded-lg border border-gray-600 bg-gray-900 px-3 py-2 text-sm text-white focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/30"
                                >
                                    <option value="all">Semua Status Kehadiran</option>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Dikonfirmasi</option>
                                    <option value="attended">Hadir</option>
                                    <option value="cancelled">Dibatalkan</option>
                                </select>
                            </div>
                            <div>
                                <label for="payment-filter" class="sr-only">Filter Status Pembayaran</label>
                                <select
                                    id="payment-filter"
                                    v-model="paymentFilter"
                                    class="block w-full rounded-lg border border-gray-600 bg-gray-900 px-3 py-2 text-sm text-white focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/30"
                                >
                                    <option value="all">Semua Status Pembayaran</option>
                                    <option value="awaiting_payment">Menunggu Bayar</option>
                                    <option value="pending_review">Perlu Review</option>
                                    <option value="verified">Terverifikasi</option>
                                    <option value="rejected">Ditolak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2" v-if="searchQuery || statusFilter !== 'all' || paymentFilter !== 'all'">
                        <button
                            type="button"
                            @click="resetFilters"
                            class="inline-flex items-center rounded-full border border-gray-600 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-gray-300 transition-colors hover:border-gray-500 hover:text-white"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>
                
                <div v-if="event.registrations.length === 0" class="p-6 text-center text-gray-400">
                    <p>Belum ada registrasi pengunjung.</p>
                </div>

                <div v-else-if="filteredRegistrations.length === 0" class="p-6 text-center text-gray-400">
                    <p>Tidak ada pengunjung yang cocok dengan pencarian Anda.</p>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Pengunjung</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Kontak</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status Pembayaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Bukti</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            <tr v-for="reg in filteredRegistrations" :key="reg.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-white">{{ reg.visitor_name }}</div>
                                    <div class="text-xs text-gray-500">{{ reg.created_at }}</div>
                                    <div v-if="reg.notes" class="mt-2 max-w-xs text-xs leading-6 text-gray-400">{{ reg.notes }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-300">{{ reg.visitor_email }}</div>
                                    <div class="text-sm text-gray-400">{{ reg.visitor_phone }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <select 
                                            v-model="reg.status" 
                                            @change="updateRegistration(reg)"
                                            class="block w-full min-w-[10rem] rounded-lg border border-gray-500 bg-gray-900 px-3 py-2 text-sm font-semibold text-white focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/30"
                                        >
                                            <option value="pending" class="text-white">Pending</option>
                                            <option value="confirmed" class="text-white">Dikonfirmasi</option>
                                            <option value="attended" class="text-white">Hadir</option>
                                            <option value="cancelled" class="text-white">Dibatalkan</option>
                                        </select>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <select
                                        v-model="reg.payment_status"
                                        @change="updateRegistration(reg)"
                                        class="block w-full min-w-[11rem] rounded-lg border border-gray-500 bg-gray-900 px-3 py-2 text-sm font-semibold text-white focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/30"
                                    >
                                        <option value="awaiting_payment">Menunggu Bayar</option>
                                        <option value="pending_review">Perlu Review</option>
                                        <option value="verified">Terverifikasi</option>
                                        <option value="rejected">Ditolak</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a
                                        v-if="reg.payment_proof_url"
                                        :href="reg.payment_proof_url"
                                        target="_blank"
                                        class="inline-flex items-center rounded-md border border-rose-500/40 px-3 py-1.5 text-sm text-rose-300 hover:bg-rose-500/10 transition-colors"
                                    >
                                        View Proof
                                    </a>
                                    <span v-else class="text-sm text-gray-500">Belum ada</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button @click="deleteRegistration(reg.id)" class="inline-flex items-center rounded-md border border-red-500/40 px-3 py-1.5 text-red-300 hover:bg-red-500/10 transition-colors">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

const props = defineProps({
    event: Object,
});

const searchQuery = ref('');
const statusFilter = ref('all');
const paymentFilter = ref('all');

const filteredRegistrations = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    return props.event.registrations.filter((registration) => {
        const matchesSearch = !query || [
            registration.visitor_name,
            registration.visitor_email,
            registration.visitor_phone,
        ]
            .filter(Boolean)
            .some((value) => value.toLowerCase().includes(query));

        const matchesStatus = statusFilter.value === 'all' || registration.status === statusFilter.value;
        const matchesPayment = paymentFilter.value === 'all' || registration.payment_status === paymentFilter.value;

        return matchesSearch && matchesStatus && matchesPayment;
    });
});

const resetFilters = () => {
    searchQuery.value = '';
    statusFilter.value = 'all';
    paymentFilter.value = 'all';
};

const updateRegistration = (registration) => {
    router.put(route('admin.event-registrations.update', registration.id), {
        status: registration.status,
        payment_status: registration.payment_status,
    }, { preserveScroll: true });
};

const formatPrice = (value, currency = 'IDR') => {
    if (value === null || value === undefined) {
        return 'By request';
    }

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency,
        maximumFractionDigits: 0,
    }).format(value);
};

const deleteRegistration = (id) => {
    if (confirm('Are you sure you want to delete this registration?')) {
        router.delete(route('admin.event-registrations.destroy', id), { preserveScroll: true });
    }
};
</script>
