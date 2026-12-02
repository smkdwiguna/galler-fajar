<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GalleryAlbumController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/AlbumIndex', [
            'albums' => GalleryAlbum::query()
                ->withCount('photos')
                ->orderBy('sort_order')
                ->latest()
                ->get()
                ->map(fn (GalleryAlbum $album) => [
                    'id' => $album->id,
                    'title' => $album->title,
                    'slug' => $album->slug,
                    'category' => $album->category,
                    'cover_image' => $album->cover_image,
                    'event_date' => $album->event_date?->format('Y-m-d'),
                    'is_published' => $album->is_published,
                    'sort_order' => $album->sort_order,
                    'photos_count' => $album->photos_count,
                    'public_url' => '/galeri/'.$album->slug,
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/AlbumForm', [
            'album' => null,
            'categories' => config('gallery.categories'),
            'presetCovers' => config('gallery.preset_covers'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAlbum($request);

        GalleryAlbum::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?: GalleryAlbum::generateSlug($validated['title']),
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $this->resolveCover($request, $validated),
            'event_date' => $validated['event_date'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return to_route('admin.galeri.index')
            ->with('toast', ['type' => 'success', 'message' => 'Album berhasil ditambahkan.']);
    }

    public function edit(GalleryAlbum $album): Response
    {
        return Inertia::render('admin/AlbumForm', [
            'album' => [
                'id' => $album->id,
                'title' => $album->title,
                'slug' => $album->slug,
                'category' => $album->category,
                'description' => $album->description,
                'cover_image' => $album->cover_image,
                'event_date' => $album->event_date?->format('Y-m-d'),
                'is_published' => $album->is_published,
                'sort_order' => $album->sort_order,
            ],
            'categories' => config('gallery.categories'),
            'presetCovers' => config('gallery.preset_covers'),
        ]);
    }

    public function update(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $validated = $this->validateAlbum($request, $album);

        $album->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $this->resolveCover($request, $validated, $album->cover_image),
            'event_date' => $validated['event_date'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return to_route('admin.galeri.index')
            ->with('toast', ['type' => 'success', 'message' => 'Album berhasil diperbarui.']);
    }

    public function destroy(GalleryAlbum $album): RedirectResponse
    {
        $album->photos->each(function ($photo) {
            $this->deleteImage($photo->image_path);
        });

        $this->deleteImage($album->cover_image);
        $album->delete();

        return to_route('admin.galeri.index')
            ->with('toast', ['type' => 'success', 'message' => 'Album dan seluruh fotonya dihapus.']);
    }

    private function validateAlbum(Request $request, ?GalleryAlbum $album = null): array
    {
        $slugRules = [
            'required',
            'string',
            'max:150',
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            'unique:gallery_albums,slug'.($album ? ','.$album->id : ''),
        ];

        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => $slugRules,
            'category' => ['required', 'in:'.implode(',', config('gallery.categories'))],
            'description' => ['nullable', 'string', 'max:1000'],
            'cover_image' => [
                'required_without:cover_upload',
                'string',
                'max:255',
                'regex:/^\/(?:images|uploads)\/[a-zA-Z0-9._\/-]+$/',
            ],
            'cover_upload' => ['nullable', 'image', 'max:5120'],
            'event_date' => ['nullable', 'date'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    private function resolveCover(Request $request, array $validated, ?string $existing = null): string
    {
        if ($request->hasFile('cover_upload')) {
            return $this->storeImage($request->file('cover_upload'), 'uploads/covers');
        }

        if (! empty($validated['cover_upload']) && is_string($validated['cover_upload'])) {
            return $validated['cover_upload'];
        }

        return $validated['cover_image'] ?? $existing ?? '/images/hero-students.jpg';
    }

    private function storeImage(UploadedFile $file, string $directory): string
    {
        File::ensureDirectoryExists(public_path($directory));

        $filename = Str::random(20).'.'.$file->getClientOriginalExtension();
        $file->move(public_path($directory), $filename);

        return '/'.$directory.'/'.$filename;
    }

    private function deleteImage(?string $path): void
    {
        if (! $path || ! Str::startsWith($path, '/uploads/')) {
            return;
        }

        $fullPath = public_path(ltrim($path, '/'));

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
