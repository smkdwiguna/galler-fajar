<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Camera, ExternalLink, Pencil, Plus, Trash2 } from '@lucide/vue';
import { ref } from 'vue';

type Album = {
    id: number;
    title: string;
    slug: string;
    category: string;
    cover_image: string;
    event_date: string | null;
    is_published: boolean;
    sort_order: number;
    photos_count: number;
    public_url: string;
};

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Kelola Galeri', href: '/admin/galeri' },
        ],
    },
});

defineProps<{ albums: Album[] }>();

const deleting = ref<Album | null>(null);

const confirmDelete = () => {
    if (!deleting.value) return;
    const slug = deleting.value.slug;
    deleting.value = null;
    router.delete(`/admin/galeri/${slug}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Kelola Galeri" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Kelola Galeri</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Tambah, edit, dan atur album foto kegiatan sekolah.
                </p>
            </div>
            <Link
                href="/admin/galeri/create"
                class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:opacity-90"
            >
                <Plus class="size-4" />
                Tambah Album
            </Link>
        </div>

        <div class="overflow-hidden rounded-xl border border-border bg-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead
                        class="border-b border-border bg-muted/50 text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3">Album</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Foto</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr
                            v-for="album in albums"
                            :key="album.id"
                            class="hover:bg-muted/40"
                        >
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img
                                        :src="album.cover_image"
                                        :alt="album.title"
                                        class="size-12 rounded-lg object-cover"
                                    />
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold">
                                            {{ album.title }}
                                        </p>
                                        <p
                                            class="text-xs text-muted-foreground"
                                        >
                                            {{
                                                album.event_date ||
                                                'Tanpa tanggal'
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-muted-foreground">
                                {{ album.category }}
                            </td>
                            <td class="px-5 py-3">
                                <span
                                    class="inline-flex items-center gap-1 text-muted-foreground"
                                >
                                    <Camera class="size-3.5" />
                                    {{ album.photos_count }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <span
                                    class="rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                    :class="
                                        album.is_published
                                            ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'
                                            : 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300'
                                    "
                                >
                                    {{
                                        album.is_published ? 'Terbit' : 'Draft'
                                    }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-1">
                                    <Link
                                        :href="`/admin/galeri/${album.slug}/fotos`"
                                        class="rounded-lg p-2 text-muted-foreground transition hover:bg-accent hover:text-foreground"
                                        title="Kelola foto"
                                    >
                                        <Camera class="size-4" />
                                    </Link>
                                    <a
                                        :href="album.public_url"
                                        target="_blank"
                                        class="rounded-lg p-2 text-muted-foreground transition hover:bg-accent hover:text-foreground"
                                        title="Lihat di website"
                                    >
                                        <ExternalLink class="size-4" />
                                    </a>
                                    <Link
                                        :href="`/admin/galeri/${album.slug}/edit`"
                                        class="rounded-lg p-2 text-muted-foreground transition hover:bg-accent hover:text-foreground"
                                        title="Edit album"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                    <button
                                        type="button"
                                        class="rounded-lg p-2 text-muted-foreground transition hover:bg-destructive/10 hover:text-destructive"
                                        title="Hapus album"
                                        @click="deleting = album"
                                    >
                                        <Trash2 class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!albums.length">
                            <td
                                colspan="5"
                                class="px-5 py-12 text-center text-muted-foreground"
                            >
                                Belum ada album. Klik “Tambah Album” untuk
                                membuat album pertama.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <Teleport to="body">
        <div
            v-if="deleting"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @click.self="deleting = null"
        >
            <div
                class="w-full max-w-md rounded-2xl border border-border bg-card p-6 shadow-xl"
            >
                <h2 class="text-lg font-bold">Hapus album ini?</h2>
                <p class="mt-2 text-sm text-muted-foreground">
                    Album <strong>{{ deleting.title }}</strong> beserta seluruh
                    fotonya akan dihapus permanen.
                </p>
                <div class="mt-6 flex justify-end gap-2">
                    <button
                        type="button"
                        class="rounded-lg border border-border px-4 py-2 text-sm font-semibold"
                        @click="deleting = null"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        class="rounded-lg bg-destructive px-4 py-2 text-sm font-semibold text-white"
                        @click="confirmDelete"
                    >
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>
