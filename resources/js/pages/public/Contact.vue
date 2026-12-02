<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowRight, Clock, Mail, MapPin, Phone, Send } from '@lucide/vue';
import { computed } from 'vue';

defineOptions({ inheritAttrs: false });

type School = {
    name: string;
    address: string;
    maps_url: string;
    maps_embed_url: string;
    phone: string;
    whatsapp: string;
    email: string;
    hours: string;
};

const school = computed(() => usePage().props.school as School);
const whatsappUrl = computed(
    () =>
        `https://wa.me/${school.value.whatsapp}?text=${encodeURIComponent('Halo, saya ingin mengetahui informasi tentang SMK TI Dwiguna.')}`,
);

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

const submit = () => {
    form.post('/kontak', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Hubungi Kami" />

    <section class="relative overflow-hidden bg-[#0b1e3a]">
        <img
            src="/images/students-group.jpg"
            alt=""
            class="absolute inset-0 size-full object-cover opacity-25"
        />
        <div
            class="absolute inset-0 bg-gradient-to-r from-[#061225] via-[#061225]/90 to-transparent"
        ></div>
        <div class="relative mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/10 px-4 py-1.5 text-xs font-bold tracking-[0.16em] text-amber-300 uppercase"
            >
                <Mail class="size-3.5" />
                Hubungi Sekolah
            </span>
            <h1
                class="mt-5 text-4xl font-extrabold tracking-tight text-white sm:text-5xl"
            >
                Mari Berbicara
            </h1>
            <p
                class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base"
            >
                Ada pertanyaan tentang pendaftaran, kegiatan, atau galeri
                sekolah? Tim kami siap membantu.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-14 lg:px-8 lg:py-20">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <span
                    class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700"
                    ><MapPin class="size-5"
                /></span>
                <h2 class="mt-4 text-sm font-bold text-[#0b1e3a]">Alamat</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    {{ school.address }}
                </p>
                <a
                    :href="school.maps_url"
                    target="_blank"
                    rel="noopener"
                    class="mt-2 inline-block text-sm font-bold text-blue-700 hover:underline"
                >
                    Buka di Google Maps
                </a>
            </div>
            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <span
                    class="flex size-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"
                    ><Phone class="size-5"
                /></span>
                <h2 class="mt-4 text-sm font-bold text-[#0b1e3a]">
                    Telepon & WhatsApp
                </h2>
                <p class="mt-2 text-sm text-slate-500">{{ school.phone }}</p>
                <a
                    :href="whatsappUrl"
                    target="_blank"
                    rel="noopener"
                    class="mt-2 inline-block text-sm font-bold text-blue-700 hover:underline"
                >
                    Chat via WhatsApp
                </a>
            </div>
            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <span
                    class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"
                    ><Mail class="size-5"
                /></span>
                <h2 class="mt-4 text-sm font-bold text-[#0b1e3a]">Email</h2>
                <a
                    :href="`mailto:${school.email}`"
                    class="mt-2 block text-sm text-blue-700 hover:underline"
                    >{{ school.email }}</a
                >
            </div>
            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <span
                    class="flex size-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600"
                    ><Clock class="size-5"
                /></span>
                <h2 class="mt-4 text-sm font-bold text-[#0b1e3a]">
                    Jam Operasional
                </h2>
                <p class="mt-2 text-sm text-slate-500">{{ school.hours }}</p>
            </div>
        </div>

        <div
            class="mt-8 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"
        >
            <iframe
                :src="school.maps_embed_url"
                :title="`Lokasi ${school.name} di Google Maps`"
                class="h-72 w-full sm:h-96"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:px-6"
            >
                <p class="text-sm text-slate-600">{{ school.address }}</p>
                <a
                    :href="school.maps_url"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1.5 text-sm font-bold text-blue-700 hover:underline"
                >
                    Petunjuk arah <ArrowRight class="size-4" />
                </a>
            </div>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <div
                    class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
                >
                    <span
                        class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                        >Formulir Pesan</span
                    >
                    <h2 class="mt-2 text-2xl font-extrabold text-[#0b1e3a]">
                        Kirim Pesan kepada Kami
                    </h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Isi formulir berikut dan kami akan merespons secepatnya.
                    </p>

                    <form class="mt-6 space-y-5" @submit.prevent="submit">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label
                                    for="name"
                                    class="block text-sm font-bold text-slate-700"
                                    >Nama Lengkap</label
                                >
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    placeholder="Nama Anda"
                                    class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm transition outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                />
                                <p
                                    v-if="form.errors.name"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ form.errors.name }}
                                </p>
                            </div>
                            <div>
                                <label
                                    for="email"
                                    class="block text-sm font-bold text-slate-700"
                                    >Email</label
                                >
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    placeholder="nama@email.com"
                                    class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm transition outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                />
                                <p
                                    v-if="form.errors.email"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ form.errors.email }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <label
                                for="subject"
                                class="block text-sm font-bold text-slate-700"
                                >Subjek
                                <span class="font-normal text-slate-400"
                                    >(opsional)</span
                                ></label
                            >
                            <input
                                id="subject"
                                v-model="form.subject"
                                type="text"
                                placeholder="Topik pesan"
                                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm transition outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            />
                            <p
                                v-if="form.errors.subject"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.subject }}
                            </p>
                        </div>
                        <div>
                            <label
                                for="message"
                                class="block text-sm font-bold text-slate-700"
                                >Pesan</label
                            >
                            <textarea
                                id="message"
                                v-model="form.message"
                                rows="5"
                                required
                                minlength="10"
                                placeholder="Tulis pesan Anda di sini..."
                                class="mt-2 w-full resize-none rounded-xl border border-slate-300 px-4 py-2.5 text-sm transition outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            ></textarea>
                            <p
                                v-if="form.errors.message"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.message }}
                            </p>
                        </div>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#0b1e3a] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#123a6b] disabled:opacity-60"
                        >
                            <Send class="size-4" />
                            {{
                                form.processing ? 'Mengirim...' : 'Kirim Pesan'
                            }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div
                    class="relative h-full min-h-80 overflow-hidden rounded-3xl"
                >
                    <img
                        src="/images/teamwork.jpg"
                        alt="Tim sekolah"
                        class="absolute inset-0 size-full object-cover"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#061225] via-[#061225]/30 to-transparent"
                    ></div>
                    <div class="absolute inset-x-0 bottom-0 p-7 text-white">
                        <h3 class="text-xl font-extrabold">
                            Bersama Membangun Masa Depan
                        </h3>
                        <p class="mt-2 text-sm text-slate-300">
                            Setiap pertanyaan Anda adalah langkah awal untuk
                            mengenal SMK TI Dwiguna lebih dekat.
                        </p>
                        <Link
                            href="/galeri"
                            class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-amber-400"
                        >
                            Jelajahi galeri <ArrowRight class="size-4" />
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
