<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, Mail, MapPin, Menu, Phone, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { Toaster } from '@/components/ui/sonner';

defineOptions({ inheritAttrs: false });

type School = {
    name: string;
    tagline: string;
    address: string;
    maps_url: string;
    phone: string;
    email: string;
    hours: string;
    social: Record<string, string>;
};

const page = usePage();
const school = computed(() => page.props.school as School);
const user = computed(
    () => (page.props.auth as { user: { name: string } | null }).user,
);
const menuOpen = ref(false);

const links = [
    { label: 'Beranda', href: '/' },
    { label: 'Galeri', href: '/galeri' },
    { label: 'Tentang', href: '/tentang' },
    { label: 'Kontak', href: '/kontak' },
];

watch(
    () => page.url,
    () => {
        menuOpen.value = false;
    },
);
</script>

<template>
    <div class="min-h-screen bg-[#f7f9fc] font-sans text-slate-900 antialiased">
        <header
            class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur-md"
        >
            <div
                class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-5 lg:px-8"
            >
                <Link href="/" class="group flex items-center gap-3">
                    <span
                        class="flex size-11 items-center justify-center overflow-hidden rounded-xl bg-white shadow-lg ring-1 shadow-blue-900/15 ring-slate-200 transition-transform group-hover:-rotate-3"
                    >
                        <img
                            src="/images/logo-sekolah.png"
                            :alt="`Logo ${school.name}`"
                            class="size-full object-contain p-0.5"
                        />
                    </span>
                    <span class="leading-tight">
                        <span
                            class="block text-[15px] font-extrabold tracking-tight text-[#0b1e3a]"
                        >
                            {{ school.name }}
                        </span>
                        <span
                            class="block text-[10px] font-semibold tracking-[0.18em] text-amber-600 uppercase"
                        >
                            Galeri Sekolah
                        </span>
                    </span>
                </Link>

                <nav class="hidden items-center gap-1 lg:flex">
                    <Link
                        v-for="link in links"
                        :key="link.href"
                        :href="link.href"
                        class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-[#0b1e3a]"
                        :class="{
                            'bg-blue-50! text-blue-700!':
                                link.href === '/'
                                    ? page.url === '/'
                                    : page.url.startsWith(link.href),
                        }"
                    >
                        {{ link.label }}
                    </Link>
                </nav>

                <div class="hidden items-center gap-3 lg:flex">
                    <Link
                        :href="user ? '/dashboard' : '/login'"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700"
                    >
                        {{ user ? 'Dashboard' : 'Masuk' }}
                        <ArrowRight class="size-4" />
                    </Link>
                </div>

                <button
                    type="button"
                    class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden"
                    :aria-label="menuOpen ? 'Tutup menu' : 'Buka menu'"
                    @click="menuOpen = !menuOpen"
                >
                    <X v-if="menuOpen" class="size-6" />
                    <Menu v-else class="size-6" />
                </button>
            </div>

            <div
                v-if="menuOpen"
                class="border-t border-slate-200 bg-white px-5 py-4 lg:hidden"
            >
                <nav class="flex flex-col gap-1">
                    <Link
                        v-for="link in links"
                        :key="link.href"
                        :href="link.href"
                        class="rounded-lg px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                    >
                        {{ link.label }}
                    </Link>
                    <Link
                        :href="user ? '/dashboard' : '/login'"
                        class="mt-2 rounded-lg bg-[#0b1e3a] px-4 py-3 text-center text-sm font-semibold text-white"
                    >
                        {{ user ? 'Dashboard' : 'Masuk' }}
                    </Link>
                </nav>
            </div>
        </header>

        <main>
            <slot />
        </main>

        <footer class="bg-[#0b1e3a] text-slate-300">
            <div
                class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-8"
            >
                <div>
                    <div class="flex items-center gap-3">
                        <span
                            class="flex size-10 items-center justify-center overflow-hidden rounded-xl bg-white p-0.5"
                        >
                            <img
                                src="/images/logo-sekolah.png"
                                :alt="`Logo ${school.name}`"
                                class="size-full object-contain"
                            />
                        </span>
                        <span class="font-extrabold text-white">{{
                            school.name
                        }}</span>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-slate-400">
                        {{ school.tagline }}
                    </p>
                </div>

                <div>
                    <h3
                        class="text-sm font-bold tracking-wide text-white uppercase"
                    >
                        Navigasi
                    </h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li v-for="link in links" :key="link.href">
                            <Link
                                :href="link.href"
                                class="transition hover:text-amber-400"
                            >
                                {{ link.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3
                        class="text-sm font-bold tracking-wide text-white uppercase"
                    >
                        Jelajahi
                    </h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li>
                            <Link
                                href="/galeri?kategori=Kegiatan Sekolah"
                                class="hover:text-amber-400"
                            >
                                Kegiatan Sekolah
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/galeri?kategori=Ekstrakurikuler"
                                class="hover:text-amber-400"
                            >
                                Ekstrakurikuler
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/galeri?kategori=Prestasi"
                                class="hover:text-amber-400"
                            >
                                Prestasi
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/galeri?kategori=Fasilitas"
                                class="hover:text-amber-400"
                            >
                                Fasilitas
                            </Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3
                        class="text-sm font-bold tracking-wide text-white uppercase"
                    >
                        Hubungi Kami
                    </h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-400">
                        <li class="flex gap-3">
                            <MapPin
                                class="mt-0.5 size-4 shrink-0 text-amber-400"
                            />
                            <span>
                                {{ school.address }}<br />
                                <a
                                    :href="school.maps_url"
                                    target="_blank"
                                    rel="noopener"
                                    class="text-amber-400 hover:underline"
                                >
                                    Lihat di Google Maps
                                </a>
                            </span>
                        </li>
                        <li class="flex gap-3">
                            <Phone class="size-4 shrink-0 text-amber-400" />
                            <span>{{ school.phone }}</span>
                        </li>
                        <li class="flex gap-3">
                            <Mail class="size-4 shrink-0 text-amber-400" />
                            <span>{{ school.email }}</span>
                        </li>
                    </ul>
                    <div class="mt-5 flex gap-2">
                        <a
                            v-for="(url, name) in school.social"
                            :key="name"
                            :href="url"
                            target="_blank"
                            rel="noopener"
                            class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-slate-300 capitalize transition hover:border-amber-400 hover:text-amber-400"
                        >
                            {{ name }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div
                    class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between lg:px-8"
                >
                    <span
                        >© {{ new Date().getFullYear() }} {{ school.name }}.
                        Seluruh hak cipta dilindungi.</span
                    >
                    <span
                        >Dibangun dengan sepenuh hati untuk dokumentasi
                        sekolah.</span
                    >
                </div>
            </div>
        </footer>

        <Toaster position="top-right" rich-colors />
    </div>
</template>
