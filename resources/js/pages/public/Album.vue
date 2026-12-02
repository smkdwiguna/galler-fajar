<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    CalendarDays,
    Camera,
    ChevronLeft,
    ChevronRight,
    Heart,
    MessageCircle,
    Send,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import AlbumCard from '@/components/gallery/AlbumCard.vue';

defineOptions({ inheritAttrs: false });

type PhotoComment = {
    id: number;
    name: string;
    body: string;
    created_at: string | null;
};

type Photo = {
    id: number;
    image_path: string;
    caption: string | null;
    likes_count: number;
    liked_by_visitor: boolean;
    comments_count: number;
    comments: PhotoComment[];
};
type Album = {
    id: number;
    title: string;
    slug: string;
    category: string;
    description: string | null;
    cover_image: string;
    event_date: string | null;
    photos_count: number;
    photos: Photo[];
};

const props = defineProps<{ album: Album; related: Omit<Album, 'photos'>[] }>();

const page = usePage();

const activeIndex = ref<number | null>(null);
const current = computed(() =>
    activeIndex.value === null ? null : props.album.photos[activeIndex.value],
);

const commentErrors = computed(
    () => (page.props.errors ?? {}) as { name?: string; body?: string },
);
const commentBody = ref('');
const commentName = ref('');
const submittingComment = ref(false);
const likingId = ref<number | null>(null);

const toggleLike = (photo: Photo) => {
    if (likingId.value === photo.id) return;
    likingId.value = photo.id;
    router.post(
        `/galeri/foto/${photo.id}/suka`,
        {},
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => (likingId.value = null),
        },
    );
};

const submitComment = () => {
    if (!current.value || submittingComment.value) return;
    if (commentBody.value.trim().length < 2) return;

    submittingComment.value = true;
    router.post(
        `/galeri/foto/${current.value.id}/komentar`,
        {
            name: commentName.value.trim() || null,
            body: commentBody.value.trim(),
        },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => (commentBody.value = ''),
            onFinish: () => (submittingComment.value = false),
        },
    );
};

const open = (index: number) => {
    activeIndex.value = index;
    document.body.style.overflow = 'hidden';
};

watch(activeIndex, () => {
    commentBody.value = '';
});

const close = () => {
    activeIndex.value = null;
    document.body.style.overflow = '';
};

const step = (direction: number) => {
    if (activeIndex.value === null || !props.album.photos.length) return;
    const total = props.album.photos.length;
    activeIndex.value = (activeIndex.value + direction + total) % total;
};

const onKeydown = (event: KeyboardEvent) => {
    if (activeIndex.value === null) return;
    if (event.key === 'Escape') close();
    if (event.key === 'ArrowRight') step(1);
    if (event.key === 'ArrowLeft') step(-1);
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <Head :title="album.title" />

    <!-- Cover -->
    <section class="relative overflow-hidden bg-[#0b1e3a]">
        <img
            :src="album.cover_image"
            :alt="album.title"
            class="absolute inset-0 size-full object-cover opacity-40"
        />
        <div
            class="absolute inset-0 bg-gradient-to-t from-[#061225] via-[#061225]/75 to-[#061225]/40"
        ></div>
        <div class="relative mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
            <Link
                href="/galeri"
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-300 hover:text-white"
            >
                <ArrowLeft class="size-4" /> Kembali ke galeri
            </Link>
            <span
                class="mt-8 inline-block rounded-full bg-amber-400 px-3 py-1 text-[11px] font-bold tracking-wider text-[#0b1e3a] uppercase"
            >
                {{ album.category }}
            </span>
            <h1
                class="mt-4 max-w-3xl text-3xl leading-tight font-extrabold text-white sm:text-5xl"
            >
                {{ album.title }}
            </h1>
            <p
                v-if="album.description"
                class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base"
            >
                {{ album.description }}
            </p>
            <div class="mt-6 flex flex-wrap gap-5 text-sm text-slate-300">
                <span class="flex items-center gap-2"
                    ><Camera class="size-4 text-amber-400" />
                    {{ album.photos_count }} foto</span
                >
                <span v-if="album.event_date" class="flex items-center gap-2">
                    <CalendarDays class="size-4 text-amber-400" />
                    {{ album.event_date }}
                </span>
            </div>
        </div>
    </section>

    <!-- Photos -->
    <section class="mx-auto max-w-7xl px-5 py-14 lg:px-8 lg:py-20">
        <div class="flex items-end justify-between">
            <div>
                <span
                    class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                    >Koleksi Foto</span
                >
                <h2
                    class="mt-2 text-2xl font-extrabold text-[#0b1e3a] sm:text-3xl"
                >
                    Galeri Album
                </h2>
            </div>
            <p class="hidden text-sm text-slate-500 sm:block">
                Klik foto untuk melihat lebih besar
            </p>
        </div>

        <div
            v-if="album.photos.length"
            class="mt-8 columns-1 gap-4 sm:columns-2 lg:columns-3"
        >
            <div
                v-for="(photo, index) in album.photos"
                :key="photo.id"
                role="button"
                tabindex="0"
                class="group relative mb-4 block w-full cursor-pointer break-inside-avoid overflow-hidden rounded-2xl bg-slate-200 text-left shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                @click="open(index)"
                @keydown.enter.prevent="open(index)"
                @keydown.space.prevent="open(index)"
            >
                <img
                    :src="photo.image_path"
                    :alt="photo.caption || 'Foto kegiatan'"
                    loading="lazy"
                    class="w-full object-cover transition duration-500 group-hover:scale-105"
                />
                <button
                    type="button"
                    class="absolute top-3 right-3 z-10 flex items-center gap-1 rounded-full bg-black/50 px-2.5 py-1.5 text-xs font-bold text-white backdrop-blur transition hover:bg-black/70"
                    :aria-pressed="photo.liked_by_visitor"
                    :aria-label="
                        photo.liked_by_visitor ? 'Batal suka' : 'Suka foto'
                    "
                    @click.stop="toggleLike(photo)"
                >
                    <Heart
                        class="size-4"
                        :class="
                            photo.liked_by_visitor
                                ? 'fill-red-500 text-red-500'
                                : ''
                        "
                    />
                    {{ photo.likes_count }}
                </button>
                <div
                    class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-4 pt-10 opacity-0 transition group-hover:opacity-100"
                >
                    <p class="text-xs font-semibold text-white">
                        {{ photo.caption || 'Dokumentasi kegiatan' }}
                    </p>
                    <div
                        class="mt-2 flex items-center gap-3 text-[11px] font-semibold text-white/90"
                    >
                        <span class="flex items-center gap-1">
                            <Heart class="size-3.5" />
                            {{ photo.likes_count }} suka
                        </span>
                        <span class="flex items-center gap-1">
                            <MessageCircle class="size-3.5" />
                            {{ photo.comments_count }} komentar
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div
            v-else
            class="mt-8 rounded-2xl border border-dashed border-slate-300 py-16 text-center text-sm text-slate-500"
        >
            Belum ada foto dalam album ini.
        </div>
    </section>

    <!-- Related -->
    <section v-if="related.length" class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="flex items-end justify-between">
                <div>
                    <span
                        class="text-xs font-bold tracking-[0.2em] text-amber-600 uppercase"
                        >Album Lainnya</span
                    >
                    <h2
                        class="mt-2 text-2xl font-extrabold text-[#0b1e3a] sm:text-3xl"
                    >
                        Kategori {{ album.category }}
                    </h2>
                </div>
                <Link
                    href="/galeri"
                    class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900"
                >
                    Semua album <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <AlbumCard
                    v-for="item in related"
                    :key="item.slug"
                    :album="item"
                />
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <Teleport to="body">
        <div
            v-if="current"
            class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-black/95 p-4"
            @click.self="close"
        >
            <div
                class="flex w-full max-w-6xl items-center justify-between text-white"
            >
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold">
                        {{ current.caption || album.title }}
                    </p>
                    <p class="text-xs text-slate-400">
                        {{ activeIndex! + 1 }} / {{ album.photos.length }}
                    </p>
                </div>
                <button
                    type="button"
                    class="rounded-full p-2 text-slate-300 hover:bg-white/10 hover:text-white"
                    aria-label="Tutup"
                    @click="close"
                >
                    <X class="size-6" />
                </button>
            </div>

            <div
                class="mt-4 flex w-full max-w-6xl flex-1 items-center justify-center gap-2 overflow-y-auto sm:gap-3"
            >
                <button
                    type="button"
                    class="shrink-0 self-center rounded-full border border-white/20 p-2.5 text-white transition hover:bg-white/10"
                    aria-label="Foto sebelumnya"
                    @click="step(-1)"
                >
                    <ChevronLeft class="size-6" />
                </button>

                <div
                    class="flex min-w-0 flex-1 flex-col gap-4 lg:flex-row lg:items-stretch"
                >
                    <div
                        class="flex min-h-0 flex-1 items-center justify-center"
                    >
                        <img
                            :src="current.image_path"
                            :alt="current.caption || ''"
                            class="max-h-[45vh] max-w-full rounded-lg object-contain shadow-2xl sm:max-h-[55vh] lg:max-h-[76vh]"
                        />
                    </div>

                    <aside
                        class="flex w-full shrink-0 flex-col overflow-hidden rounded-2xl border border-white/10 bg-white/5 lg:w-80"
                    >
                        <div
                            class="flex items-center justify-between gap-3 border-b border-white/10 p-4"
                        >
                            <p
                                class="flex items-center gap-1.5 text-sm font-bold text-white"
                            >
                                <MessageCircle
                                    class="size-4 text-amber-400"
                                />
                                {{ current.comments_count }} Komentar
                            </p>
                            <button
                                type="button"
                                :disabled="likingId === current.id"
                                class="inline-flex items-center gap-2 rounded-full px-3.5 py-2 text-sm font-bold transition disabled:opacity-60"
                                :class="
                                    current.liked_by_visitor
                                        ? 'bg-red-500 text-white hover:bg-red-600'
                                        : 'bg-white/10 text-white hover:bg-white/20'
                                "
                                :aria-pressed="current.liked_by_visitor"
                                @click="toggleLike(current)"
                            >
                                <Heart
                                    class="size-4"
                                    :class="
                                        current.liked_by_visitor
                                            ? 'fill-current'
                                            : ''
                                    "
                                />
                                {{ current.likes_count }}
                            </button>
                        </div>

                        <div
                            class="min-h-16 flex-1 space-y-3 overflow-y-auto px-4 py-3 lg:max-h-[45vh]"
                        >
                            <p
                                v-if="!current.comments.length"
                                class="text-xs text-slate-400"
                            >
                                Belum ada komentar. Jadilah yang pertama!
                            </p>
                            <div
                                v-for="comment in current.comments"
                                :key="comment.id"
                                class="rounded-xl bg-white/10 p-3"
                            >
                                <div
                                    class="flex items-center justify-between gap-2"
                                >
                                    <p
                                        class="truncate text-xs font-bold text-white"
                                    >
                                        {{ comment.name }}
                                    </p>
                                    <p
                                        class="shrink-0 text-[10px] text-slate-400"
                                    >
                                        {{ comment.created_at }}
                                    </p>
                                </div>
                                <p
                                    class="mt-1 text-sm leading-relaxed break-words text-slate-200"
                                >
                                    {{ comment.body }}
                                </p>
                            </div>
                        </div>

                        <p
                            v-if="
                                current.comments_count > current.comments.length
                            "
                            class="px-4 pb-2 text-[11px] text-slate-400"
                        >
                            Menampilkan {{ current.comments.length }} dari
                            {{ current.comments_count }} komentar terbaru.
                        </p>

                        <form
                            class="border-t border-white/10 p-4"
                            @submit.prevent="submitComment"
                        >
                            <input
                                v-model="commentName"
                                type="text"
                                maxlength="60"
                                placeholder="Nama (opsional)"
                                class="w-full rounded-lg border border-white/15 bg-white/10 px-3 py-2 text-sm text-white placeholder:text-slate-400 focus:border-amber-400 focus:outline-none"
                            />
                            <p
                                v-if="commentErrors.name"
                                class="mt-1 text-[11px] text-red-400"
                            >
                                {{ commentErrors.name }}
                            </p>
                            <textarea
                                v-model="commentBody"
                                rows="2"
                                required
                                minlength="2"
                                maxlength="1000"
                                placeholder="Tulis komentar..."
                                class="mt-2 w-full resize-none rounded-lg border border-white/15 bg-white/10 px-3 py-2 text-sm text-white placeholder:text-slate-400 focus:border-amber-400 focus:outline-none"
                            ></textarea>
                            <p
                                v-if="commentErrors.body"
                                class="mt-1 text-[11px] text-red-400"
                            >
                                {{ commentErrors.body }}
                            </p>
                            <button
                                type="submit"
                                :disabled="
                                    submittingComment ||
                                    commentBody.trim().length < 2
                                "
                                class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-amber-400 px-4 py-2 text-sm font-bold text-[#0b1e3a] transition hover:bg-amber-300 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <Send class="size-4" />
                                {{
                                    submittingComment
                                        ? 'Mengirim...'
                                        : 'Kirim Komentar'
                                }}
                            </button>
                        </form>
                    </aside>
                </div>

                <button
                    type="button"
                    class="shrink-0 self-center rounded-full border border-white/20 p-2.5 text-white transition hover:bg-white/10"
                    aria-label="Foto berikutnya"
                    @click="step(1)"
                >
                    <ChevronRight class="size-6" />
                </button>
            </div>
        </div>
    </Teleport>
</template>
