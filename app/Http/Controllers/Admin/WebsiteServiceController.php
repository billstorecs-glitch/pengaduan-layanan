<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteServiceController extends Controller
{
    public function index()
    {
        $services = WebsiteService::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.website.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.website.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'link' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('website-services', 'public');
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        WebsiteService::create($validated);

        return redirect()
            ->route('admin.website.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(WebsiteService $websiteService)
    {
        return view('admin.website.services.edit', compact('websiteService'));
    }

    public function update(Request $request, WebsiteService $websiteService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'link' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            if (
                $websiteService->image &&
                str_starts_with($websiteService->image, 'website-services/')
            ) {
                Storage::disk('public')->delete($websiteService->image);
            }

            $validated['image'] = $request->file('image')
                ->store('website-services', 'public');
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $websiteService->update($validated);

        return redirect()
            ->route('admin.website.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(WebsiteService $websiteService)
    {
        if (
            $websiteService->image &&
            str_starts_with($websiteService->image, 'website-services/')
        ) {
            Storage::disk('public')->delete($websiteService->image);
        }

        $websiteService->delete();

        return redirect()
            ->route('admin.website.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
