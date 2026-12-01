<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $q = Media::query()->latest();
        if ($s = $request->query('q')) {
            $q->where(fn ($w) => $w->where('alt', 'like', "%$s%")->orWhere('original_name', 'like', "%$s%"));
        }

        return view('admin.media.index', ['media' => $q->paginate(48)->withQueryString()]);
    }

    public function store(Request $request, ImageService $images): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
            'alt' => ['required', 'string', 'min:3', 'max:190'],
        ], ['alt.required' => 'Please describe the image (alt text) — it is required for accessibility and SEO.']);
        try {
            $media = $images->store($request->file('file'), $data['alt'], $request->user('admin')->id);
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withErrors(['file' => $e->getMessage()]);
        }

        // The page builder's photo picker uploads here and uses the new photo straight away.
        if ($request->expectsJson()) {
            return response()->json(['ref' => $media->path, 'label' => $media->alt, 'alt' => $media->alt, 'thumb' => asset(preg_replace('/\.webp$/', '-480w.webp', $media->path))]);
        }

        return back()->with('status', 'Uploaded: '.$media->path);
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $media->update($request->validate(['alt' => ['required', 'string', 'min:3', 'max:190']]));

        return back()->with('status', 'Alt text saved.');
    }

    public function destroy(Media $media, ImageService $images): RedirectResponse
    {
        $images->delete($media);

        return back()->with('status', 'Image deleted.');
    }
}
