<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteBanner;
use App\Support\PublicImageStorage;
use Illuminate\Http\Request;

class WebsiteBannerController extends Controller
{
    public function __construct(private PublicImageStorage $images) {}

    public function index()
    {
        $banners = WebsiteBanner::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.website.banners.index', compact('banners'));
    }

    public function create()
    {
        $banner = WebsiteBanner::orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($banner && WebsiteBanner::count() === 1) {
            return redirect()->route('admin.website.banners.edit', $banner);
        }

        return view('admin.website.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'position_x' => ['sometimes', 'required', 'integer', 'between:0,100'],
            'position_y' => ['sometimes', 'required', 'integer', 'between:0,100'],
            'title' => ['nullable', 'string', 'max:255'],
            'highlight' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['position_x'] = $validated['position_x'] ?? 50;
        $validated['position_y'] = $validated['position_y'] ?? 40;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $banner = WebsiteBanner::orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($banner && WebsiteBanner::count() === 1) {
            $oldImage = $banner->image;
            $validated['image'] = $this->images->store($request->file('image'));
            $banner->update($validated);
            $this->images->delete($oldImage);

            return redirect()->route('admin.website.banners.index')
                ->with('success', 'Banner berhasil diperbarui.');
        }

        $validated['image'] = $this->images->store($request->file('image'));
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
            'position_x' => ['sometimes', 'required', 'integer', 'between:0,100'],
            'position_y' => ['sometimes', 'required', 'integer', 'between:0,100'],
            'title' => ['nullable', 'string', 'max:255'],
            'highlight' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            $oldImage = $websiteBanner->image;
            $validated['image'] = $this->images->store($request->file('image'));
        } else {
            $oldImage = null;
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $websiteBanner->update($validated);

        $this->images->delete($oldImage);

        return redirect()->route('admin.website.banners.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(WebsiteBanner $websiteBanner)
    {
        $this->images->delete($websiteBanner->image);
        $websiteBanner->delete();

        return redirect()->route('admin.website.banners.index')
            ->with('success', 'Banner berhasil dihapus.');
    }
}
