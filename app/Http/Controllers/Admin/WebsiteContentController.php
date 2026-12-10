<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use App\Models\WebsiteBanner;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebsiteContentController extends Controller
{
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

            if (!$content) {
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
                if (
                    $banner->image &&
                    str_starts_with($banner->image, 'website-banners/')
                ) {
                    Storage::disk('public')->delete($banner->image);
                }

                $this->deletePublicBanner($banner->image);
                $banner->update([
                    'image' => $this->storeInPublicImages($request->file('banner_image')),
                    'is_active' => true,
                ]);
            } else {
                WebsiteBanner::create([
                    'image' => $this->storeInPublicImages($request->file('banner_image')),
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

    private function storeInPublicImages(UploadedFile $image): string
    {
        $directory = public_path('img');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower($image->getClientOriginalExtension());
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;
        $filename = 'home-hero-' . Str::uuid() . '.' . $extension;

        $image->move($directory, $filename);

        return 'img/' . $filename;
    }

    private function deletePublicBanner(?string $image): void
    {
        if (!$image || !str_starts_with($image, 'img/home-hero-')) {
            return;
        }

        $path = public_path($image);

        if (is_file($path)) {
            unlink($path);
        }
    }
}
