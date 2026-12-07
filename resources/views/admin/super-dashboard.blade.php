@extends('layouts.admin')

@section('title', 'Dashboard Super Admin BPMSPH')

@section('content')
<style>
    .super-dashboard {
        display: grid;
        gap: 20px;
        padding: 24px;
        background: #f2f6fc;
        color: #17243b;
        font-family: Inter, sans-serif;
    }

    .super-dashboard__header,
    .super-dashboard__section-heading,
    .super-dashboard__chart-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .super-dashboard h1,
    .super-dashboard h2,
    .super-dashboard h3,
    .super-dashboard p {
        margin-top: 0;
    }

    .super-dashboard h1,
    .super-dashboard h2,
    .super-dashboard h3 {
        color: #15365f;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 750;
    }

    .super-dashboard h1 { margin-bottom: 6px; font-size: 22px; }
    .super-dashboard h2 { margin-bottom: 6px; font-size: 17px; }
    .super-dashboard h3 { margin-bottom: 4px; font-size: 14px; }
    .super-dashboard__muted { margin-bottom: 0; color: #64748b; font-size: 12px; }

    .super-dashboard__stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .super-dashboard__charts {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .super-dashboard__panel,
    .super-dashboard__stat {
        min-width: 0;
        border: 1px solid #dce7f5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(11, 63, 120, .05);
    }

    .super-dashboard__panel {
        padding: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .super-dashboard__stat { padding: 15px; display: flex; flex-direction: column; }

    .super-dashboard__stat-label {
        margin-bottom: 6px;
        color: #64748b;
        font-size: 11.5px;
    }

    .super-dashboard__stat-value {
        color: #0b4f9e;
        font: 800 22px 'Plus Jakarta Sans', sans-serif;
    }

    .super-dashboard__chart-heading {
        margin-bottom: 10px;
    }


.super-dashboard__canvas {
    position: relative;
    width: 100%;
    height: 170px;
    min-height: 170px;
    max-height: 170px;
    flex: 0 0 170px;
}

.super-dashboard__canvas canvas {
    display: block;
    width: 100% !important;
    height: 100% !important;
}


    .super-dashboard__canvas canvas {
        display: block;
        width: 100% !important;
        height: 100% !important;
    }

.super-dashboard__tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 8px;
    }
    .super-dashboard__tabs button {
        padding: 6px 10px;
        border: 1px solid #dce7f5;
        border-radius: 7px;
        background: #fff;
        color: #315275;
        font: 600 11px Inter, sans-serif;
        cursor: pointer;
    }
    .super-dashboard__tabs button:hover { border-color: #0b4f9e; color: #0b4f9e; }
    .super-dashboard__tabs button[aria-pressed="true"] { border-color: #0b4f9e; background: #0b4f9e; color: #fff; }

    .super-dashboard__error { color: #a52c2c; font-size: 11.5px; margin-top: 6px; }

    @media (max-width: 1100px) {
        .super-dashboard { padding: 18px 14px; }
        .super-dashboard__stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 760px) {
        .super-dashboard__charts { grid-template-columns: minmax(0, 1fr); }
        .super-dashboard__header,
        .super-dashboard__chart-heading { flex-direction: column; }
        .super-dashboard__canvas { height: 210px; }
    }

    @media (max-width: 420px) {
        .super-dashboard { padding: 14px 10px; }
        .super-dashboard__stats { gap: 8px; }
        .super-dashboard__stat { padding: 12px; }
        .super-dashboard__stat-value { font-size: 19px; }
        .super-dashboard__panel { padding: 12px; }
    }

    /* Mobile: stack stats & charts vertically */
@media (max-width: 760px) {
    .super-dashboard__canvas {
        height: 180px;
        min-height: 180px;
        max-height: 180px;
        flex: 0 0 180px;
    }
}

/* Khusus grafik kategori Pengaduan */
.super-dashboard__canvas--pengaduan-category {
    height: 280px;
    min-height: 280px;
    max-height: 280px;
    flex: 0 0 280px;
}

/* PEMISAH KELOMPOK DASHBOARD */
.super-dashboard__group {
    margin-top: 42px;
    padding-top: 28px;
    border-top: 2px solid #e7deef;
}

.super-dashboard__group--pakta {
    margin-top: 52px;
    padding-top: 32px;
    border-top: 3px solid #5B2C83;
}

.super-dashboard__group-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding: 0 0 18px;
    border-bottom: 1px solid #eee7f4;
}

.super-dashboard__group-heading h2 {
    margin: 6px 0;
    color: #442063;
    font-size: 22px;
    font-weight: 700;
}

.super-dashboard__group-label {
    display: inline-block;
    color: #7b5798;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.super-dashboard__group-heading p {
    margin: 4px 0 0;
}

.super-dashboard__group .super-dashboard__charts {
    margin-top: 0;
}

.super-dashboard__rekap {
    margin-top: 24px;
}

@media (max-width: 768px) {
    .super-dashboard__group {
        margin-top: 30px;
        padding-top: 22px;
    }

    .super-dashboard__group--pakta {
        margin-top: 38px;
    }

    .super-dashboard__group-heading h2 {
        font-size: 19px;
    }
}

/* Ukuran grafik Pakta agar lebih proporsional */
.super-dashboard__group--pakta .super-dashboard__canvas {
    height: 240px;
    max-height: 240px;
}

.super-dashboard__group--pakta .super-dashboard__panel {
    padding: 18px;
}

.super-dashboard__group--pakta .super-dashboard__chart-heading h2 {
    font-size: 16px;
}

.super-dashboard__group--pakta .super-dashboard__muted {
    font-size: 12px;
}

@media (max-width: 768px) {
    .super-dashboard__group--pakta .super-dashboard__canvas {
        height: 200px;
        max-height: 200px;
    }
}
.super-dashboard__canvas--pengaduan-category {
    height: 280px;
    min-height: 280px;
    max-height: 280px;
    flex: 0 0 280px;
}
</style>

<main class="super-dashboard">
    <header class="super-dashboard__header">
        <div>
            <h1>Dashboard Super Admin</h1>
            <p class="super-dashboard__muted">Ringkasan dan statistik seluruh layanan BPMSPH.</p>
        </div>
    </header>

    <section class="super-dashboard__section" aria-labelledby="pakta-summary-title">
        <div class="super-dashboard__section-heading">
            <div>
                <h2 id="pakta-summary-title">Ringkasan Pakta Integritas</h2>
                <p class="super-dashboard__muted">Statistik pengunjung dan pengisian Pakta.</p>
            </div>
        </div>
        <div class="super-dashboard__stats">
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Total kunjungan bulan ini</div><div class="super-dashboard__stat-value" id="superPaktaVisitsMonth">—</div></article>
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Total pengisi Pakta</div><div class="super-dashboard__stat-value" id="superPaktaForms">—</div></article>
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Pengunjung hari ini</div><div class="super-dashboard__stat-value" id="superPaktaVisitsToday">—</div></article>
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Rasio pengunjung ke pengisi</div><div class="super-dashboard__stat-value" id="superPaktaRatio">—</div></article>
        </div>
    </section>

    <section class="super-dashboard__section" aria-labelledby="pengaduan-summary-title">
        <div>
            <h2 id="pengaduan-summary-title">Ringkasan Pengaduan</h2>
            <p class="super-dashboard__muted">Jumlah dan status pengaduan yang dikelola.</p>
        </div>
        <div class="super-dashboard__stats">
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Total Pengaduan</div><div class="super-dashboard__stat-value" id="superPengaduanTotal">—</div></article>
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Baru</div><div class="super-dashboard__stat-value" id="superPengaduanNew">—</div></article>
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Sedang Diproses</div><div class="super-dashboard__stat-value" id="superPengaduanProgress">—</div></article>
            <article class="super-dashboard__stat"><div class="super-dashboard__stat-label">Selesai</div><div class="super-dashboard__stat-value" id="superPengaduanDone">—</div></article>
        </div>
    </section>


    {{-- BAGIAN PENGELOLAAN PENGADUAN --}}
    <section>
            <div>
                <h2>Pengelolaan Pengaduan</h2>
                <p class="super-dashboard__muted">
                    Statistik dan kategori pengaduan masyarakat.
                </p>
            </div>

        <div class="super-dashboard__charts">
            <article class="super-dashboard__panel">
                <div class="super-dashboard__chart-heading">
                    <div>
                        <h2>Statistik Pengaduan</h2>
                        <p id="superPengaduanSubtitle" class="super-dashboard__muted">
                            Jumlah pengaduan per hari, 30 hari terakhir
                        </p>
                    </div>
                    <div class="super-dashboard__tabs" id="superPengaduanTabs">
                        <button type="button" data-period="harian" aria-pressed="true">Harian</button>
                        <button type="button" data-period="mingguan" aria-pressed="false">Mingguan</button>
                        <button type="button" data-period="bulanan" aria-pressed="false">Bulanan</button>
                    </div>
                </div>
                <div class="super-dashboard__canvas">
                    <canvas id="superPengaduanTrend"></canvas>
                </div>
                <p id="superPengaduanError" class="super-dashboard__error" hidden>
                    Data statistik Pengaduan belum dapat dimuat.
                </p>
            </article>

            <article class="super-dashboard__panel">
                <div class="super-dashboard__chart-heading">
                    <div>
                        <h2>Kategori Pengaduan</h2>
                        <p class="super-dashboard__muted">
                            Jumlah pengaduan berdasarkan kategori
                        </p>
                    </div>
                </div>
<div class="super-dashboard__canvas super-dashboard__canvas--pengaduan-category">
    <canvas id="superPengaduanCategory"></canvas>
</div>
            </article>
        </div>
    </section>

    {{-- BAGIAN PAKTA INTEGRITAS --}}
            <div>
                <h2>Pakta Integritas</h2>
                <p class="super-dashboard__muted">
                    Statistik kunjungan, pengisi, dan hasil penilaian Pakta Integritas.
                </p>
            </div>

        <div class="super-dashboard__charts">
            <article class="super-dashboard__panel">
                <div class="super-dashboard__chart-heading">
                    <div>
                        <h2>Tren Pengunjung dan Pengisi</h2>
                        <p class="super-dashboard__muted">
                            Perbandingan kunjungan dan pengisi per bulan, 6 bulan terakhir
                        </p>
                    </div>
                </div>
                <div class="super-dashboard__canvas">
                    <canvas id="superPaktaTrend"></canvas>
                </div>
                <p id="superPaktaError" class="super-dashboard__error" hidden>
                    Data statistik Pakta belum dapat dimuat.
                </p>
            </article>

            <article class="super-dashboard__panel">
                <div class="super-dashboard__chart-heading">
                    <div>
                        <h2>Grafik Kunjungan Pakta</h2>
                        <p id="superPaktaVisitSubtitle" class="super-dashboard__muted">
                            Jumlah pengunjung per hari, 30 hari terakhir
                        </p>
                    </div>
                    <div class="super-dashboard__tabs" id="superPaktaVisitTabs">
                        <button type="button" data-period="harian" aria-pressed="true">Harian</button>
                        <button type="button" data-period="mingguan" aria-pressed="false">Mingguan</button>
                        <button type="button" data-period="bulanan" aria-pressed="false">Bulanan</button>
                    </div>
                </div>
                <div class="super-dashboard__canvas">
                    <canvas id="superPaktaVisits"></canvas>
                </div>
            </article>

            <article class="super-dashboard__panel">
                <div class="super-dashboard__chart-heading">
                    <div>
                        <h2>Pengisi per Kepentingan</h2>
                        <p class="super-dashboard__muted">
                            Distribusi kategori kepentingan pengisi Pakta
                        </p>
                    </div>
                </div>
                <div class="super-dashboard__canvas">
                    <canvas id="superPaktaCategory"></canvas>
                </div>
                <div id="superPaktaLegend"></div>
            </article>

            <article class="super-dashboard__panel">
                <div class="super-dashboard__chart-heading">
                    <div>
                        <h2>Nilai Penilaian per Kategori</h2>
                        <p class="super-dashboard__muted">
                            Rata-rata skor penilaian (skala 1–3)
                        </p>
                    </div>
                </div>
                <div class="super-dashboard__canvas">
                    <canvas id="superPaktaScores"></canvas>
                </div>
                <p id="superPaktaTopRated" class="super-dashboard__muted">
                    Belum ada data penilaian.
                </p>
            </article>
        </div>

        <article class="super-dashboard__panel super-dashboard__rekap">
            <div class="super-dashboard__chart-heading">
                <div>
                    <h2>Rekapitulasi Hasil Penilaian</h2>
                    <p class="super-dashboard__muted">
                        Rata-rata nilai akhir berdasarkan kategori kepentingan
                    </p>
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%;min-width:600px;border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th>Kategori Kepentingan</th>
                            <th>Jumlah Dinilai</th>
                            <th>Rata-rata Nilai Akhir</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody id="superPaktaRekap">
                        <tr><td colspan="4">Memuat data penilaian...</td></tr>
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</main>  
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const format = value => Number(value || 0).toLocaleString('id-ID');
    const allowInitialChartAnimation = @json($animateCharts ?? false);

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        animation: allowInitialChartAnimation ? { duration: 600 } : false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { usePointStyle: true, boxWidth: 8, padding: 12 }
            },
            tooltip: {
                backgroundColor: '#15365f',
                padding: 10,
                cornerRadius: 8
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { maxTicksLimit: 7, autoSkip: true } },
            y: {
                beginAtZero: true,
                ticks: { precision: 0 },
                grid: { color: '#eef4fb' }
            }
        }
    };

    const paktaTrend = new Chart(
        document.getElementById('superPaktaTrend'),
        {
            type: 'bar',
            data: { labels: [], datasets: [] },
            options: chartOptions
        }
    );

    const pengaduanTrend = new Chart(
        document.getElementById('superPengaduanTrend'),
        {
            type: 'line',
            data: { labels: [], datasets: [] },
            options: {
                ...chartOptions,
                plugins: {
                    ...chartOptions.plugins,
                    legend: { display: false }
                },
                elements: {
                    line: { tension: 0.3 },
                    point: { radius: 0, hoverRadius: 4 }
                }
            }
        }
    );

    // Grafik kunjungan Pakta
    const paktaVisitsChart = new Chart(
        document.getElementById('superPaktaVisits'),
        {
            type: 'line',
            data: { labels: [], datasets: [] },
            options: {
                ...chartOptions,
                plugins: {
                    ...chartOptions.plugins,
                    legend: { display: false }
                }
            }
        }
    );

    // Grafik pengisi berdasarkan kepentingan
    const paktaCategoryChart = new Chart(
        document.getElementById('superPaktaCategory'),
        {
            type: 'doughnut',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: [
                        '#0B3D78', '#0B4F9E', '#2E7DD1',
                        '#7FB2E8', '#C7DEF6', '#4777B8'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
options: {
    responsive: true,
    maintainAspectRatio: false,
    animation: allowInitialChartAnimation ? { duration: 600 } : false,
    plugins: {
        ...chartOptions.plugins,
        legend: { display: false }
    }
}
        }
    );

    // Grafik nilai penilaian per kategori Pakta
    const paktaScoresChart = new Chart(
        document.getElementById('superPaktaScores'),
        {
            type: 'bar',
            data: { labels: [], datasets: [] },
            options: {
                ...chartOptions,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 3,
                        ticks: { stepSize: 1 },
                        grid: { color: '#eef4fb' }
                    },
                    y: { grid: { display: false } }
                },
                plugins: {
                    ...chartOptions.plugins,
                    legend: { display: false }
                }
            }
        }
    );

    // Grafik kategori Pengaduan
    const pengaduanCategoryChart = new Chart(
        document.getElementById('superPengaduanCategory'),
        {
            type: 'bar',
            data: { labels: [], datasets: [] },
            options: {
                ...chartOptions,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#EAF3FC' }
                    },
                    y: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    ...chartOptions.plugins,
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#3B1E56',
                        padding: 10,
                        cornerRadius: 10
                    }
                }
            }
        }
    );

    let pengaduanViews = {};
    let currentComplaintPeriod = 'harian';

    let paktaVisitViews = {};
    let currentPaktaVisitPeriod = 'harian';
    let paktaChartsLoaded = false;
    let pengaduanChartsLoaded = false;

    function buildPaktaWeeklyView(labels, values) {
        const weeklyLabels = [];
        const weeklyValues = [];

        for (let i = 0; i < labels.length; i += 7) {
            const end = Math.min(i + 7, labels.length);
            const total = values
                .slice(i, end)
                .reduce((sum, value) => sum + Number(value || 0), 0);

            weeklyLabels.push(`${labels[i]} - ${labels[end - 1]}`);
            weeklyValues.push(total);
        }

        return { labels: weeklyLabels, values: weeklyValues };
    }

    function updatePaktaVisitChart(animate = false) {
        const view = paktaVisitViews[currentPaktaVisitPeriod];
        if (!view) return;

        paktaVisitsChart.data.labels = view.labels;
        paktaVisitsChart.data.datasets = [{
            label: 'Jumlah Pengunjung',
            data: view.values,
            borderColor: '#0b4f9e',
            backgroundColor: 'rgba(11, 79, 158, 0.12)',
            borderWidth: 2.5,
            pointRadius: 0,
            pointHoverRadius: 4,
            fill: true,
            tension: 0.3
        }];

        paktaVisitsChart.update(animate ? 'default' : 'none');

        const subtitles = {
            harian: 'Jumlah pengunjung per hari, 30 hari terakhir',
            mingguan: 'Jumlah pengunjung per minggu',
            bulanan: 'Jumlah pengunjung per bulan'
        };

        document.getElementById('superPaktaVisitSubtitle').textContent =
            subtitles[currentPaktaVisitPeriod];

        document.querySelectorAll('#superPaktaVisitTabs button').forEach(button => {
            button.setAttribute(
                'aria-pressed',
                String(button.dataset.period === currentPaktaVisitPeriod)
            );
        });
    }

    document.getElementById('superPaktaVisitTabs').addEventListener('click', event => {
        const button = event.target.closest('button[data-period]');
        if (!button) return;

        currentPaktaVisitPeriod = button.dataset.period;
        updatePaktaVisitChart();
    });

    const tabs = document.getElementById('superPengaduanTabs');

    function setPressed(period) {
        tabs.querySelectorAll('button').forEach(button => {
            button.setAttribute(
                'aria-pressed',
                String(button.dataset.period === period)
            );
        });
    }

    function updateComplaintTrend(animate = false) {
        const view = pengaduanViews[currentComplaintPeriod];
        if (!view) return;

        pengaduanTrend.data.labels = view.labels;
        pengaduanTrend.data.datasets = [{
            label: 'Jumlah Pengaduan',
            data: view.values,
            borderColor: '#0b4f9e',
            backgroundColor: 'rgba(11, 79, 158, 0.12)',
            borderWidth: 2.5,
            pointRadius: 0,
            pointHoverRadius: 4,
            fill: true
        }];

        pengaduanTrend.update(animate ? 'default' : 'none');

        const subtitles = {
            harian: 'Jumlah pengaduan per hari, 30 hari terakhir',
            mingguan: 'Jumlah pengaduan per minggu, 12 minggu terakhir',
            bulanan: 'Jumlah pengaduan per bulan, tahun ini'
        };

        document.getElementById('superPengaduanSubtitle').textContent =
            subtitles[currentComplaintPeriod];
    }

    tabs.addEventListener('click', event => {
        const button = event.target.closest('button[data-period]');
        if (!button) return;

        currentComplaintPeriod = button.dataset.period;
        setPressed(currentComplaintPeriod);
        updateComplaintTrend();
    });

    async function refreshPakta() {
        try {
            const response = await fetch(
                @json(route('pakta.admin.dashboard.stats')),
                { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
            );

            if (!response.ok) throw new Error('Gagal memuat statistik Pakta');

            const data = await response.json();
            const animate = allowInitialChartAnimation && !paktaChartsLoaded;

            document.getElementById('superPaktaVisitsMonth').textContent =
                format(data.total_kunjungan);

            document.getElementById('superPaktaForms').textContent =
                format(data.total_pengisi);

            document.getElementById('superPaktaVisitsToday').textContent =
                format(data.hari_ini);

            document.getElementById('superPaktaRatio').textContent =
                (Number(data.persentase) || 0) + '%';

            paktaTrend.data.labels = data.trend_labels || [];
            paktaTrend.data.datasets = [
                {
                    label: 'Pengunjung',
                    data: data.trend_pengunjung || [],
                    backgroundColor: '#cfe3f7',
                    borderRadius: 6
                },
                {
                    label: 'Pengisi Pakta',
                    data: data.trend_pengisi || [],
                    backgroundColor: '#0b4f9e',
                    borderRadius: 6
                }
            ];


            paktaTrend.update(animate ? 'default' : 'none');

            // Grafik kunjungan harian, mingguan, dan bulanan
            const visitLabels = data.labels || [];
            const visitValues = data.pengunjung || [];

            paktaVisitViews = {
                harian: {
                    labels: visitLabels,
                    values: visitValues
                },
                mingguan: buildPaktaWeeklyView(visitLabels, visitValues),
                bulanan: {
                    labels: data.trend_labels || [],
                    values: data.trend_pengunjung || []
                }
            };

            updatePaktaVisitChart(animate);

            // Grafik pengisi berdasarkan kepentingan
            const kepentingan = data.kepentingan || {};
            const categoryLabels = Object.keys(kepentingan);
            const categoryValues = Object.values(kepentingan);

            paktaCategoryChart.data.labels = categoryLabels;
            paktaCategoryChart.data.datasets[0].data = categoryValues;
            paktaCategoryChart.update(animate ? 'default' : 'none');

            // Legenda kepentingan
            const legend = document.getElementById('superPaktaLegend');
            legend.replaceChildren();

            const categoryColors = [
                '#0B3D78', '#0B4F9E', '#2E7DD1',
                '#7FB2E8', '#C7DEF6', '#4777B8'
            ];

            categoryLabels.forEach((label, index) => {
                const item = document.createElement('div');
                item.style.cssText =
                    'display:flex;align-items:center;gap:8px;margin:6px 0;font-size:13px;';

                const marker = document.createElement('span');
                marker.style.cssText =
                    `width:10px;height:10px;border-radius:50%;background:${categoryColors[index % categoryColors.length]};flex-shrink:0;`;

                const text = document.createElement('span');
                text.textContent = `${label}: ${format(categoryValues[index])}`;

                item.append(marker, text);
                legend.appendChild(item);
            });

            // Grafik nilai penilaian per kategori
            const scoreRows = data.category_scores || [];

            paktaScoresChart.data.labels = scoreRows.map(row => row.label);
            paktaScoresChart.data.datasets = [{
                label: 'Rata-rata Nilai',
                data: scoreRows.map(row => Number(row.average || 0)),
                backgroundColor: '#2E7DD1',
                borderRadius: 5
            }];
            paktaScoresChart.update(animate ? 'default' : 'none');

            // Kategori dengan nilai tertinggi
            const topRated = data.top_rated_categories || [];
            const topRatedElement = document.getElementById('superPaktaTopRated');

            if (topRated.length) {
                const highest = Math.max(
                    ...scoreRows.map(row => Number(row.average || 0))
                );

                topRatedElement.textContent =
                    `Nilai tertinggi: ${topRated.join(', ')} — ${highest.toFixed(2)}/3`;
            } else {
                topRatedElement.textContent = 'Belum ada data penilaian.';
            }

            // Tabel rekapitulasi hasil penilaian
            const rekapBody = document.getElementById('superPaktaRekap');
            rekapBody.replaceChildren();

            (data.rekap_penilaian || []).forEach(row => {
                const jumlah = Number(row.jumlah_dinilai || 0);
                const rataRata = row.rata_rata;

                let nilai = '—';
                let hasil = '—';

                if (jumlah > 0 && rataRata !== null && rataRata !== undefined) {
                    const skor = Number(rataRata);

                    nilai = skor.toLocaleString('id-ID', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                    hasil = skor >= 80
                        ? 'Tinggi'
                        : skor >= 60
                            ? 'Sedang'
                            : 'Rendah';
                }

                const tr = document.createElement('tr');

                [row.kategori, jumlah, nilai, hasil].forEach(value => {
                    const td = document.createElement('td');
                    td.textContent = value ?? '—';
                    td.style.padding = '10px';
                    tr.appendChild(td);
                });

                rekapBody.appendChild(tr);
            });

            document.getElementById('superPaktaError').hidden = true;
            paktaChartsLoaded = true;

        } catch (error) {
            console.error(error);
            document.getElementById('superPaktaError').hidden = false;
        }
    }

    async function refreshPengaduan() {
        try {
            const response = await fetch(
                @json(route('admin.dashboard.stats')),
                { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
            );

            if (!response.ok) throw new Error('Gagal memuat statistik Pengaduan');

            const data = await response.json();
            const animate = allowInitialChartAnimation && !pengaduanChartsLoaded;

            document.getElementById('superPengaduanTotal').textContent =
                format(data.total);

            document.getElementById('superPengaduanNew').textContent =
                format(data.baru);

            document.getElementById('superPengaduanProgress').textContent =
                format(data.diproses);

            document.getElementById('superPengaduanDone').textContent =
                format(data.selesai);

            pengaduanViews = {
                harian: {
                    labels: data.harianLabel || [],
                    values: data.harianData || []
                },
                mingguan: {
                    labels: data.mingguanLabel || [],
                    values: data.mingguanData || []
                },
                bulanan: {
                    labels: data.bulananLabel || [],
                    values: data.dataChart || []
                }
            };


            updateComplaintTrend(animate);

            // Grafik kategori Pengaduan
            pengaduanCategoryChart.data.labels = data.kategoriLabel || [];
            pengaduanCategoryChart.data.datasets = [{
                label: 'Jumlah Pengaduan',
                data: data.kategoriData || [],
                backgroundColor: '#2E7DD1',
                borderRadius: 5
            }];

            pengaduanCategoryChart.update(animate ? 'default' : 'none');

            document.getElementById('superPengaduanError').hidden = true;
            pengaduanChartsLoaded = true;

        } catch (error) {
            console.error(error);
            document.getElementById('superPengaduanError').hidden = false;
        }
    }

    refreshPakta();
    refreshPengaduan();

    window.setInterval(refreshPakta, 15000);
    window.setInterval(refreshPengaduan, 15000);
});
</script>
    @endpush
