<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class HeroBannerController extends Controller
{
    public function index()
    {
        $banners = HeroBanner::orderBy('order')->latest('id')->get();

        return view('admin.hero-banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:150',
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:4096',
            'order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('hero-banners', 'public');

        HeroBanner::create([
            'title' => $validated['title'] ?? null,
            'image' => $path,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        Cache::forget('beranda_data');

        return redirect()->route('admin.hero-banners.index')->with('success', 'Gambar hero beranda berhasil ditambahkan.');
    }

    public function update(Request $request, HeroBanner $heroBanner)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:150',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($heroBanner->image && !str_starts_with($heroBanner->image, 'img/') && Storage::disk('public')->exists($heroBanner->image)) {
                Storage::disk('public')->delete($heroBanner->image);
            }
            $heroBanner->image = $request->file('image')->store('hero-banners', 'public');
        }

        $heroBanner->title = $validated['title'] ?? null;
        $heroBanner->order = (int) ($validated['order'] ?? 0);
        $heroBanner->is_active = $request->boolean('is_active', false);
        $heroBanner->save();

        Cache::forget('beranda_data');

        return redirect()->route('admin.hero-banners.index')->with('success', 'Gambar hero beranda berhasil diperbarui.');
    }

    public function toggle(HeroBanner $heroBanner)
    {
        $heroBanner->is_active = !$heroBanner->is_active;
        $heroBanner->save();

        Cache::forget('beranda_data');

        return redirect()->route('admin.hero-banners.index')->with('success', 'Status tampilan gambar hero diperbarui.');
    }

    public function destroy(HeroBanner $heroBanner)
    {
        if ($heroBanner->image && !str_starts_with($heroBanner->image, 'img/') && Storage::disk('public')->exists($heroBanner->image)) {
            Storage::disk('public')->delete($heroBanner->image);
        }

        $heroBanner->delete();

        Cache::forget('beranda_data');

        return redirect()->route('admin.hero-banners.index')->with('success', 'Gambar hero beranda berhasil dihapus.');
    }
}

