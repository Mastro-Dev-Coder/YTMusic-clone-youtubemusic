<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::withCount('tracks')->latest()->paginate(20);
        return view('admin.artists.index', compact('artists'));
    }

    public function create()
    {
        return view('admin.artists.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'verified' => 'boolean',
        ]);

        $data['slug'] = \Str::slug($data['name']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('covers/artists', 'public');
        }

        unset($data['image_file']);

        Artist::create($data);

        return redirect()->route('admin.artists.index')->with('success', 'Artist created successfully.');
    }

    public function edit(Artist $artist)
    {
        return view('admin.artists.edit', compact('artist'));
    }

    public function update(Request $request, Artist $artist)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'verified' => 'boolean',
        ]);

        if ($request->hasFile('image_file')) {
            if ($artist->image && !str_starts_with($artist->image, 'http') && Storage::disk('public')->exists($artist->image)) {
                Storage::disk('public')->delete($artist->image);
            }
            $data['image'] = $request->file('image_file')->store('covers/artists', 'public');
        }

        unset($data['image_file']);

        $artist->update($data);

        return redirect()->route('admin.artists.index')->with('success', 'Artist updated successfully.');
    }

    public function destroy(Artist $artist)
    {
        if ($artist->image && !str_starts_with($artist->image, 'http') && Storage::disk('public')->exists($artist->image)) {
            Storage::disk('public')->delete($artist->image);
        }

        $artist->delete();
        return redirect()->route('admin.artists.index')->with('success', 'Artist deleted successfully.');
    }
}
