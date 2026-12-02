<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Camera,
    ExternalLink,
    Save,
    Trash2,
    UploadCloud,
} from '@lucide/vue';
import { reactive, ref } from 'vue';

type Photo = {
    id: number;
    image_path: string;
    caption: string | null;
    sort_order: number;
};

const props = defineProps<{
    album: { id: number; title: string; slug: string; cover_image: string };
    photos: Photo[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Kelola Galeri', href: '/admin/galeri' },
            { title: 'Kelola Foto', href: '/admin/galeri/create' },
        ],
    },
});

const uploadForm = useForm({
    photos: [] as File[],
    captions: [] as string[],
});

const captions = reactive<Record<number, string>>(
    Object.fromEntries(
        props.photos.map((photo) => [photo.id, photo.caption ?? '']),
    ),
);
const saving = ref<number | null>(null);
const deleting = ref<Photo | null>(null);

const onFilesSelected = (event: Event) => {
    const files = Array.from((event.target as HTMLInputElement).files ?? []);
    uploadForm.photos = files;
    uploadForm.captions = files.map(
        (_, index) => uploadForm.captions[index] ?? '',
    );
};

const submitUpload = () => {
    uploadForm.post(`/admin/galeri/${props.album.slug}/fotos`, {
        preserveScroll: true,
        onSuccess: () => {
            uploadForm.reset();
            const input = document.getElementById(
                'photos',
            ) as HTMLInputElement | null;
            if (input) input.value = '';
        },
    });
};

const saveCaption = (photo: Photo) => {
    saving.value = photo.id;
    router.patch(
        `/admin/galeri/${props.album.slug}/fotos/${photo.id}`,
        { caption: captions[photo.id] },
        {
            preserveScroll: true,
            onFinish: () => (saving.value = null),
        },
    );
};

const confirmDelete = () => {
    if (!deleting.value) return;
    const id = deleting.value.id;
    deleting.value = null;
    router.delete(`/admin/galeri/${props.album.slug}/fotos/${id}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Foto - ${album.title}`" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div class="flex items-center gap-4">
                <Link
                    href="/admin/galeri"
                    class="rounded-lg border border-border p-2 hover:bg-accent"
                >
                    <ArrowLeft class="size-4" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">
                        Kelola Foto
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Album: <strong>{{ album.title }}</strong> ·
                        {{ photos.length }} foto
                    </p>
                </div>
            </div>
            <a
                :href="`/galeri/${album.slug}`"
                target="_blank"
                class="inline-flex items-center gap-2 rounded-lg border border-border px-4 py-2 text-sm font-semibold hover:bg-accent"
            >
                Lihat di website
                <ExternalLink class="size-4" />
            </a>
        </div>

        <div class="rounded-xl border border-border bg-card p-5">
            <div class="flex items-center gap-2">
                <UploadCloud class="size-5 text-primary" />
                <h2 class="text-base font-semibold">Unggah Foto Baru</h2>
            </div>
            <p class="mt-1 text-sm text-muted-foreground">
                Pilih beberapa foto sekaligus, lalu beri keterangan pada
                masing-masing foto.
            </p>

            <form class="mt-4 space-y-4" @submit.prevent="submitUpload">
                <label
                    class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border border-dashed border-border bg-muted/30 px-4 py-8 text-center transition hover:border-primary"
                >
                    <Camera class="size-7 text-muted-foreground" />
                    <span class="text-sm font-semibold">
                        {{
                            uploadForm.photos.length
                                ? `${uploadForm.photos.length} foto dipilih`
                                : 'Klik untuk memilih foto'
                        }}
                    </span>
                    <span class="text-xs text-muted-foreground"
                        >JPG, PNG, atau WebP · maksimal 5 MB per foto</span
                    >
                    <input
                        id="photos"
                        type="file"
                        accept="image/*"
                        multiple
                        class="hidden"
                        @change="onFilesSelected"
                    />
                </label>

                <div v-if="uploadForm.photos.length" class="space-y-2">
                    <div
                        v-for="(file, index) in uploadForm.photos"
                        :key="index"
                        class="flex items-center gap-3"
                    >
                        <span
                            class="w-32 shrink-0 truncate text-xs text-muted-foreground"
                            >{{ file.name }}</span
                        >
                        <input
                            v-model="uploadForm.captions[index]"
                            type="text"
                            placeholder="Keterangan foto (opsional)"
                            class="flex-1 rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                        />
                    </div>
                </div>
                <p
                    v-if="uploadForm.errors.photos"
                    class="text-xs text-destructive"
                >
                    {{ uploadForm.errors.photos }}
                </p>

                <button
                    type="submit"
                    :disabled="
                        uploadForm.processing || !uploadForm.photos.length
                    "
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    <UploadCloud class="size-4" />
                    {{
                        uploadForm.processing ? 'Mengunggah...' : 'Unggah Foto'
                    }}
                </button>
            </form>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div
                v-for="photo in photos"
                :key="photo.id"
                class="overflow-hidden rounded-xl border border-border bg-card"
            >
                <img
                    :src="photo.image_path"
                    :alt="photo.caption || 'Foto album'"
                    class="aspect-[4/3] w-full object-cover"
                />
                <div class="space-y-3 p-4">
                    <input
                        v-model="captions[photo.id]"
                        type="text"
                        placeholder="Keterangan foto"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                    />
                    <div class="flex justify-between gap-2">
                        <button
                            type="button"
                            :disabled="saving === photo.id"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-1.5 text-xs font-semibold hover:bg-accent disabled:opacity-50"
                            @click="saveCaption(photo)"
                        >
                            <Save class="size-3.5" />
                            Simpan
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-destructive hover:bg-destructive/10"
                            @click="deleting = photo"
                        >
                            <Trash2 class="size-3.5" />
                            Hapus
                        </button>
                    </div>
                </div>
            </div>

            <div
                v-if="!photos.length"
                class="rounded-xl border border-dashed border-border py-16 text-center text-sm text-muted-foreground sm:col-span-full"
            >
                Belum ada foto pada album ini. Unggah foto pertama menggunakan
                formulir di atas.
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
                <h2 class="text-lg font-bold">Hapus foto ini?</h2>
                <p class="mt-2 text-sm text-muted-foreground">
                    Foto akan dihapus permanen dari album dan penyimpanan.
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
