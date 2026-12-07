<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteBannerController extends Controller
{
    public function index()
    {
        $banners = WebsiteBanner::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.website.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.website.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
    'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'title' => ['nullable', 'string', 'max:255'],
    'highlight' => ['nullable', 'string', 'max:255'],
    'description' => ['nullable', 'string', 'max:2000'],
    'alt_text' => ['nullable', 'string', 'max:255'],
    'sort_order' => ['nullable', 'integer', 'min:0'],
]);

        $validated['image'] = $request->file('image')
            ->store('website-banners', 'public');

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        WebsiteBanner::create($validated);

        return redirect()->route('admin.website.banners.index')
            ->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(WebsiteBanner $websiteBanner)
    {
        return view('admin.website.banners.edit', compact('websiteBanner'));
    }

    public function update(Request $request, WebsiteBanner $websiteBanner)
    {
        $validated = $request->validate([
    'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'title' => ['nullable', 'string', 'max:255'],
    'highlight' => ['nullable', 'string', 'max:255'],
    'description' => ['nullable', 'string', 'max:2000'],
    'alt_text' => ['nullable', 'string', 'max:255'],
    'sort_order' => ['nullable', 'integer', 'min:0'],
]);

        if ($request->hasFile('image')) {
            if (str_starts_with($websiteBanner->image, 'website-banners/')) {
                Storage::disk('public')->delete($websiteBanner->image);
            }

            $validated['image'] = $request->file('image')
                ->store('website-banners', 'public');
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $websiteBanner->update($validated);

        return redirect()->route('admin.website.banners.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(WebsiteBanner $websiteBanner)
    {
        if (str_starts_with($websiteBanner->image, 'website-banners/')) {
            Storage::disk('public')->delete($websiteBanner->image);
        }

        $websiteBanner->delete();

        return redirect()->route('admin.website.banners.index')
            ->with('success', 'Banner berhasil dihapus.');
    }
}