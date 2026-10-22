<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\PengaduanDikirim;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PengaduanController extends Controller
{
    /**
     * Form Pengaduan
     */
    public function index()
    {
        return view('pengaduan');
    }

    /**
     * Simpan Pengaduan
     */
public function store(Request $request)
{
    $request->validate([

        'nama' => 'required|max:100',
        'jabatan' => 'required|max:100',
        'instansi' => 'required|max:150',
        'email' => 'required|email',
        'alamat' => 'required',
        'telepon' => 'required|max:20',

        'kategori' => 'required',

        'kritik' => 'required',

        'saran' => 'nullable',

        'kategori_lainnya' => 'required_if:kategori,Lainnya',

        'signature' => 'nullable|string'

    ]);

    /*
    |--------------------------------------------------------------------------
    | KATEGORI
    |--------------------------------------------------------------------------
    */

    $kategori = $request->kategori;

    if (
        $kategori == "Lainnya" &&
        $request->filled('kategori_lainnya')
    ) {
        $kategori = $request->kategori_lainnya;
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGADUAN
    |--------------------------------------------------------------------------
    */

    $pengaduan = Pengaduan::create([

        'nama' => $request->nama,

        'jabatan' => $request->jabatan,

        'instansi' => $request->instansi,

        'email' => $request->email,

        'alamat' => $request->alamat,

        'telepon' => $request->telepon,

        'kategori' => $kategori,

        'kritik' => $request->kritik,

        'saran' => $request->saran,

        'signature' => $request->signature,

        'tempat_tanggal' => now()->format('d F Y'),

        'status' => 'baru'

    ]);


    /*
    |--------------------------------------------------------------------------
    | STATUS PENGIRIMAN
    |--------------------------------------------------------------------------
    */

    $emailBerhasil = false;

    $whatsappBerhasil = false;


    try {

        /*
        |--------------------------------------------------------------------------
        | KIRIM EMAIL
        |--------------------------------------------------------------------------
        */

        try {
            Mail::to($pengaduan->email)->send(
                new PengaduanDikirim($pengaduan)
            );

            $emailBerhasil = true;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email pengaduan', [
                'pengaduan_id' => $pengaduan->id,
                'error' => $e->getMessage(),
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | GENERATE PDF
        |--------------------------------------------------------------------------
        */

        $pdf = Pdf::loadView(
            'admin.pengaduan.pdf',
            [
                'pengaduan' => $pengaduan
            ]
        );

        $pdf->setPaper('A4', 'portrait');

        $pdfContent = $pdf->output();

        $fileName =
            'Pengaduan-' .
            $pengaduan->id .
            '.pdf';


        /*
        |--------------------------------------------------------------------------
        | NORMALISASI NOMOR WHATSAPP
        |--------------------------------------------------------------------------
        */

        $nomorWhatsApp = preg_replace(
            '/[^0-9]/',
            '',
            $pengaduan->telepon
        );

        if (str_starts_with($nomorWhatsApp, '0')) {

            $nomorWhatsApp =
                '62' .
                substr($nomorWhatsApp, 1);

        }


        /*
        |--------------------------------------------------------------------------
        | KIRIM PDF LANGSUNG KE WHATSAPP CLOUD API
        |--------------------------------------------------------------------------
        */

        $whatsappApiVersion = env('WHATSAPP_API_VERSION', 'v23.0');
        $whatsappPhoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');
        $whatsappAccessToken = env('WHATSAPP_ACCESS_TOKEN');

        if (!$whatsappPhoneNumberId || !$whatsappAccessToken) {
            throw new \RuntimeException(
                'WHATSAPP_PHONE_NUMBER_ID atau WHATSAPP_ACCESS_TOKEN belum diisi di file .env.'
            );
        }

        $whatsappApiUrl = "https://graph.facebook.com/{$whatsappApiVersion}/{$whatsappPhoneNumberId}";

        Log::info('WhatsApp Cloud API PDF', [
            'filename' => $fileName,
            'size' => strlen($pdfContent),
            'size_kb' => round(strlen($pdfContent) / 1024, 2),
            'mime' => 'application/pdf',
        ]);

        $mediaResponse = Http::timeout(60)
            ->withToken($whatsappAccessToken)
            ->attach(
                'file',
                $pdfContent,
                $fileName,
                ['Content-Type' => 'application/pdf']
            )
            ->post(
                "{$whatsappApiUrl}/media",
                [
                    'messaging_product' => 'whatsapp',
                    'type' => 'application/pdf',
                ]
            );

        $mediaData = $mediaResponse->json();

        Log::info('WhatsApp Cloud API Media Response', [
            'pengaduan_id' => $pengaduan->id,
            'response' => $mediaData,
            'http_status' => $mediaResponse->status(),
        ]);

        if (!$mediaResponse->successful() || empty($mediaData['id'])) {
            throw new \RuntimeException(
                'Gagal upload PDF ke WhatsApp Cloud API: ' . $mediaResponse->body()
            );
        }

        $response = Http::timeout(60)
            ->withToken($whatsappAccessToken)
            ->post(
                "{$whatsappApiUrl}/messages",
                [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $nomorWhatsApp,
                    'type' => 'document',
                    'document' => [
                        'id' => $mediaData['id'],
                        'caption' =>
                            "Halo {$pengaduan->nama}, terima kasih telah menyampaikan " .
                            "pengaduan layanan kepada BPMSPH. Berikut bukti Form Pengaduan " .
                            "Layanan Anda.",
                        'filename' => $fileName,
                    ],
                ]
            );


        /*
        |--------------------------------------------------------------------------
        | CEK RESPONSE WHATSAPP CLOUD API
        |--------------------------------------------------------------------------
        */

        $fonnteResponse = $response->json();


        Log::info(
            'WhatsApp Cloud API Response',
            [
                'pengaduan_id' =>
                    $pengaduan->id,

                'response' =>
                    $fonnteResponse,

                'http_status' =>
                    $response->status()
            ]
        );


        if (
            $response->successful() &&
            !empty($fonnteResponse['messages'][0]['id'])
        ) {

            $whatsappBerhasil = true;

        }


    } catch (\Throwable $e) {

        Log::error(
            'Gagal mengirim email/WhatsApp',
            [
                'pengaduan_id' =>
                    $pengaduan->id,

                'error' =>
                    $e->getMessage()
            ]
        );

    }


    /*
    |--------------------------------------------------------------------------
    | PESAN KE USER
    |--------------------------------------------------------------------------
    */

    if ($emailBerhasil && $whatsappBerhasil) {

        return back()->with(
            'success',
            'Pengaduan berhasil dikirim. ' .
            'Bukti pengaduan telah dikirim ke email dan WhatsApp Anda.'
        );

    }


    if ($emailBerhasil && !$whatsappBerhasil) {

        return back()->with(
            'warning',
            'Pengaduan berhasil dikirim dan email berhasil diterima, ' .
            'tetapi PDF gagal dikirim ke WhatsApp.'
        );

    }


    if (!$emailBerhasil && $whatsappBerhasil) {

        return back()->with(
            'warning',
            'Pengaduan berhasil dikirim dan PDF berhasil dikirim ke WhatsApp, ' .
            'tetapi email gagal dikirim.'
        );

    }


    return back()->with(
        'warning',
        'Pengaduan berhasil disimpan, tetapi email dan WhatsApp gagal dikirim.'
    );
}


    /**
     * Data Pengaduan Admin
     */
    public function adminIndex()
    {
        $pengaduans = Pengaduan::latest()->paginate(10);

        return view(
            'admin.pengaduan.index',
            compact('pengaduans')
        );
    }


    /**
     * Detail
     */
    public function show(Pengaduan $pengaduan)
    {
        return view(
            'admin.pengaduan.show',
            compact('pengaduan')
        );
    }


    /**
     * Update Status
     */
    public function updateStatus(
        Request $request,
        Pengaduan $pengaduan
    ) {

        $request->validate([
            'status' => 'required|in:baru,diproses,selesai'
        ]);

        $pengaduan->update([
            'status' => $request->status
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Status berhasil diperbarui.'
            );
    }


    /**
     * Download PDF
     */
    public function downloadPdf(
        Pengaduan $pengaduan
    ) {

        $pdf = Pdf::loadView(
            'admin.pengaduan.pdf',
            compact('pengaduan')
        );

        return $pdf->download(
            'Pengaduan-' .
            $pengaduan->nama .
            '.pdf'
        );
    }
}