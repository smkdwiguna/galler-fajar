<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Award,
    BookOpen,
    Camera,
    Cpu,
    Images,
    Sparkles,
} from '@lucide/vue';
import AlbumCard from '@/components/gallery/AlbumCard.vue';
import PhotoCarousel from '@/components/gallery/PhotoCarousel.vue';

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

type Photo = {
    id: number;
    image_path: string;
    caption: string | null;
    album_title: string | null;
    album_slug: string | null;
};

type Category = {
    name: string;
    image: string;
    count: number;
};

type FeaturedAlbum = {
    title: string;
    slug: string;
    description: string | null;
    photos: { id: number; image_path: string; caption: string | null }[];
};

withDefaults(
    defineProps<{
        albums: Album[];
        photos: Photo[];
        categories: Category[];
        stats: { albums: number; photos: number; categories: number };
        featuredAlbum?: FeaturedAlbum | null;
    }>(),
    {
        featuredAlbum: null,
    },
);

const categoryHref = (name: string) =>
    `/galeri?kategori=${encodeURIComponent(name)}`;

const features = [
    { title: 'Pembelajaran Berbasis Teknologi', icon: Cpu },
    { title: 'Ekstrakurikuler Beragam', icon: Sparkles },
    { title: 'Prestasi Siswa Tingkat Daerah', icon: Award },
];
</script>

<template>
    <Head title="Beranda" />

    <!-- Hero -->
    <section class="relative overflow-hidden bg-[#0b1e3a]">
        <img
            src="/images/hero-students.jpg"
            alt="Suasana belajar di SMK TI Dwiguna"
            class="absolute inset-0 size-full object-cover opacity-40"
        />
        <div
            class="absolute inset-0 bg-gradient-to-r from-[#061225] via-[#061225]/90 to-[#0b1e3a]/20"
        ></div>
        <div
            class="absolute -top-32 -right-32 size-[420px] rounded-full bg-blue-500/10 blur-3xl"
        ></div>

        <div class="relative mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-28">
            <div class="max-w-3xl">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/10 px-4 py-1.5 text-xs font-bold tracking-[0.16em] text-amber-300 uppercase"
                >
                    <Camera class="size-3.5" />
                    Galeri Resmi Sekolah
                </span>

                <h1
                    class="mt-6 text-4xl leading-[1.1] font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl"
                >
                    Setiap Momen,<br />
                    <span class="text-amber-400">Sebuah Cerita Sekolah.</span>
                </h1>

                <p
                    class="mt-6 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg"
                >
                    Saksikan kegiatan belajar, prestasi, dan kebersamaan warga
                    <strong class="font-semibold text-white"
                        >SMK TI Dwiguna</strong
                    >
                    melalui koleksi foto yang merekam perjalanan kami setiap
                    hari.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <Link
                        href="/galeri"
                        class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-[#0b1e3a] shadow-lg shadow-amber-900/20 transition hover:bg-amber-300"
                    >
                        Jelajahi Galeri
                        <ArrowRight class="size-4" />
                    </Link>
                    <Link
                        href="/tentang"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/25 px-6 py-3 text-sm font-bold text-white transition hover:border-white/60 hover:bg-white/10"
                    >
                        Kenali Sekolah Kami
                    </Link>
                </div>
            </div>

            <div class="mt-16 grid max-w-3xl grid-cols-2 gap-4 sm:grid-cols-4">
                <div
                    v-for="item in [
                        { value: stats.albums, label: 'Album Kegiatan' },
                        { value: stats.photos, label: 'Foto Tersimpan' },
                        { value: stats.categories, label: 'Kategori' },
                        { value: '2012', label: 'Tahun Berdiri' },
                    ]"
                    :key="item.label"
                    class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm"
                >
                    <div class="text-2xl font-extrabold text-white sm:text-3xl">
                        {{ item.value }}
                    </div>
                    <div class="mt-1 text-xs font-medium text-slate-300">
                        {{ item.label }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured swipeable album -->
    <section
        v-if="featuredAlbum"
        class="mx-auto max-w-7xl px-5 pt-16 pb-4 lg:px-8 lg:pt-20"
    >
        <div
            class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
        >
            <div>
                <span
                    class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                    >Sorotan Kegiatan</span
                >
                <h2
                    class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                >
                    {{ featuredAlbum.title }}
                </h2>
                <p
                    v-if="featuredAlbum.description"
                    class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-500"
                >
                    {{ featuredAlbum.description }}
                </p>
            </div>
            <Link
                :href="`/galeri/${featuredAlbum.slug}`"
                class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900"
            >
                Buka album <ArrowRight class="size-4" />
            </Link>
        </div>

        <PhotoCarousel
            :photos="featuredAlbum.photos"
            :title="featuredAlbum.title"
            :link="`/galeri/${featuredAlbum.slug}`"
            link-label="Lihat semua foto"
        />
    </section>

    <!-- Featured albums -->
    <section class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
        <div
            class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
        >
            <div>
                <span
                    class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                    >Galeri Pilihan</span
                >
                <h2
                    class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                >
                    Momen yang Tak Terlupakan
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-500">
                    Pilihan album terbaru yang menampilkan keseharian dan
                    pencapaian siswa di sekolah.
                </p>
            </div>
            <Link
                href="/galeri"
                class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900"
            >
                Lihat semua galeri <ArrowRight class="size-4" />
            </Link>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <AlbumCard
                v-for="album in albums"
                :key="album.slug"
                :album="album"
            />
        </div>
    </section>

    <!-- Categories -->
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="text-center">
                <span
                    class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                    >Kategori</span
                >
                <h2
                    class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                >
                    Jelajahi Berdasarkan Kategori
                </h2>
                <p
                    class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-500"
                >
                    Temukan dokumentasi favoritmu dari berbagai sisi kehidupan
                    sekolah.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
                <Link
                    v-for="category in categories"
                    :key="category.name"
                    :href="categoryHref(category.name)"
                    class="group relative h-44 overflow-hidden rounded-2xl bg-slate-200"
                >
                    <img
                        :src="category.image"
                        :alt="category.name"
                        loading="lazy"
                        class="size-full object-cover transition duration-500 group-hover:scale-110"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#0b1e3a]/90 via-[#0b1e3a]/20 to-transparent"
                    ></div>
                    <div class="absolute inset-x-0 bottom-0 p-4">
                        <h3 class="text-sm font-bold text-white">
                            {{ category.name }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-300">
                            {{ category.count }} album
                        </p>
                    </div>
                </Link>
            </div>
        </div>
    </section>

    <!-- Latest photos -->
    <section class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
        <div
            class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
        >
            <div>
                <span
                    class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                    >Foto Terbaru</span
                >
                <h2
                    class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                >
                    Cerita Terbaru dari Sekolah
                </h2>
            </div>
            <Link
                href="/galeri"
                class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900"
            >
                Semua foto <ArrowRight class="size-4" />
            </Link>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            <Link
                v-for="photo in photos"
                :key="photo.id"
                :href="
                    photo.album_slug ? `/galeri/${photo.album_slug}` : '/galeri'
                "
                class="group relative aspect-square overflow-hidden rounded-xl bg-slate-200"
            >
                <img
                    :src="photo.image_path"
                    :alt="photo.caption || 'Foto kegiatan sekolah'"
                    loading="lazy"
                    class="size-full object-cover transition duration-500 group-hover:scale-110"
                />
                <div
                    class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-[#0b1e3a]/90 via-transparent to-transparent p-3 opacity-0 transition group-hover:opacity-100"
                >
                    <span class="line-clamp-2 text-xs font-semibold text-white">
                        {{ photo.caption || photo.album_title }}
                    </span>
                </div>
            </Link>
        </div>
    </section>

    <!-- About teaser -->
    <section class="bg-white py-20">
        <div
            class="mx-auto grid max-w-7xl items-center gap-12 px-5 lg:grid-cols-2 lg:px-8"
        >
            <div class="relative">
                <img
                    src="/images/school-building.jpg"
                    alt="Gedung SMK TI Dwiguna"
                    class="aspect-[4/3] w-full rounded-3xl object-cover shadow-xl"
                />
                <img
                    src="/images/computer-lab.jpg"
                    alt="Laboratorium komputer"
                    class="absolute -right-4 -bottom-6 hidden aspect-square w-44 rounded-2xl border-4 border-white object-cover shadow-xl sm:block"
                />
            </div>

            <div>
                <span
                    class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                    >Tentang Kami</span
                >
                <h2
                    class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                >
                    SMK TI Dwiguna: Belajar Teknologi, Berkarya untuk Masa Depan
                </h2>
                <p class="mt-5 text-sm leading-7 text-slate-600">
                    Kami membimbing siswa menjadi tenaga teknis yang handal
                    melalui pembelajaran praktis, bimbingan karier, dan
                    pengalaman nyata di laboratorium serta dunia industri.
                </p>

                <ul class="mt-7 space-y-4">
                    <li
                        v-for="feature in features"
                        :key="feature.title"
                        class="flex items-start gap-3"
                    >
                        <span
                            class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700"
                        >
                            <component :is="feature.icon" class="size-4" />
                        </span>
                        <span class="text-sm font-semibold text-slate-700">{{
                            feature.title
                        }}</span>
                    </li>
                </ul>

                <div class="mt-8 flex flex-wrap gap-3">
                    <Link
                        href="/tentang"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#0b1e3a] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123a6b]"
                    >
                        Profil Sekolah <ArrowRight class="size-4" />
                    </Link>
                    <Link
                        href="/kontak"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-blue-400 hover:text-blue-700"
                    >
                        Hubungi Kami
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities strip -->
    <section class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-3">
            <div
                class="rounded-3xl bg-gradient-to-br from-[#0b1e3a] to-[#1d5fa8] p-8 text-white"
            >
                <BookOpen class="size-7 text-amber-400" />
                <h3 class="mt-5 text-2xl font-extrabold">Fasilitas Lengkap</h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">
                    Laboratorium komputer, perpustakaan, ruang praktik, hingga
                    lapangan olahraga mendukung proses belajar siswa.
                </p>
                <Link
                    href="/galeri?kategori=Fasilitas"
                    class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-amber-400"
                >
                    Lihat fasilitas <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="overflow-hidden rounded-3xl">
                <img
                    src="/images/library.jpg"
                    alt="Perpustakaan sekolah"
                    class="size-full object-cover"
                />
            </div>
            <div class="overflow-hidden rounded-3xl">
                <img
                    src="/images/workshop.jpg"
                    alt="Ruang praktik siswa"
                    class="size-full object-cover"
                />
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="mx-auto max-w-7xl px-5 pb-20 lg:px-8">
        <div
            class="relative overflow-hidden rounded-3xl bg-[#0b1e3a] px-8 py-12 text-center sm:px-12"
        >
            <div
                class="absolute -top-24 -left-24 size-64 rounded-full bg-blue-500/20 blur-3xl"
            ></div>
            <div
                class="absolute -right-24 -bottom-24 size-64 rounded-full bg-amber-400/10 blur-3xl"
            ></div>
            <Images class="relative mx-auto size-8 text-amber-400" />
            <h2
                class="relative mt-4 text-3xl font-extrabold text-white sm:text-4xl"
            >
                Ingin Mengetahui Kami Lebih Dekat?
            </h2>
            <p class="relative mx-auto mt-3 max-w-xl text-sm text-slate-300">
                Jelajahi seluruh dokumentasi kegiatan sekolah atau hubungi kami
                untuk informasi pendaftaran.
            </p>
            <div class="relative mt-7 flex flex-wrap justify-center gap-3">
                <Link
                    href="/galeri"
                    class="rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-[#0b1e3a] transition hover:bg-amber-300"
                >
                    Lihat Semua Galeri
                </Link>
                <Link
                    href="/kontak"
                    class="rounded-xl border border-white/25 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/10"
                >
                    Hubungi Sekolah
                </Link>
            </div>
        </div>
    </section>
</template>
