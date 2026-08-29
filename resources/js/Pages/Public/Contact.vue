<template>
    <AppLayout>
        <section class="relative overflow-hidden border-b border-neutral-200 bg-[radial-gradient(circle_at_top_left,#eadbc7_0%,#f6f0e7_44%,#fbfaf7_100%)]">
            <div class="pointer-events-none absolute inset-0 opacity-70">
                <div class="absolute left-[-3rem] top-12 h-56 w-56 rounded-full bg-amber-200/40 blur-3xl"></div>
                <div class="absolute right-[-5rem] top-20 h-80 w-80 rounded-full bg-stone-300/40 blur-3xl"></div>
            </div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-end">
                    <div class="max-w-2xl">
                        <p class="text-[11px] uppercase tracking-[0.34em] text-neutral-400">{{ contact.eyebrow }}</p>
                        <h1 class="mt-5 font-serif text-4xl leading-tight text-neutral-900 md:text-6xl">{{ contact.title }}</h1>
                        <p class="mt-5 text-sm leading-7 text-neutral-600 md:text-base">{{ contact.description }}</p>
                        <div class="mt-8 flex flex-wrap gap-4">
                            <a
                                v-if="contact.primary_cta_label && contact.primary_cta_url"
                                :href="contact.primary_cta_url"
                                class="inline-flex items-center rounded-full bg-neutral-900 px-6 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-rose-700"
                            >
                                {{ contact.primary_cta_label }}
                            </a>
                            <a
                                v-if="whatsAppUrl"
                                :href="whatsAppUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center rounded-full border border-neutral-300 px-6 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-900 transition-colors hover:border-rose-700 hover:text-rose-700"
                            >
                                WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-neutral-200 bg-white/90 p-6 shadow-[0_20px_50px_rgba(30,24,20,0.06)] backdrop-blur-sm">
                        <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Akses Cepat</p>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-4">
                                <p class="text-[11px] uppercase tracking-[0.22em] text-neutral-400">Email</p>
                                <p class="mt-2 text-sm leading-6 text-neutral-800">{{ contact.email || 'Belum diatur' }}</p>
                            </div>
                            <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-4">
                                <p class="text-[11px] uppercase tracking-[0.22em] text-neutral-400">Telepon</p>
                                <p class="mt-2 text-sm leading-6 text-neutral-800">{{ contact.phone || 'Belum diatur' }}</p>
                            </div>
                            <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-4">
                                <p class="text-[11px] uppercase tracking-[0.22em] text-neutral-400">WhatsApp</p>
                                <p class="mt-2 text-sm leading-6 text-neutral-800">{{ contact.whatsapp || 'Belum diatur' }}</p>
                            </div>
                            <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-4">
                                <p class="text-[11px] uppercase tracking-[0.22em] text-neutral-400">Jam Operasional</p>
                                <p class="mt-2 text-sm leading-6 text-neutral-800">{{ contact.hours || 'Sesuai perjanjian' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
                <div class="rounded-[2rem] border border-neutral-200 bg-white p-6 shadow-[0_18px_40px_rgba(30,24,20,0.05)]">
                    <p class="text-[11px] uppercase tracking-[0.28em] text-neutral-400">Alamat</p>
                    <h2 class="mt-4 font-serif text-3xl text-neutral-900">Kunjungi ruang kami.</h2>
                    <p class="mt-4 text-sm leading-7 text-neutral-600 whitespace-pre-line">{{ contact.address || 'Alamat belum diatur dari dashboard.' }}</p>

                    <div class="mt-8 space-y-4 border-t border-neutral-200 pt-6">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.22em] text-neutral-400">Email</p>
                            <a v-if="contact.email" :href="`mailto:${contact.email}`" class="mt-2 inline-flex text-sm text-neutral-900 transition-colors hover:text-rose-700">
                                {{ contact.email }}
                            </a>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.22em] text-neutral-400">Telepon</p>
                            <a v-if="contact.phone" :href="phoneLink" class="mt-2 inline-flex text-sm text-neutral-900 transition-colors hover:text-rose-700">
                                {{ contact.phone }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-[2rem] border border-neutral-200 bg-neutral-950 shadow-[0_24px_60px_rgba(25,20,15,0.12)]">
                    <div class="flex h-full min-h-[24rem] flex-col justify-between bg-[linear-gradient(135deg,rgba(18,16,14,0.92),rgba(18,16,14,0.55)),radial-gradient(circle_at_top_right,rgba(245,199,139,0.24),transparent_38%)] p-8 text-white">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.28em] text-white/45">Ruang Percakapan</p>
                            <h2 class="mt-5 font-serif text-3xl leading-tight md:text-4xl">Kami terbuka untuk pameran, kerja sama kuratorial, dan program publik.</h2>
                        </div>
                        <div class="space-y-4">
                            <p class="max-w-2xl text-sm leading-7 text-white/70">
                                Bila Anda ingin mengundang pameran, membicarakan kolaborasi lintas disiplin, atau sekadar menghubungi tim untuk pertanyaan program, gunakan salah satu kanal di samping.
                            </p>
                            <a
                                v-if="contact.map_url"
                                :href="contact.map_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center rounded-full border border-white/20 px-5 py-3 text-xs font-semibold uppercase tracking-[0.22em] text-white transition-colors hover:bg-white/10"
                            >
                                Buka Peta
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import AppLayout from '../../Layouts/Public/AppLayout.vue';

const props = defineProps({
    contact: Object,
});

const normalizePhone = (value) => (value || '').replace(/[^\d+]/g, '');

const phoneLink = computed(() => {
    const phone = normalizePhone(props.contact?.phone);
    return phone ? `tel:${phone}` : null;
});

const whatsAppUrl = computed(() => {
    const raw = normalizePhone(props.contact?.whatsapp);

    if (!raw) {
        return null;
    }

    const normalized = raw.startsWith('+') ? raw.slice(1) : raw;
    return `https://wa.me/${normalized}`;
});
</script>
