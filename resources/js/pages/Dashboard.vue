<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Camera, Check, Images, LayoutGrid } from '@lucide/vue';
import { dashboard } from '@/routes';

type RecentAlbum = {
    id: number;
    title: string;
    slug: string;
    category: string;
    cover_image: string;
    photos_count: number;
    is_published: boolean;
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{
    stats: { albums: number; photos: number; published: number; draft: number };
    recentAlbums: RecentAlbum[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">
                    Ringkasan Galeri
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Kelola dokumentasi kegiatan SMK TI Dwiguna dari sini.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Link
                    href="/"
                    class="inline-flex items-center gap-2 rounded-lg border border-border px-4 py-2 text-sm font-semibold transition hover:bg-accent"
                >
                    Lihat Website
                    <ArrowRight class="size-4" />
                </Link>
                <Link
                    href="/admin/galeri/create"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground transition hover:opacity-90"
                >
                    Tambah Album
                    <ArrowRight class="size-4" />
                </Link>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div
                v-for="item in [
                    {
                        label: 'Total Album',
                        value: props.stats.albums,
                        icon: Images,
                        hint: 'Seluruh album galeri',
                    },
                    {
                        label: 'Total Foto',
                        value: props.stats.photos,
                        icon: Camera,
                        hint: 'Foto yang tersimpan',
                    },
                    {
                        label: 'Album Terbit',
                        value: props.stats.published,
                        icon: Check,
                        hint: 'Tampil di website',
                    },
                    {
                        label: 'Album Draft',
                        value: props.stats.draft,
                        icon: LayoutGrid,
                        hint: 'Belum dipublikasikan',
                    },
                ]"
                :key="item.label"
                class="rounded-xl border border-border bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-muted-foreground">{{
                        item.label
                    }}</span>
                    <component
                        :is="item.icon"
                        class="size-4 text-muted-foreground"
                    />
                </div>
                <div class="mt-3 text-3xl font-bold">{{ item.value }}</div>
                <div class="mt-1 text-xs text-muted-foreground">
                    {{ item.hint }}
                </div>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div
                class="rounded-xl border border-border bg-card p-5 lg:col-span-2"
            >
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold">Album Terbaru</h2>
                    <Link
                        href="/admin/galeri"
                        class="text-sm font-semibold text-primary hover:underline"
                    >
                        Kelola semua
                    </Link>
                </div>
                <div class="mt-4 space-y-3">
                    <Link
                        v-for="album in props.recentAlbums"
                        :key="album.id"
                        :href="`/admin/galeri/${album.slug}/fotos`"
                        class="flex items-center gap-4 rounded-lg border border-border p-3 transition hover:bg-accent"
                    >
                        <img
                            :src="album.cover_image"
                            :alt="album.title"
                            class="size-14 rounded-lg object-cover"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">
                                {{ album.title }}
                            </p>
                            <p class="mt-1 text-xs text-muted-foreground">
                                {{ album.category }} ·
                                {{ album.photos_count }} foto
                            </p>
                        </div>
                        <span
                            class="rounded-full px-2 py-1 text-[11px] font-semibold"
                            :class="
                                album.is_published
                                    ? 'bg-emerald-100 text-emerald-700'
                                    : 'bg-amber-100 text-amber-700'
                            "
                        >
                            {{ album.is_published ? 'Terbit' : 'Draft' }}
                        </span>
                    </Link>
                </div>
            </div>

            <div class="rounded-xl border border-border bg-card p-5">
                <h2 class="text-base font-semibold">Aksi Cepat</h2>
                <div class="mt-4 space-y-2">
                    <Link
                        v-for="action in [
                            {
                                label: 'Tambah Album Baru',
                                href: '/admin/galeri/create',
                                hint: 'Buat dokumentasi kegiatan',
                            },
                            {
                                label: 'Kelola Album',
                                href: '/admin/galeri',
                                hint: 'Edit, terbitkan, atau hapus',
                            },
                            {
                                label: 'Lihat Galeri Publik',
                                href: '/galeri',
                                hint: 'Tampilan untuk pengunjung',
                            },
                        ]"
                        :key="action.href"
                        :href="action.href"
                        class="block rounded-lg border border-border p-3 transition hover:bg-accent"
                    >
                        <p class="text-sm font-semibold">{{ action.label }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ action.hint }}
                        </p>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
