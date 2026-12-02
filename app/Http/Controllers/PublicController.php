<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use App\Models\PhotoLike;
use App\Support\VisitorToken;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    public function home(): Response
    {
        $albums = GalleryAlbum::query()
            ->where('is_published', true)
            ->withCount('photos')
            ->orderByDesc('event_date')
            ->orderBy('sort_order')
            ->limit(6)
            ->get()
            ->map(fn (GalleryAlbum $album) => $this->albumSummary($album));

        $photos = GalleryPhoto::query()
            ->whereHas('album', fn ($query) => $query->where('is_published', true))
            ->with('album:id,title,slug')
            ->latest()
            ->limit(8)
            ->get()
            ->map(fn (GalleryPhoto $photo) => [
                'id' => $photo->id,
                'image_path' => $photo->image_path,
                'caption' => $photo->caption,
                'album_title' => $photo->album?->title,
                'album_slug' => $photo->album?->slug,
            ]);

        $featuredAlbum = GalleryAlbum::query()
            ->where('slug', 'pembekalan-praktik-kerja-lapangan')
            ->where('is_published', true)
            ->with(['photos' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
            ->first();

        return Inertia::render('public/Home', [
            'albums' => $albums,
            'photos' => $photos,
            'categories' => $this->categorySummaries(),
            'stats' => $this->stats(),
            'featuredAlbum' => $featuredAlbum ? [
                'title' => $featuredAlbum->title,
                'slug' => $featuredAlbum->slug,
                'description' => $featuredAlbum->description,
                'photos' => $featuredAlbum->photos->map(fn (GalleryPhoto $photo) => [
                    'id' => $photo->id,
                    'image_path' => $photo->image_path,
                    'caption' => $photo->caption,
                ])->all(),
            ] : null,
        ]);
    }

    public function gallery(Request $request): Response
    {
        $category = $request->string('kategori')->trim()->toString();

        if (! in_array($category, config('gallery.categories'), true)) {
            $category = null;
        }

        $albums = GalleryAlbum::query()
            ->where('is_published', true)
            ->withCount('photos')
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderByDesc('event_date')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (GalleryAlbum $album) => $this->albumSummary($album));

        return Inertia::render('public/Gallery', [
            'albums' => $albums,
            'categories' => $this->categorySummaries(),
            'activeCategory' => $category,
            'stats' => $this->stats(),
        ]);
    }

    public function album(Request $request, GalleryAlbum $album): Response
    {
        abort_unless($album->is_published || auth()->check(), 404);

        $visitorToken = VisitorToken::hash($request);

        $album->load(['photos' => fn ($query) => $query
            ->withCount(['likes', 'comments'])
            ->with(['comments' => fn ($comments) => $comments->latest()->limit(50)]),
        ]);
        $album->loadCount('photos');

        $likedPhotoIds = PhotoLike::query()
            ->where('visitor_token', $visitorToken)
            ->pluck('gallery_photo_id')
            ->flip();

        $related = GalleryAlbum::query()
            ->where('is_published', true)
            ->where('category', $album->category)
            ->whereKeyNot($album->id)
            ->withCount('photos')
            ->orderBy('sort_order')
            ->limit(3)
            ->get()
            ->map(fn (GalleryAlbum $item) => $this->albumSummary($item));

        return Inertia::render('public/Album', [
            'album' => array_merge($this->albumSummary($album), [
                'photos' => $album->photos->map(fn (GalleryPhoto $photo) => [
                    'id' => $photo->id,
                    'image_path' => $photo->image_path,
                    'caption' => $photo->caption,
                    'likes_count' => (int) $photo->likes_count,
                    'liked_by_visitor' => $likedPhotoIds->has($photo->id),
                    'comments_count' => (int) $photo->comments_count,
                    'comments' => $photo->comments->map(fn ($comment) => [
                        'id' => $comment->id,
                        'name' => $comment->name,
                        'body' => $comment->body,
                        'created_at' => $comment->created_at?->diffForHumans(),
                    ])->all(),
                ])->all(),
            ]),
            'related' => $related,
        ]);
    }

    private function albumSummary(GalleryAlbum $album): array
    {
        return [
            'id' => $album->id,
            'title' => $album->title,
            'slug' => $album->slug,
            'category' => $album->category,
            'description' => $album->description,
            'cover_image' => $album->cover_image,
            'event_date' => $album->event_date?->translatedFormat('d F Y'),
            'photos_count' => $album->photos_count ?? $album->photos()->count(),
        ];
    }

    private function categorySummaries(): array
    {
        return collect(config('gallery.categories'))
            ->map(fn (string $category) => [
                'name' => $category,
                'image' => config("gallery.category_images.{$category}"),
                'count' => GalleryAlbum::query()
                    ->where('is_published', true)
                    ->where('category', $category)
                    ->count(),
            ])
            ->all();
    }

    private function stats(): array
    {
        return [
            'albums' => GalleryAlbum::query()->where('is_published', true)->count(),
            'photos' => GalleryPhoto::query()
                ->whereHas('album', fn ($query) => $query->where('is_published', true))
                ->count(),
            'categories' => count(config('gallery.categories')),
        ];
    }
}
