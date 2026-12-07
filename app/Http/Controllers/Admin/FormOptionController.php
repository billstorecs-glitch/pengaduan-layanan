<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormOption;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class FormOptionController extends Controller
{
    public function index(): View
    {
        return view('admin.form-options.index', [
            'categories' => FormOption::ordered(FormOption::TYPE_COMPLAINT_CATEGORY),
            'interests' => FormOption::ordered(FormOption::TYPE_PAKTA_INTEREST),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        return $this->store(
            $request,
            FormOption::TYPE_COMPLAINT_CATEGORY,
            'Kategori pengaduan',
            'kategori'
        );
    }

    public function storeInterest(Request $request): RedirectResponse
    {
        return $this->store(
            $request,
            FormOption::TYPE_PAKTA_INTEREST,
            'Kepentingan Pakta Integritas',
            'kepentingan'
        );
    }

    public function editCategory(FormOption $formOption): View
    {
        return $this->editOption(
            $formOption,
            FormOption::TYPE_COMPLAINT_CATEGORY,
            'Edit Kategori Pengaduan',
            'kategori',
            'admin.form-options.categories.update'
        );
    }

    public function editInterest(FormOption $formOption): View
    {
        return $this->editOption(
            $formOption,
            FormOption::TYPE_PAKTA_INTEREST,
            'Edit Kepentingan Pakta Integritas',
            'kepentingan',
            'admin.form-options.interests.update'
        );
    }

    private function editOption(
        FormOption $formOption,
        string $type,
        string $title,
        string $field,
        string $updateRoute
    ): View {
        abort_unless($formOption->type === $type, 404);

        return view('admin.form-options.edit', compact(
            'formOption',
            'title',
            'field',
            'updateRoute'
        ));
    }

    private function store(Request $request, string $type, string $label, string $field): RedirectResponse
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $request->input($field, '')));
        $name = $name ?? trim((string) $request->input($field, ''));

        $validator = Validator::make(
            [$field => $name],
            [$field => ['required', 'string', 'max:255']]
        );

        $normalizedKey = FormOption::normalizedKey($name);

        $validator->after(function ($validator) use ($type, $normalizedKey, $label, $field): void {
            if (FormOption::query()
                ->where('type', $type)
                ->where('normalized_key', $normalizedKey)
                ->exists()) {
                $validator->errors()->add($field, "{$label} tersebut sudah tersedia.");
            }
        });

        $validated = $validator->validate();

        try {
            FormOption::create([
                'type' => $type,
                'name' => $validated[$field],
                'normalized_key' => $normalizedKey,
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            return back()
                ->withInput()
                ->withErrors([$field => "{$label} tersebut sudah tersedia."]);
        }

        return redirect()
            ->route('admin.form-options.index')
            ->with('success', "{$label} berhasil ditambahkan.");
    }

    public function updateCategory(Request $request, FormOption $formOption): RedirectResponse
    {
        return $this->updateOption(
            $request,
            $formOption,
            FormOption::TYPE_COMPLAINT_CATEGORY,
            'Kategori pengaduan',
            'kategori'
        );
    }

    public function updateInterest(Request $request, FormOption $formOption): RedirectResponse
    {
        return $this->updateOption(
            $request,
            $formOption,
            FormOption::TYPE_PAKTA_INTEREST,
            'Kepentingan Pakta Integritas',
            'kepentingan'
        );
    }

    private function updateOption(
        Request $request,
        FormOption $formOption,
        string $type,
        string $label,
        string $field
    ): RedirectResponse {
        abort_unless($formOption->type === $type, 404);

        $name = preg_replace('/\s+/u', ' ', trim((string) $request->input($field, '')));
        $name = $name ?? trim((string) $request->input($field, ''));

        $validator = Validator::make(
            [$field => $name],
            [$field => ['required', 'string', 'max:255']]
        );

        $normalizedKey = FormOption::normalizedKey($name);

        $validator->after(function ($validator) use ($type, $normalizedKey, $formOption, $label, $field): void {
            if (FormOption::query()
                ->where('type', $type)
                ->where('normalized_key', $normalizedKey)
                ->where('id', '!=', $formOption->id)
                ->exists()) {
                $validator->errors()->add($field, "{$label} tersebut sudah tersedia.");
            }
        });

        $validated = $validator->validate();

        try {
            $formOption->update([
                'name' => $validated[$field],
                'normalized_key' => $normalizedKey,
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            return back()
                ->withInput()
                ->withErrors([$field => "{$label} tersebut sudah tersedia."]);
        }

        return redirect()
            ->route('admin.form-options.index')
            ->with('success', "{$label} berhasil diperbarui.");
    }

    public function deleteCategory(FormOption $formOption): RedirectResponse
    {
        return $this->deleteOption(
            $formOption,
            FormOption::TYPE_COMPLAINT_CATEGORY,
            'pengaduans',
            'kategori',
            'Kategori pengaduan'
        );
    }

    public function deleteInterest(FormOption $formOption): RedirectResponse
    {
        return $this->deleteOption(
            $formOption,
            FormOption::TYPE_PAKTA_INTEREST,
            'paktas',
            'kepentingan',
            'Kepentingan Pakta Integritas'
        );
    }

    private function deleteOption(
        FormOption $formOption,
        string $type,
        string $table,
        string $column,
        string $label
    ): RedirectResponse {
        abort_unless($formOption->type === $type, 404);

        $isUsed = DB::table($table)
            ->where($column, $formOption->name)
            ->exists();

        if ($isUsed) {
            return redirect()
                ->route('admin.form-options.index')
                ->with('error', "{$label} ini tidak bisa dihapus karena sudah digunakan pada data yang tersimpan.");
        }

        $formOption->delete();

        return redirect()
            ->route('admin.form-options.index')
            ->with('success', "{$label} berhasil dihapus.");
    }
}
