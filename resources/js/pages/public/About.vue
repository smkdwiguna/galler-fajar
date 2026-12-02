<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    Award,
    BookOpen,
    Check,
    Cpu,
    GraduationCap,
    Laptop,
    MapPin,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';

defineOptions({ inheritAttrs: false });

type Major = {
    code: string;
    name: string;
    description: string;
};

type School = {
    name: string;
    description: string;
    address: string;
    maps_url: string;
    founded: number;
    students: number;
    teachers: number;
    alumni: number;
    majors: Major[];
    achievements: { title: string; detail: string; image: string }[];
    achievement_highlight_url: string;
};

const school = computed(() => usePage().props.school as School);
const achievements = computed(() => school.value.achievements ?? []);

const programIcons: Record<string, typeof Award> = {
    MPLB: BookOpen,
    TKRO: Cpu,
    TBSM: Award,
    PPLG: Laptop,
};

const programs = computed(() =>
    (school.value.majors ?? []).map((major) => ({
        ...major,
        icon: programIcons[major.code] ?? GraduationCap,
    })),
);

const instagramPhotos = [
    { src: '/images/instagram/ig-06.jpg', label: 'Lomba Tari Kreasi Daerah' },
    { src: '/images/instagram/ig-09.jpg', label: 'Upacara Hari Pahlawan' },
    { src: '/images/instagram/ig-11.jpg', label: 'Kegiatan GenRe Cipayung' },
    { src: '/images/instagram/ig-12.jpg', label: 'Seminar Kesehatan Mental' },
];

const facilities = [
    { src: '/images/computer-lab.jpg', label: 'Laboratorium Komputer' },
    { src: '/images/library.jpg', label: 'Perpustakaan' },
    { src: '/images/workshop.jpg', label: 'Ruang Praktik' },
    { src: '/images/sports.jpg', label: 'Lapangan Olahraga' },
];
</script>

<template>
    <Head title="Tentang Sekolah" />

    <section class="relative overflow-hidden bg-[#0b1e3a]">
        <img
            src="/images/school-building.jpg"
            alt=""
            class="absolute inset-0 size-full object-cover opacity-30"
        />
        <div
            class="absolute inset-0 bg-gradient-to-r from-[#061225] via-[#061225]/90 to-transparent"
        ></div>
        <div class="relative mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/10 px-4 py-1.5 text-xs font-bold tracking-[0.16em] text-amber-300 uppercase"
            >
                <GraduationCap class="size-3.5" />
                Profil Sekolah
            </span>
            <h1
                class="mt-5 text-4xl font-extrabold tracking-tight text-white sm:text-5xl"
            >
                Tentang {{ school.name }}
            </h1>
            <p
                class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base"
            >
                {{ school.description }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div
                v-for="item in [
                    { value: school.founded, label: 'Tahun Berdiri' },
                    {
                        value: school.students.toLocaleString('id-ID'),
                        label: 'Siswa Aktif',
                    },
                    { value: school.teachers, label: 'Tenaga Pendidik' },
                    {
                        value: school.alumni.toLocaleString('id-ID'),
                        label: 'Alumni',
                    },
                ]"
                :key="item.label"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <div class="text-3xl font-extrabold text-[#0b1e3a]">
                    {{ item.value }}
                </div>
                <div class="mt-2 text-sm font-medium text-slate-500">
                    {{ item.label }}
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-16 lg:py-20">
        <div class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-2 lg:px-8">
            <div>
                <span
                    class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                    >Visi & Misi</span
                >
                <h2
                    class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                >
                    Arah Kami ke Depan
                </h2>
                <p class="mt-6 text-sm leading-7 text-slate-600">
                    Menjadi sekolah kejuruan teknologi informasi yang unggul,
                    berdaya saing, dan berakhlak mulia di tingkat nasional.
                </p>
                <ul class="mt-6 space-y-4">
                    <li
                        v-for="item in [
                            'Menyelenggarakan pembelajaran yang relevan dengan kebutuhan industri.',
                            'Membentuk siswa yang kreatif, disiplin, dan bertanggung jawab.',
                            'Mengembangkan kemitraan dengan dunia usaha dan dunia industri.',
                            'Mendorong prestasi akademik maupun non-akademik siswa.',
                        ]"
                        :key="item"
                        class="flex gap-3 text-sm text-slate-600"
                    >
                        <Check class="mt-0.5 size-4 shrink-0 text-amber-500" />
                        <span>{{ item }}</span>
                    </li>
                </ul>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-[#0b1e3a] p-6 text-white">
                    <BookOpen class="size-6 text-amber-400" />
                    <h3 class="mt-4 text-lg font-bold">Belajar Praktis</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Materi diajarkan langsung melalui proyek dan praktik di
                        laboratorium.
                    </p>
                </div>
                <div class="rounded-2xl bg-blue-50 p-6">
                    <Users class="size-6 text-blue-700" />
                    <h3 class="mt-4 text-lg font-bold text-[#0b1e3a]">
                        Bimbingan Karier
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pendampingan minat, bakat, dan persiapan masuk dunia
                        kerja.
                    </p>
                </div>
                <div class="rounded-2xl bg-amber-50 p-6 sm:col-span-2">
                    <MapPin class="size-6 text-amber-600" />
                    <h3 class="mt-4 text-lg font-bold text-[#0b1e3a]">
                        Lokasi Sekolah
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ school.address }}
                    </p>
                    <a
                        :href="school.maps_url"
                        target="_blank"
                        rel="noopener"
                        class="mt-3 inline-flex items-center gap-1.5 text-sm font-bold text-blue-700 hover:underline"
                    >
                        Buka di Google Maps <ArrowRight class="size-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
        <div class="text-center">
            <span
                class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                >Program Keahlian</span
            >
            <h2
                class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
            >
                Pilih Jalur Minatmu
            </h2>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div
                v-for="program in programs"
                :key="program.name"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700"
                >
                    <component :is="program.icon" class="size-5" />
                </span>
                <span
                    class="mt-4 inline-flex rounded-md bg-amber-100 px-2 py-0.5 text-xs font-extrabold tracking-wide text-amber-700"
                >
                    {{ program.code }}
                </span>
                <h3 class="mt-2 text-base font-bold text-[#0b1e3a]">
                    {{ program.name }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    {{ program.description }}
                </p>
            </div>
        </div>
    </section>

    <section class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div
                class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
            >
                <div>
                    <span
                        class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                        >Prestasi</span
                    >
                    <h2
                        class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                    >
                        Karya & Prestasi Dwiguna
                    </h2>
                    <p class="mt-3 text-sm text-slate-500">
                        Dirangkum dari unggahan resmi sekolah.
                    </p>
                </div>
                <a
                    :href="school.achievement_highlight_url"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:underline"
                >
                    Lihat highlight ACHIEVEMENT <ArrowRight class="size-4" />
                </a>
            </div>
            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <article
                    v-for="item in achievements"
                    :key="item.title"
                    class="flex gap-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5"
                >
                    <img
                        :src="item.image"
                        :alt="item.title"
                        class="size-24 shrink-0 rounded-xl object-cover sm:size-28"
                    />
                    <div>
                        <span
                            class="inline-flex items-center gap-1.5 text-xs font-bold tracking-wide text-amber-600 uppercase"
                        >
                            <Award class="size-3.5" /> Prestasi Sekolah
                        </span>
                        <h3
                            class="mt-1.5 text-base font-bold text-[#0b1e3a] sm:text-lg"
                        >
                            {{ item.title }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            {{ item.detail }}
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div
                class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
            >
                <div>
                    <span
                        class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                        >Dokumentasi</span
                    >
                    <h2
                        class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                    >
                        Foto Kegiatan Sekolah
                    </h2>
                    <p class="mt-3 text-sm text-slate-500">
                        Dokumentasi terkini kegiatan sekolah.
                    </p>
                </div>
                <Link
                    href="/galeri/dokumentasi-kegiatan-2026"
                    class="inline-flex items-center gap-2 text-sm font-bold text-blue-700"
                >
                    Lihat semua foto <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
                <a
                    v-for="item in instagramPhotos"
                    :key="item.src"
                    href="/galeri/dokumentasi-kegiatan-2026"
                    class="group relative overflow-hidden rounded-2xl"
                >
                    <img
                        :src="item.src"
                        :alt="item.label"
                        class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-3 pt-8"
                    >
                        <p class="text-xs font-bold text-white sm:text-sm">
                            {{ item.label }}
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div
                class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
            >
                <div>
                    <span
                        class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                        >Fasilitas</span
                    >
                    <h2
                        class="mt-2 text-3xl font-extrabold tracking-tight text-[#0b1e3a] sm:text-4xl"
                    >
                        Tempat Siswa Berkembang
                    </h2>
                </div>
                <Link
                    href="/galeri?kategori=Fasilitas"
                    class="inline-flex items-center gap-2 text-sm font-bold text-blue-700"
                >
                    Lihat di galeri <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="item in facilities"
                    :key="item.label"
                    class="group relative overflow-hidden rounded-2xl"
                >
                    <img
                        :src="item.src"
                        :alt="item.label"
                        class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-4 pt-10"
                    >
                        <p class="text-sm font-bold text-white">
                            {{ item.label }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
        <div
            class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-gradient-to-br from-[#0b1e3a] to-[#1d5fa8] p-8 text-white sm:flex-row sm:items-center sm:p-12"
        >
            <div>
                <h2 class="text-2xl font-extrabold sm:text-3xl">
                    Tertarik Bergabung dengan Kami?
                </h2>
                <p class="mt-2 text-sm text-slate-300">
                    Hubungi sekolah untuk informasi pendaftaran dan kunjungan.
                </p>
            </div>
            <Link
                href="/kontak"
                class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-[#0b1e3a] hover:bg-amber-300"
            >
                Hubungi Sekolah <ArrowRight class="size-4" />
            </Link>
        </div>
    </section>
</template>
