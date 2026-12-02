<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use App\Models\PhotoComment;
use App\Models\PhotoLike;
use App\Support\VisitorToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PhotoInteractionController extends Controller
{
    public function toggleLike(Request $request, GalleryPhoto $photo): RedirectResponse
    {
        abort_unless($photo->album()->where('is_published', true)->exists(), 404);

        $token = VisitorToken::hash($request);

        $like = PhotoLike::query()
            ->where('gallery_photo_id', $photo->id)
            ->where('visitor_token', $token)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            PhotoLike::create([
                'gallery_photo_id' => $photo->id,
                'visitor_token' => $token,
                'ip_address' => $request->ip(),
            ]);
        }

        return back();
    }

    public function storeComment(Request $request, GalleryPhoto $photo): RedirectResponse
    {
        abort_unless($photo->album()->where('is_published', true)->exists(), 404);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:60'],
            'body' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $name = trim((string) ($validated['name'] ?? ''));

        PhotoComment::create([
            'gallery_photo_id' => $photo->id,
            'name' => $name !== '' ? $name : 'Pengunjung',
            'body' => trim($validated['body']),
            'ip_address' => $request->ip(),
        ]);

        return back();
    }
}
