<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GalleryPhotoController extends Controller
{
    public function index(GalleryAlbum $album): Response
    {
        return Inertia::render('admin/PhotoManager', [
            'album' => [
                'id' => $album->id,
                'title' => $album->title,
                'slug' => $album->slug,
                'cover_image' => $album->cover_image,
            ],
            'photos' => $album->photos->map(fn (GalleryPhoto $photo) => [
                'id' => $photo->id,
                'image_path' => $photo->image_path,
                'caption' => $photo->caption,
                'sort_order' => $photo->sort_order,
            ]),
        ]);
    }

    public function store(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $validated = $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['image', 'max:5120'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:200'],
        ]);

        File::ensureDirectoryExists(public_path('uploads/gallery'));

        $nextOrder = (int) $album->photos()->max('sort_order') + 1;

        foreach ($validated['photos'] as $index => $file) {
            /** @var UploadedFile $file */
            $filename = Str::random(20).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/gallery'), $filename);

            GalleryPhoto::create([
                'gallery_album_id' => $album->id,
                'image_path' => '/uploads/gallery/'.$filename,
                'caption' => $validated['captions'][$index] ?? null,
                'sort_order' => $nextOrder + $index,
            ]);
        }

        return to_route('admin.galeri.photos', $album)
            ->with('toast', ['type' => 'success', 'message' => count($validated['photos']).' foto berhasil diunggah.']);
    }

    public function update(Request $request, GalleryAlbum $album, GalleryPhoto $photo): RedirectResponse
    {
        abort_unless($photo->gallery_album_id === $album->id, 404);

        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:200'],
        ]);

        $photo->update(['caption' => $validated['caption'] ?: null]);

        return to_route('admin.galeri.photos', $album)
            ->with('toast', ['type' => 'success', 'message' => 'Keterangan foto diperbarui.']);
    }

    public function destroy(GalleryAlbum $album, GalleryPhoto $photo): RedirectResponse
    {
        abort_unless($photo->gallery_album_id === $album->id, 404);

        $path = $photo->image_path;
        $photo->delete();

        if ($path && Str::startsWith($path, '/uploads/') && File::exists(public_path(ltrim($path, '/')))) {
            File::delete(public_path(ltrim($path, '/')));
        }

        return to_route('admin.galeri.photos', $album)
            ->with('toast', ['type' => 'success', 'message' => 'Foto dihapus.']);
    }
}
