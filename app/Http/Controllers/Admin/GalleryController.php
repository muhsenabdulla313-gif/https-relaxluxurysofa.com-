<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(6);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'file' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,webm,webp|max:51200',
        'path' => 'nullable|string|max:2000',
    ]);

    if ($request->hasFile('file')) {
        $path = $request->file('file')->store('gallery', 'public');
        $data['path'] = 'storage/' . $path;

        // Determine type by MIME
        $mime = $request->file('file')->getClientMimeType();
        $data['type'] = str_contains($mime, 'video') ? 'video' : 'image';
    } else {
        // No file upload — use provided path
        $data['path'] = $request->input('path');

        // Guess type by file extension or assume 'image'
        if ($data['path']) {
            $data['type'] = str_contains($data['path'], '.mp4') || str_contains($data['path'], 'reel') ? 'video' : 'image';
        } else {
            $data['type'] = 'image'; // fallback default
        }
    }

    Gallery::create($data);

    return redirect()->route('admin.galleries.index')->with('success', 'Gallery item added.');
}


    public function show(Gallery $gallery)
    {
        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            // delete old file if it was stored in storage
            if ($gallery->path && str_starts_with($gallery->path, 'storage/')) {
                $old = substr($gallery->path, strlen('storage/'));
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('file')->store('gallery', 'public');
            $data['path'] = 'storage/' . $path;
            $data['type'] = $request->file('file')->getClientMimeType() && str_contains($request->file('file')->getClientMimeType(), 'video') ? 'video' : 'image';
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->path && str_starts_with($gallery->path, 'storage/')) {
            $old = substr($gallery->path, strlen('storage/'));
            Storage::disk('public')->delete($old);
        }
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery item deleted.');
    }
}
