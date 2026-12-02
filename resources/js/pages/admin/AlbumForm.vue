<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Image as ImageIcon, Save, UploadCloud } from '@lucide/vue';
import { computed, ref, watch } from 'vue';

type Album = {
    id: number;
    title: string;
    slug: string;
    category: string;
    description: string | null;
    cover_image: string;
    event_date: string | null;
    is_published: boolean;
    sort_order: number;
};

const props = defineProps<{
    album: Album | null;
    categories: string[];
    presetCovers: Record<string, string>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Kelola Galeri', href: '/admin/galeri' },
            { title: 'Form Album', href: '/admin/galeri/create' },
        ],
    },
});

const isEdit = computed(() => Boolean(props.album));
const slugTouched = ref(isEdit.value);

const form = useForm({
    title: props.album?.title ?? '',
    slug: props.album?.slug ?? '',
    category: props.album?.category ?? props.categories[0] ?? '',
    description: props.album?.description ?? '',
    cover_image: props.album?.cover_image ?? '/images/hero-students.jpg',
    cover_upload: null as File | null,
    event_date: props.album?.event_date ?? '',
    is_published: props.album?.is_published ?? true,
    sort_order: props.album?.sort_order ?? 0,
});

const slugify = (value: string) =>
    value
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

watch(
    () => form.title,
    (value) => {
        if (!slugTouched.value) form.slug = slugify(value);
    },
);

const preview = computed(() =>
    form.cover_upload
        ? URL.createObjectURL(form.cover_upload)
        : form.cover_image,
);

const submit = () => {
    if (isEdit.value && props.album) {
        form.put(`/admin/galeri/${props.album.slug}`, { preserveScroll: true });
        return;
    }

    form.post('/admin/galeri', { preserveScroll: true });
};
</script>

<template>
    <Head :title="isEdit ? 'Edit Album' : 'Tambah Album'" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex items-center gap-4">
            <Link
                href="/admin/galeri"
                class="rounded-lg border border-border p-2 hover:bg-accent"
            >
                <ArrowLeft class="size-4" />
            </Link>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">
                    {{ isEdit ? 'Edit Album' : 'Tambah Album Baru' }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Isi detail album agar pengunjung mudah mengenali kegiatan
                    ini.
                </p>
            </div>
        </div>

        <form class="grid gap-6 lg:grid-cols-3" @submit.prevent="submit">
            <div
                class="space-y-5 rounded-xl border border-border bg-card p-5 lg:col-span-2"
            >
                <div>
                    <label for="title" class="block text-sm font-semibold"
                        >Judul Album</label
                    >
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        required
                        maxlength="150"
                        placeholder="Contoh: Wisuda Siswa Kelas XII"
                        class="mt-2 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                    />
                    <p
                        v-if="form.errors.title"
                        class="mt-1 text-xs text-destructive"
                    >
                        {{ form.errors.title }}
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="slug" class="block text-sm font-semibold"
                            >Slug URL</label
                        >
                        <input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            required
                            pattern="[a-z0-9-]+"
                            class="mt-2 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                            @input="slugTouched = true"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Digunakan pada alamat galeri.
                        </p>
                        <p
                            v-if="form.errors.slug"
                            class="mt-1 text-xs text-destructive"
                        >
                            {{ form.errors.slug }}
                        </p>
                    </div>
                    <div>
                        <label
                            for="category"
                            class="block text-sm font-semibold"
                            >Kategori</label
                        >
                        <select
                            id="category"
                            v-model="form.category"
                            class="mt-2 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                        >
                            <option
                                v-for="category in categories"
                                :key="category"
                                :value="category"
                            >
                                {{ category }}
                            </option>
                        </select>
                        <p
                            v-if="form.errors.category"
                            class="mt-1 text-xs text-destructive"
                        >
                            {{ form.errors.category }}
                        </p>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold"
                        >Deskripsi</label
                    >
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="4"
                        maxlength="1000"
                        placeholder="Ceritakan singkat tentang kegiatan ini..."
                        class="mt-2 w-full resize-none rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                    ></textarea>
                    <p
                        v-if="form.errors.description"
                        class="mt-1 text-xs text-destructive"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label
                            for="event_date"
                            class="block text-sm font-semibold"
                            >Tanggal Kegiatan</label
                        >
                        <input
                            id="event_date"
                            v-model="form.event_date"
                            type="date"
                            class="mt-2 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                        />
                        <p
                            v-if="form.errors.event_date"
                            class="mt-1 text-xs text-destructive"
                        >
                            {{ form.errors.event_date }}
                        </p>
                    </div>
                    <div>
                        <label
                            for="sort_order"
                            class="block text-sm font-semibold"
                            >Urutan Tampil</label
                        >
                        <input
                            id="sort_order"
                            v-model.number="form.sort_order"
                            type="number"
                            min="0"
                            max="9999"
                            class="mt-2 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring/30"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Angka kecil tampil lebih awal.
                        </p>
                    </div>
                </div>

                <label
                    class="flex items-center gap-3 rounded-lg border border-border p-3"
                >
                    <input
                        v-model="form.is_published"
                        type="checkbox"
                        class="size-4 accent-blue-600"
                    />
                    <span>
                        <span class="block text-sm font-semibold"
                            >Publikasikan album</span
                        >
                        <span class="block text-xs text-muted-foreground"
                            >Album tampil pada galeri publik.</span
                        >
                    </span>
                </label>
            </div>

            <div class="space-y-5">
                <div class="rounded-xl border border-border bg-card p-5">
                    <h2 class="text-sm font-bold">Sampul Album</h2>
                    <img
                        :src="preview"
                        alt="Pratinjau sampul"
                        class="mt-3 aspect-video w-full rounded-lg object-cover"
                    />

                    <label
                        for="preset_cover"
                        class="mt-4 block text-xs font-semibold text-muted-foreground"
                    >
                        Pilih dari sampul tersedia
                    </label>
                    <select
                        id="preset_cover"
                        v-model="form.cover_image"
                        class="mt-1.5 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none"
                        @change="form.cover_upload = null"
                    >
                        <option
                            v-for="(label, path) in presetCovers"
                            :key="path"
                            :value="path"
                        >
                            {{ label }}
                        </option>
                        <option
                            v-if="album && !presetCovers[album.cover_image]"
                            :value="album.cover_image"
                        >
                            Sampul saat ini
                        </option>
                    </select>
                    <p
                        v-if="form.errors.cover_image"
                        class="mt-1 text-xs text-destructive"
                    >
                        {{ form.errors.cover_image }}
                    </p>

                    <label
                        class="mt-4 flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-dashed border-border px-3 py-3 text-sm font-semibold text-muted-foreground transition hover:border-primary hover:text-foreground"
                    >
                        <UploadCloud class="size-4" />
                        Unggah sampul sendiri
                        <input
                            type="file"
                            accept="image/*"
                            class="hidden"
                            @change="
                                form.cover_upload =
                                    ($event.target as HTMLInputElement)
                                        .files?.[0] ?? null
                            "
                        />
                    </label>
                    <p
                        v-if="form.errors.cover_upload"
                        class="mt-1 text-xs text-destructive"
                    >
                        {{ form.errors.cover_upload }}
                    </p>
                </div>

                <div class="flex flex-col gap-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground hover:opacity-90 disabled:opacity-60"
                    >
                        <Save class="size-4" />
                        {{
                            form.processing
                                ? 'Menyimpan...'
                                : isEdit
                                  ? 'Simpan Perubahan'
                                  : 'Buat Album'
                        }}
                    </button>
                    <Link
                        href="/admin/galeri"
                        class="rounded-lg border border-border px-4 py-2.5 text-center text-sm font-semibold hover:bg-accent"
                    >
                        Batal
                    </Link>
                </div>

                <p class="flex items-start gap-2 text-xs text-muted-foreground">
                    <ImageIcon class="mt-0.5 size-3.5 shrink-0" />
                    Ukuran sampul maksimal 5 MB. Format JPG, PNG, atau WebP
                    disarankan.
                </p>
            </div>
        </form>
    </div>
</template>
