<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\PengaduanDikirim;
use App\Mail\JawabanPengaduanDikirim;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Mail;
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


    } catch (\Throwable $e) {

        Log::error(
            'Gagal mengirim email pengaduan',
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

    if ($emailBerhasil) {
        return back()->with(
            'success',
            'Pengaduan berhasil dikirim dan bukti pengaduan telah dikirim ke email Anda.'
        );
    }

    return back()->with(
        'warning',
        'Pengaduan berhasil disimpan, tetapi email gagal dikirim.'
    );
}


    /**
     * Data Pengaduan Admin
     */
public function adminIndex()
{
    $query = Pengaduan::query();

    // Admin melihat semua pengaduan.
    // Kepala bagian hanya melihat pengaduan miliknya.
    if (auth()->user()->role !== 'admin') {
        $query->where('kepala_id', auth()->id());
    }

    $pengaduans = $query->latest()->paginate(10);

    return view(
        'admin.pengaduan.index',
        compact('pengaduans')
    );
}

public function exportExcel()
{
    abort_unless(auth()->user()->role === 'admin', 403);

    $pengaduans = Pengaduan::query()
        ->select(['nama', 'instansi', 'kategori', 'created_at'])
        ->latest()
        ->get();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Data Pengaduan');
    $sheet->fromArray(['No', 'Nama', 'Instansi', 'Kategori', 'Tanggal'], null, 'A1');

    foreach ($pengaduans as $index => $pengaduan) {
        $row = $index + 2;
        $sheet->setCellValue("A{$row}", $index + 1);
        $sheet->setCellValueExplicit("B{$row}", (string) $pengaduan->nama, DataType::TYPE_STRING);
        $sheet->setCellValueExplicit("C{$row}", (string) $pengaduan->instansi, DataType::TYPE_STRING);
        $sheet->setCellValueExplicit("D{$row}", (string) $pengaduan->kategori, DataType::TYPE_STRING);
        $sheet->setCellValueExplicit(
            "E{$row}",
            $pengaduan->created_at->format('d M Y'),
            DataType::TYPE_STRING
        );
    }

    $lastRow = max(1, $pengaduans->count() + 1);
    $sheet->getStyle('A1:E1')->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '5B2C83'],
        ],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet->getStyle("A1:E{$lastRow}")
        ->getAlignment()
        ->setVertical(Alignment::VERTICAL_CENTER);
    $sheet->getStyle("A2:A{$lastRow}")
        ->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("E2:E{$lastRow}")
        ->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

    foreach (['A' => 8, 'B' => 28, 'C' => 28, 'D' => 24, 'E' => 18] as $column => $width) {
        $sheet->getColumnDimension($column)->setWidth($width);
    }

    $sheet->getRowDimension(1)->setRowHeight(24);
    $sheet->freezePane('A2');
    $sheet->setAutoFilter("A1:E{$lastRow}");

    return response()->streamDownload(
        static function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        },
        'Data-Pengaduan-BPMSPH.xlsx',
        ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
    );
}


    /**
     * Detail
     */
public function show(Pengaduan $pengaduan)
{
    abort_unless(
        auth()->user()->role === 'admin' ||
        (int) $pengaduan->kepala_id === (int) auth()->id(),
        403
    );

    $kepalaBagian = collect();

    if (auth()->user()->role === 'admin') {
        $kepalaBagian = User::where('role', 'kepala')
            ->orderBy('username')
            ->get();
    }

    return view(
        'admin.pengaduan.show',
        compact('pengaduan', 'kepalaBagian')
    );
}

public function teruskan(Request $request, Pengaduan $pengaduan)
{
    abort_unless(auth()->user()->role === 'admin', 403);

    $validated = $request->validate([
        'kepala_id' => ['required', 'integer', 'exists:users,id'],
    ]);

    $kepala = User::where('role', 'kepala')
        ->findOrFail($validated['kepala_id']);

    $pengaduan->update([
        'kepala_id' => $kepala->id,
        'status' => $pengaduan->jawaban ? 'selesai' : 'diproses',
    ]);

    return back()->with(
        'success',
        'Pengaduan berhasil diteruskan kepada ' . $kepala->username . '.'
    );
}


public function jawab(Request $request, Pengaduan $pengaduan)
{
    abort_unless(
        auth()->user()->role === 'kepala' &&
        (int) $pengaduan->kepala_id === (int) auth()->id(),
        403
    );

    if ($pengaduan->jawaban) {
        return back()->with('success', 'Pengaduan ini sudah dijawab.');
    }

    $validated = $request->validate([
        'jawaban' => ['required', 'string', 'min:5'],
    ]);

    $pengaduan->update([
        'jawaban' => $validated['jawaban'],
        'dijawab_at' => now(),
        'status' => 'selesai',
    ]);

    try {
        Mail::to($pengaduan->email)
            ->send(new JawabanPengaduanDikirim($pengaduan));

    } catch (\Throwable $e) {

        Log::error('Gagal mengirim email jawaban pengaduan: ' . $e->getMessage());

        return back()->with(
            'success',
            'Jawaban berhasil disimpan, tetapi email gagal dikirim. Silakan periksa konfigurasi email.'
        );
    }

    return back()->with(
        'success',
        'Jawaban berhasil dikirim dan PDF telah dikirim ke email pelapor.'
    );
}


    /**
     * Download PDF
     */

public function downloadJawabanPdf(Pengaduan $pengaduan)
{
    abort_unless(
        auth()->user()->role === 'admin' ||
        (
            auth()->user()->role === 'kepala' &&
            (int) $pengaduan->kepala_id === (int) auth()->id()
        ),
        403
    );

    abort_if(!$pengaduan->jawaban, 404, 'Jawaban belum tersedia.');

    $pdf = Pdf::loadView(
        'admin.pengaduan.pdf-jawaban',
        ['pengaduan' => $pengaduan]
    );

    return $pdf->download(
        'Jawaban-Pengaduan-' . $pengaduan->id . '.pdf'
    );
}

public function downloadPdf(Pengaduan $pengaduan)
{
    abort_unless(
        auth()->user()->role === 'admin' ||
        (int) $pengaduan->kepala_id === (int) auth()->id(),
        403
    );

    $pdf = Pdf::loadView(
        'admin.pengaduan.pdf',
        compact('pengaduan')
    );

    return $pdf->download(
        'Pengaduan-' . $pengaduan->nama . '.pdf'
    );
}
}