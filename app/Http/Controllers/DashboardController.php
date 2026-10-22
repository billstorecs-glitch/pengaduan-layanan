<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================
        // CARD
        // ==========================

        $total = Pengaduan::count();

        $baru = Pengaduan::where('status','baru')->count();

        $diproses = Pengaduan::where('status','diproses')->count();

        $selesai = Pengaduan::where('status','selesai')->count();

                // ==========================
        // GRAFIK HARIAN (30 hari terakhir)
        // ==========================

        $harianLabel = [];
        $harianData = [];

        for ($i = 29; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i);

            $harianLabel[] = $tanggal->translatedFormat('d M');

            $harianData[] = Pengaduan::whereDate('created_at', $tanggal->toDateString())->count();
        }

                // ==========================
        // GRAFIK MINGGUAN (12 minggu terakhir)
        // ==========================

        $mingguanLabel = [];
        $mingguanData = [];

        for ($i = 11; $i >= 0; $i--) {
            $awalMinggu = Carbon::now()->subWeeks($i)->startOfWeek();
            $akhirMinggu = Carbon::now()->subWeeks($i)->endOfWeek();

            $mingguanLabel[] = $awalMinggu->translatedFormat('d M');

            $mingguanData[] = Pengaduan::whereBetween('created_at', [
                $awalMinggu->startOfDay(),
                $akhirMinggu->endOfDay()
            ])->count();
        }

        // ==========================
        // GRAFIK BULANAN
        // ==========================

        $dataChart = [];

        for($i=1;$i<=12;$i++){

            $dataChart[] = Pengaduan::whereYear(
                'created_at',
                Carbon::now()->year
            )
            ->whereMonth('created_at',$i)
            ->count();

        }



        // ==========================
        // STATUS DISTRIBUSI
        // ==========================

        $statusLabel = ['Baru','Diproses','Selesai'];

        $statusData = [$baru, $diproses, $selesai];


        // ==========================
        // GRAFIK TREN
        // ==========================

$trendLabel=[];

        $trendData=[];

        for($i=5;$i>=0;$i--){

            $bulan=Carbon::now()->subMonths($i);

            $trendLabel[]=$bulan->translatedFormat('M Y');

            $trendData[]=Pengaduan::whereYear(
                    'created_at',
                    $bulan->year
                )
                ->whereMonth(
                    'created_at',
                    $bulan->month
                )
                ->count();

        }

            return view('admin.dashboard',[
            'total'=>$total,
            'baru'=>$baru,
            'diproses'=>$diproses,
            'selesai'=>$selesai,
            'harianLabel'=>$harianLabel,
            'harianData'=>$harianData,
            'mingguanLabel'=>$mingguanLabel,
            'mingguanData'=>$mingguanData,
            'dataChart'=>$dataChart,
            'statusLabel'=>$statusLabel,
            'statusData'=>$statusData,
            'trendLabel'=>$trendLabel,
            'trendData'=>$trendData
        ]);
    }
}