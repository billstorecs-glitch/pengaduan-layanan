<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteBanner;
use App\Models\WebsiteContent;
use App\Support\PublicImageStorage;
use Illuminate\Http\Request;

class WebsiteContentController extends Controller
{
    public function __construct(private PublicImageStorage $images) {}

    public function index()
    {
        $contents = WebsiteContent::orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        $banner = WebsiteBanner::orderBy('sort_order')
            ->orderBy('id')
            ->first();

        return view('admin.website.contents.index', compact('contents', 'banner'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'contents' => ['required', 'array'],
            'contents.*' => ['nullable', 'string', 'max:10000'],
            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:3072',
            ],
            'position_x' => ['sometimes', 'required', 'integer', 'between:0,100'],
            'position_y' => ['sometimes', 'required', 'integer', 'between:0,100'],
        ]);

        $hasChanges = false;

        // Simpan hanya konten yang nilainya berubah
        foreach ($validated['contents'] as $id => $value) {
            $content = WebsiteContent::find($id);

            if (! $content) {
                continue;
            }

            $value = $value ?? '';

            if ($content->value !== $value) {
                $content->update(['value' => $value]);
                $hasChanges = true;
            }
        }

        // Ganti banner hanya jika admin memilih gambar baru
        $banner = WebsiteBanner::orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($request->hasFile('banner_image')) {
            if ($banner) {
                $oldImage = $banner->image;
                $banner->update([
                    'image' => $this->images->store($request->file('banner_image')),
                    'position_x' => $validated['position_x'] ?? $banner->position_x,
                    'position_y' => $validated['position_y'] ?? $banner->position_y,
                    'is_active' => true,
                ]);
                $this->images->delete($oldImage);
            } else {
                WebsiteBanner::create([
                    'image' => $this->images->store($request->file('banner_image')),
                    'position_x' => $validated['position_x'] ?? 50,
                    'position_y' => $validated['position_y'] ?? 40,
                    'sort_order' => 0,
                    'is_active' => true,
                ]);
            }

            $hasChanges = true;
        } elseif ($banner && (
            (isset($validated['position_x']) && $banner->position_x !== (int) $validated['position_x'])
            || (isset($validated['position_y']) && $banner->position_y !== (int) $validated['position_y'])
        )) {
            $banner->update([
                'position_x' => $validated['position_x'] ?? $banner->position_x,
                'position_y' => $validated['position_y'] ?? $banner->position_y,
            ]);
            $hasChanges = true;
        }

        $message = $hasChanges
            ? 'Konten website berhasil diperbarui.'
            : 'Tidak ada perubahan yang perlu disimpan.';

        return redirect()
            ->route('admin.website.contents.index')
            ->with('success', $message);
    }
}
