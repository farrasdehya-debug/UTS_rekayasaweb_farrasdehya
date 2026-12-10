<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $search = $request->query('search');

        $photos = Photo::query()
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('photographer', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.photos.index', compact('photos', 'search'));
    }

    public function create()
    {
        return view('admin.photos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'photographer' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $validated['image'] = $this->storeImage($request->file('image'), 'photo');

        Photo::create($validated);

        return redirect()->route('admin.photos.index')
            ->with('success', 'Data foto galeri berhasil ditambahkan.');
    }

    public function edit(Photo $photo)
    {
        return view('admin.photos.edit', compact('photo'));
    }

    public function update(Request $request, Photo $photo)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'photographer' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($photo->image);
            $validated['image'] = $this->storeImage($request->file('image'), 'photo');
        } else {
            unset($validated['image']);
        }

        $photo->update($validated);

        return redirect()->route('admin.photos.index')
            ->with('success', 'Data foto galeri berhasil diperbarui.');
    }

    public function destroy(Photo $photo)
    {
        $this->deleteImage($photo->image);
        $photo->delete();

        return redirect()->route('admin.photos.index')
            ->with('success', 'Data foto galeri berhasil dihapus.');
    }
}
