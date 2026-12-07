<?php

namespace App\Http\Controllers;

use App\Models\Pakta;
use App\Models\FormOption;
use App\Mail\PaktaIntegritasMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PaktaController extends Controller
{
    public function index()
    {
        return view('pakta', [
            'kepentinganOptions' => FormOption::ordered(FormOption::TYPE_PAKTA_INTEREST),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'jabatan'     => 'required|string|max:255',
            'instansi'    => 'required|string|max:255',
            'email'       => 'required|email',
            'kepentingan' => 'required|string|max:255',
            'alamat'      => 'required|string',
            'signature'   => 'required|string',
        ]);

        $kepentinganOption = FormOption::query()
            ->ofType(FormOption::TYPE_PAKTA_INTEREST)
            ->where('normalized_key', FormOption::normalizedKey($validated['kepentingan']))
            ->first();

        if (!$kepentinganOption) {
            return back()->withInput()->withErrors([
                'kepentingan' => 'Pilih kepentingan yang tersedia.',
            ]);
        }

        $refNumber = 'PI-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $filename = 'pakta/' . $refNumber . '.pdf';

        DB::beginTransaction();

        try {
            $pakta = Pakta::create([
                'ref_number'  => $refNumber,
                'nama'        => $validated['nama'],
                'jabatan'     => $validated['jabatan'],
                'instansi'    => $validated['instansi'],
                'email'       => $validated['email'],
                'kepentingan' => $kepentinganOption->name,
                'alamat'      => $validated['alamat'],
                'signature'   => $validated['signature'],
            ]);

            $pdf = Pdf::loadView('pdf.pakta-integritas', [
                'pakta' => $pakta,
            ])->setPaper('a4');

            Storage::disk('public')->makeDirectory('pakta');
            Storage::disk('public')->put($filename, $pdf->output());

            $pakta->update(['pdf_path' => $filename]);

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();

            Log::error('Pakta storage failed', [
                'error' => $exception->getMessage(),
            ]);

            return back()->withInput()->with(
                'error',
                'Terjadi kesalahan saat menyimpan data Pakta Integritas. Silakan coba lagi.'
            );
        }

        try {
            Mail::to($pakta->email)->send(
                new PaktaIntegritasMail($pakta, $filename)
            );

            $emailSent = true;
        } catch (\Throwable $exception) {
            $emailSent = false;

            Log::error('Pakta email failed', [
                'pakta_id' => $pakta->id,
                'error' => $exception->getMessage(),
            ]);
        }

        if (!$emailSent) {
            return redirect()->route('pakta.form')->with(
                'success',
                'Pakta Integritas berhasil disimpan. Namun email belum terkirim. Silakan coba lagi nanti.'
            );
        }

        return redirect()->route('pakta.form')->with(
            'success',
            'Pakta Integritas berhasil dikirim. Salinan PDF telah dikirim ke email Anda.'
        );
    }

    public function download(Pakta $pakta)
    {
        abort_unless(
            $pakta->pdf_path && Storage::disk('public')->exists($pakta->pdf_path),
            404
        );

        return Storage::disk('public')->download(
            $pakta->pdf_path,
            $pakta->ref_number . '.pdf'
        );
    }

    public function view(Pakta $pakta)
    {
        abort_unless(
            $pakta->pdf_path && Storage::disk('public')->exists($pakta->pdf_path),
            404
        );

        return response()->file(
            Storage::disk('public')->path($pakta->pdf_path)
        );
    }

    public function publicPdf(Pakta $pakta)
    {
        abort_unless(
            $pakta->pdf_path && Storage::disk('public')->exists($pakta->pdf_path),
            404
        );

        return Storage::disk('public')->download(
            $pakta->pdf_path,
            $pakta->ref_number . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}
