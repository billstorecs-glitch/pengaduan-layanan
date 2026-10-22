@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="dashboard-container">

    <!-- HEADER -->

    <div class="dashboard-header">

        <div>

            <h2>Dashboard Admin</h2>

            <div class="live-status">

                <span class="live-dot"></span>

                <span>LIVE</span>

                <small id="liveText">Memuat data...</small>

            </div>

        </div>

        <div class="admin-box">

            <div class="admin-avatar">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div>

                <h5>{{ Auth::user()->name }}</h5>

                <span>Administrator</span>

            </div>

        </div>

    </div>



    <!-- CARD -->

    <div class="card-grid">

        <div class="dashboard-card">

            <div class="card-top">

                <div class="card-icon blue">

                    <i class="bi bi-file-earmark-text"></i>

                </div>

                <span class="badge-up">

                    Total

                </span>

            </div>

            <h2>{{ $total }}</h2>

            <p>Total Pengaduan</p>

        </div>



        <div class="dashboard-card">

            <div class="card-top">

                <div class="card-icon orange">

                    <i class="bi bi-clock-history"></i>

                </div>

                <span class="badge-up">

                    Baru

                </span>

            </div>

            <h2>{{ $baru }}</h2>

            <p>Menunggu Diproses</p>

        </div>



        <div class="dashboard-card">

            <div class="card-top">

                <div class="card-icon purple">

                    <i class="bi bi-arrow-repeat"></i>

                </div>

                <span class="badge-up">

                    Progress

                </span>

            </div>

            <h2>{{ $diproses }}</h2>

            <p>Sedang Diproses</p>

        </div>



        <div class="dashboard-card">

            <div class="card-top">

                <div class="card-icon green">

                    <i class="bi bi-check-circle"></i>

                </div>

                <span class="badge-up">

                    Done

                </span>

            </div>

            <h2>{{ $selesai }}</h2>

            <p>Pengaduan Selesai</p>

        </div>

    </div>



    <!-- GRAFIK -->

<div class="chart-card">
    <div class="chart-header">
        <div>
            <h4>Grafik Pengaduan</h4>
            <small id="grafikSubtitle">Jumlah pengaduan per hari, 30 hari terakhir</small>
        </div>
        <div class="tabs-grafik" id="tabsGrafik" style="display:flex;gap:4px;background:#faf7fd;border:1px solid #e5d9f5;border-radius:9px;padding:3px;">
            <button class="active" data-view="harian" style="border:none;background:transparent;font-size:11.5px;font-weight:600;color:#6b5b80;padding:6px 11px;border-radius:7px;cursor:pointer;">Harian</button>
            <button data-view="mingguan" style="border:none;background:transparent;font-size:11.5px;font-weight:600;color:#6b5b80;padding:6px 11px;border-radius:7px;cursor:pointer;">Mingguan</button>
            <button data-view="bulanan" style="border:none;background:transparent;font-size:11.5px;font-weight:600;color:#6b5b80;padding:6px 11px;border-radius:7px;cursor:pointer;">Bulanan</button>
        </div>
    </div>
    <canvas id="chartBulanan"></canvas>
</div>

<div class="chart-card">
    <div class="chart-header">
        <div>
            <h4>Status Pengaduan</h4>
            <small>Distribusi status pengaduan</small>
        </div>
    </div>
    <div style="max-width:220px;margin:0 auto;">
    <canvas id="chartStatus"></canvas>
</div>
<div id="legendStatus" style="display:flex;gap:14px;margin-top:12px;flex-wrap:wrap;justify-content:center;"></div>
    </div>

    <!-- TREN -->

    <div class="chart-card trend-card">

        <div class="chart-header">

            <div>

                <h4>Tren Pengaduan</h4>

                <small>Perbandingan jumlah pengaduan setiap bulan</small>

            </div>

        </div>

        <canvas id="chartTrend"></canvas>

    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

document.addEventListener('DOMContentLoaded', function () {

    const views = {
        harian: { label: @json($harianLabel), data: @json($harianData), subtitle: 'Jumlah pengaduan per hari, 30 hari terakhir' },
        mingguan: { label: @json($mingguanLabel), data: @json($mingguanData), subtitle: 'Jumlah pengaduan per minggu, 12 minggu terakhir' },
        bulanan: { label: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], data: @json($dataChart), subtitle: 'jumlah pengaduan per bulan' }
    };

    function gradientFill(ctx) {
        const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 240);
        g.addColorStop(0, 'rgba(91,44,131,0.22)');
        g.addColorStop(1, 'rgba(91,44,131,0)');
        return g;
    }

    // Grafik Pengaduan (default: harian)
    const chartBulanan = new Chart(document.getElementById('chartBulanan'), {
        type: 'line',
        data: {
            labels: views.harian.label,
            datasets: [{
                label: 'Jumlah Pengaduan',
                data: views.harian.data,
                borderColor: '#5B2C83',
                borderWidth: 2.5,
                pointRadius: 0,
                pointHoverRadius: 4,
                tension: 0.35,
                fill: true,
                backgroundColor: gradientFill
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#3B1E56', padding: 10, cornerRadius: 10 }
            },
            scales: {
                x: { grid: { display: false }, ticks: { maxTicksLimit: 8 } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1EDFB' } }
            }
        }
    });

    // Switch tab harian/mingguan/bulanan
    const tabButtons = document.querySelectorAll('#tabsGrafik button');
    tabButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            tabButtons.forEach(b => {
                b.classList.remove('active');
                b.style.background = 'transparent';
                b.style.color = '#6b5b80';
            });
            this.classList.add('active');
            this.style.background = '#5B2C83';
            this.style.color = '#fff';

            const view = views[this.dataset.view];
            chartBulanan.data.labels = view.label;
            chartBulanan.data.datasets[0].data = view.data;
            chartBulanan.update();
            document.getElementById('grafikSubtitle').innerText = view.subtitle;
        });
    });
    // set style tombol aktif pertama kali
    document.querySelector('#tabsGrafik button.active').style.background = '#5B2C83';
    document.querySelector('#tabsGrafik button.active').style.color = '#fff';

    // Status Pengaduan (lingkaran sempurna, legend custom)
    const statusColors = ['#D97706','#7C3AED','#16A34A'];
    const statusLabels = @json($statusLabel);
    const statusValues = @json($statusData);

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusValues,
                backgroundColor: statusColors,
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#3B1E56' }
            }
        }
    });

    const legendStatus = document.getElementById('legendStatus');
    const totalStatus = statusValues.reduce((a, b) => a + b, 0);
    statusLabels.forEach((label, i) => {
        const percent = totalStatus ? Math.round((statusValues[i] / totalStatus) * 100) : 0;
        legendStatus.innerHTML += `
            <div style="display:flex;align-items:center;gap:7px;font-size:11.5px;color:#6b5b80;">
                <span style="width:9px;height:9px;border-radius:3px;background:${statusColors[i]};display:inline-block;"></span>
                ${label} · ${percent}%
            </div>`;
    });

    // Tren Pengaduan
    new Chart(document.getElementById('chartTrend'), {
        type: 'line',
        data: {
            labels: @json($trendLabel),
            datasets: [{
                label: 'Pengaduan',
                data: @json($trendData),
                borderColor: '#5B2C83',
                borderWidth: 2.5,
                pointRadius: 0,
                pointHoverRadius: 4,
                tension: 0.35,
                fill: true,
                backgroundColor: gradientFill
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#3B1E56', padding: 10, cornerRadius: 10 }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1EDFB' } }
            }
        }
    });

    document.getElementById('liveText').textContent = 'Data terbaru';
});
</script>
@endpush