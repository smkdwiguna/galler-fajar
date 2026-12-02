<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'albums' => GalleryAlbum::count(),
                'photos' => GalleryPhoto::count(),
                'published' => GalleryAlbum::where('is_published', true)->count(),
                'draft' => GalleryAlbum::where('is_published', false)->count(),
            ],
            'recentAlbums' => GalleryAlbum::query()
                ->withCount('photos')
                ->latest()
                ->limit(4)
                ->get()
                ->map(fn (GalleryAlbum $album) => [
                    'id' => $album->id,
                    'title' => $album->title,
                    'slug' => $album->slug,
                    'category' => $album->category,
                    'cover_image' => $album->cover_image,
                    'photos_count' => $album->photos_count,
                    'is_published' => $album->is_published,
                ]),
        ]);
    }
}
