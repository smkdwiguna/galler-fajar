<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    ChevronLeft,
    ChevronRight,
    MoveHorizontal,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

type Photo = {
    id: number;
    image_path: string;
    caption: string | null;
};

const props = withDefaults(
    defineProps<{
        photos: Photo[];
        title?: string;
        eyebrow?: string;
        link?: string | null;
        linkLabel?: string;
    }>(),
    {
        title: 'Galeri Foto',
        eyebrow: 'Geser untuk melihat',
        link: null,
        linkLabel: 'Lihat album lengkap',
    },
);

const index = ref(0);
const startX = ref<number | null>(null);
const current = computed(() => props.photos[index.value] ?? null);

const go = (direction: number) => {
    if (!props.photos.length) return;
    const total = props.photos.length;
    index.value = (index.value + direction + total) % total;
};

const onPointerDown = (event: PointerEvent) => {
    if ((event.target as HTMLElement).closest('button')) return;
    startX.value = event.clientX;
};

const onPointerUp = (event: PointerEvent) => {
    if (startX.value === null) return;
    const distance = event.clientX - startX.value;
    startX.value = null;

    if (Math.abs(distance) > 40) {
        go(distance < 0 ? 1 : -1);
    }
};

const onPointerCancel = () => {
    startX.value = null;
};

const onKeydown = (event: KeyboardEvent) => {
    if (event.key === 'ArrowLeft') go(-1);
    if (event.key === 'ArrowRight') go(1);
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <div
        v-if="photos.length"
        class="overflow-hidden rounded-3xl border border-white/10 bg-[#0b1e3a] shadow-xl shadow-blue-900/10 select-none"
        role="group"
        aria-roledescription="carousel"
        :aria-label="title"
    >
        <div
            class="relative flex h-[62vh] min-h-[380px] cursor-grab touch-pan-y items-center justify-center overflow-hidden bg-[#061225] p-3 active:cursor-grabbing sm:h-[70vh] sm:max-h-[760px] sm:p-6"
            @pointerdown="onPointerDown"
            @pointerup="onPointerUp"
            @pointercancel="onPointerCancel"
            @dragstart.prevent
        >
            <div
                class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(37,99,235,0.22),transparent_65%)]"
            ></div>

            <Transition name="carousel-fade" mode="out-in">
                <img
                    :key="current!.id"
                    :src="current!.image_path"
                    :alt="current!.caption || title"
                    class="relative max-h-full max-w-full rounded-xl object-contain shadow-2xl"
                    draggable="false"
                />
            </Transition>

            <button
                type="button"
                class="absolute top-1/2 left-3 flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-black/45 text-white backdrop-blur transition hover:bg-black/70 sm:left-5"
                aria-label="Foto sebelumnya"
                @click="go(-1)"
            >
                <ChevronLeft class="size-5" />
            </button>
            <button
                type="button"
                class="absolute top-1/2 right-3 flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-black/45 text-white backdrop-blur transition hover:bg-black/70 sm:right-5"
                aria-label="Foto berikutnya"
                @click="go(1)"
            >
                <ChevronRight class="size-5" />
            </button>
        </div>

        <div
            class="flex flex-col gap-4 border-t border-white/10 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-7"
        >
            <div class="min-w-0 text-white" aria-live="polite">
                <p
                    class="flex items-center gap-2 text-[11px] font-bold tracking-[0.18em] text-amber-300 uppercase"
                >
                    <MoveHorizontal class="size-3.5" />
                    {{ eyebrow }}
                </p>
                <h3 class="mt-1 truncate text-lg font-extrabold sm:text-xl">
                    {{ title }}
                </h3>
                <p
                    v-if="current!.caption"
                    class="mt-1 line-clamp-2 text-xs text-slate-300 sm:text-sm"
                >
                    {{ current!.caption }}
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-x-5 gap-y-3">
                <span class="text-xs font-bold tracking-wider text-slate-300">
                    {{ String(index + 1).padStart(2, '0') }} /
                    {{ String(photos.length).padStart(2, '0') }}
                </span>

                <div class="flex items-center gap-1.5">
                    <button
                        v-for="(photo, dot) in photos"
                        :key="photo.id"
                        type="button"
                        class="h-1.5 rounded-full transition-all"
                        :class="
                            dot === index
                                ? 'w-6 bg-amber-400'
                                : 'w-1.5 bg-white/25 hover:bg-white/50'
                        "
                        :aria-label="`Lihat foto ${dot + 1}`"
                        :aria-current="dot === index ? 'true' : undefined"
                        @click="index = dot"
                    ></button>
                </div>

                <Link
                    v-if="link"
                    :href="link"
                    class="inline-flex shrink-0 items-center gap-1.5 text-xs font-bold text-amber-400 transition hover:text-amber-300"
                >
                    {{ linkLabel }}
                    <ArrowRight class="size-3.5" />
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
.carousel-fade-enter-active,
.carousel-fade-leave-active {
    transition: opacity 220ms ease;
}

.carousel-fade-enter-from,
.carousel-fade-leave-to {
    opacity: 0;
}
</style>
