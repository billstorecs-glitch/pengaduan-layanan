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
        if ($request->hasFile('banner_image')) {
            $banner = WebsiteBanner::orderBy('sort_order')
                ->orderBy('id')
                ->first();

            if ($banner) {
                $oldImage = $banner->image;
                $banner->update([
                    'image' => $this->images->store($request->file('banner_image')),
                    'is_active' => true,
                ]);
                $this->images->delete($oldImage);
            } else {
                WebsiteBanner::create([
                    'image' => $this->images->store($request->file('banner_image')),
                    'sort_order' => 0,
                    'is_active' => true,
                ]);
            }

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
