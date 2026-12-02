<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Camera, Filter, Images } from '@lucide/vue';
import AlbumCard from '@/components/gallery/AlbumCard.vue';

defineOptions({ inheritAttrs: false });

type Album = {
    slug: string;
    title: string;
    category: string;
    description: string | null;
    cover_image: string;
    event_date: string | null;
    photos_count: number;
};

type Category = { name: string; image: string; count: number };

defineProps<{
    albums: Album[];
    categories: Category[];
    activeCategory: string | null;
    stats: { albums: number; photos: number; categories: number };
}>();

const categoryHref = (name: string | null) =>
    name ? `/galeri?kategori=${encodeURIComponent(name)}` : '/galeri';
</script>

<template>
    <Head title="Galeri Kegiatan" />

    <section class="relative overflow-hidden bg-[#0b1e3a]">
        <img
            src="/images/classroom.jpg"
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
                <Images class="size-3.5" />
                Dokumentasi Sekolah
            </span>
            <h1
                class="mt-5 text-4xl font-extrabold tracking-tight text-white sm:text-5xl"
            >
                Galeri Kegiatan
            </h1>
            <p
                class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base"
            >
                Kumpulan momen belajar, prestasi, dan kehidupan sehari-hari
                siswa SMK TI Dwiguna dalam satu tempat.
            </p>
            <div class="mt-7 flex flex-wrap gap-5 text-sm text-slate-300">
                <span class="flex items-center gap-2"
                    ><Camera class="size-4 text-amber-400" />
                    {{ stats.photos }} foto</span
                >
                <span class="flex items-center gap-2"
                    ><Images class="size-4 text-amber-400" />
                    {{ stats.albums }} album</span
                >
                <span class="flex items-center gap-2"
                    ><Filter class="size-4 text-amber-400" />
                    {{ stats.categories }} kategori</span
                >
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
        <div class="flex flex-wrap items-center gap-2">
            <Link
                :href="categoryHref(null)"
                class="rounded-full px-4 py-2 text-sm font-bold transition"
                :class="
                    !activeCategory
                        ? 'bg-[#0b1e3a] text-white shadow-md'
                        : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-300 hover:text-blue-700'
                "
            >
                Semua Album
            </Link>
            <Link
                v-for="category in categories"
                :key="category.name"
                :href="categoryHref(category.name)"
                class="rounded-full px-4 py-2 text-sm font-bold transition"
                :class="
                    activeCategory === category.name
                        ? 'bg-[#0b1e3a] text-white shadow-md'
                        : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-300 hover:text-blue-700'
                "
            >
                {{ category.name }}
                <span class="ml-1 text-xs opacity-70"
                    >({{ category.count }})</span
                >
            </Link>
        </div>

        <div class="mt-8 flex items-center justify-between">
            <p class="text-sm text-slate-500">
                Menampilkan
                <strong class="text-[#0b1e3a]">{{ albums.length }}</strong>
                album{{
                    activeCategory ? ` dalam kategori ${activeCategory}` : ''
                }}
            </p>
            <Link
                href="/"
                class="text-sm font-semibold text-blue-700 hover:text-blue-900"
            >
                Kembali ke beranda
            </Link>
        </div>

        <div
            v-if="albums.length"
            class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
        >
            <AlbumCard
                v-for="album in albums"
                :key="album.slug"
                :album="album"
            />
        </div>

        <div
            v-else
            class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-white py-20 text-center"
        >
            <Images class="mx-auto size-10 text-slate-300" />
            <h2 class="mt-4 text-lg font-bold text-[#0b1e3a]">
                Belum ada album di kategori ini
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Coba pilih kategori lain untuk melihat dokumentasi sekolah.
            </p>
            <Link
                href="/galeri"
                class="mt-6 inline-block rounded-xl bg-[#0b1e3a] px-5 py-2.5 text-sm font-bold text-white"
            >
                Lihat semua album
            </Link>
        </div>
    </section>
</template>
