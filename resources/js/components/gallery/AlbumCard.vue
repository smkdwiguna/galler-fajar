<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, CalendarDays, Camera } from '@lucide/vue';

type Album = {
    slug: string;
    title: string;
    category: string;
    description: string | null;
    cover_image: string;
    event_date: string | null;
    photos_count: number;
};

defineProps<{ album: Album }>();
</script>

<template>
    <Link
        :href="`/galeri/${album.slug}`"
        class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-900/10"
    >
        <div class="relative aspect-[16/10] overflow-hidden bg-slate-200">
            <img
                :src="album.cover_image"
                :alt="album.title"
                loading="lazy"
                class="size-full object-cover transition duration-500 group-hover:scale-105"
            />
            <span
                class="absolute top-3 left-3 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-blue-800 shadow-sm backdrop-blur"
            >
                {{ album.category }}
            </span>
            <span
                class="absolute right-3 bottom-3 flex items-center gap-1 rounded-full bg-[#0b1e3a]/85 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur"
            >
                <Camera class="size-3" />
                {{ album.photos_count }} foto
            </span>
        </div>

        <div class="flex flex-1 flex-col p-5">
            <h3
                class="text-base leading-snug font-bold text-[#0b1e3a] transition group-hover:text-blue-700"
            >
                {{ album.title }}
            </h3>
            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-500">
                {{ album.description }}
            </p>
            <div
                class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500"
            >
                <span class="flex items-center gap-1.5">
                    <CalendarDays class="size-3.5" />
                    {{ album.event_date }}
                </span>
                <span class="flex items-center gap-1 font-bold text-blue-700">
                    Lihat album
                    <ArrowUpRight
                        class="size-3.5 transition group-hover:translate-x-0.5"
                    />
                </span>
            </div>
        </div>
    </Link>
</template>
