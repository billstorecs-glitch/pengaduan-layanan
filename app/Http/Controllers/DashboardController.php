<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->isSuperAdmin()) {
            $animateCharts = !session()->has('super_dashboard_charts_seen');
            session()->put('super_dashboard_charts_seen', true);

            return view('admin.super-dashboard', compact('animateCharts'));
        }

        return view('admin.dashboard', $this->dashboardData());
    }

    public function stats()
    {
        return response()->json($this->dashboardData());
    }

    private function dashboardData(): array
    {
        $user = Auth::user();

        // Admin melihat semua pengaduan.
        // Kepala bagian hanya melihat pengaduan miliknya.
        $query = Pengaduan::query();

        if (!$user->isPengaduanAdmin()) {
            $query->where('kepala_id', $user->id);
        }

        // CARD
        $total = (clone $query)->count();
        $baru = (clone $query)->forWorkflowStatus('baru')->count();
        $diproses = (clone $query)->forWorkflowStatus('diproses')->count();
        $selesai = (clone $query)->forWorkflowStatus('selesai')->count();

        if ($user->role === 'kepala') {
            $baru += $diproses;
            $diproses = 0;
        }

        // GRAFIK HARIAN
        $harianLabel = [];
        $harianData = [];

        for ($i = 29; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i);

            $harianLabel[] = $tanggal->translatedFormat('d M');

            $harianData[] = (clone $query)
                ->whereDate('created_at', $tanggal->toDateString())
                ->count();
        }

        // GRAFIK MINGGUAN
        $mingguanLabel = [];
        $mingguanData = [];

        for ($i = 11; $i >= 0; $i--) {
            $awalMinggu = Carbon::now()->subWeeks($i)->startOfWeek();
            $akhirMinggu = Carbon::now()->subWeeks($i)->endOfWeek();

            $mingguanLabel[] = $awalMinggu->translatedFormat('d M');

            $mingguanData[] = (clone $query)
                ->whereBetween('created_at', [
                    $awalMinggu->copy()->startOfDay(),
                    $akhirMinggu->copy()->endOfDay()
                ])
                ->count();
        }

        // GRAFIK BULANAN
        $dataChart = [];
        $bulananLabel = [];

        for ($i = 1; $i <= 12; $i++) {
            $bulananLabel[] = Carbon::createFromDate(Carbon::now()->year, $i, 1)
                ->translatedFormat('M');
            $dataChart[] = (clone $query)
                ->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)
                ->count();
        }

        // STATUS DISTRIBUSI
        $statusLabel = $user->isPengaduanAdmin()
            ? ['Baru', 'Diproses', 'Selesai']
            : ['Baru', 'Selesai'];
        $statusData = $user->isPengaduanAdmin()
            ? [$baru, $diproses, $selesai]
            : [$baru, $selesai];

        // GRAFIK KATEGORI PENGADUAN
        $kategori = (clone $query)
            ->selectRaw('kategori, COUNT(*) as jumlah')
            ->whereNotNull('kategori')
            ->where('kategori', '<>', '')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        $kategoriLabel = $kategori->pluck('kategori');
        $kategoriData = $kategori->pluck('jumlah');

        return [
            'total' => $total,
            'baru' => $baru,
            'diproses' => $diproses,
            'selesai' => $selesai,
            'harianLabel' => $harianLabel,
            'harianData' => $harianData,
            'mingguanLabel' => $mingguanLabel,
            'mingguanData' => $mingguanData,
            'bulananLabel' => $bulananLabel,
            'dataChart' => $dataChart,
            'statusLabel' => $statusLabel,
            'statusData' => $statusData,
            'kategoriLabel' => $kategoriLabel,
            'kategoriData' => $kategoriData,
        ];
    }
}