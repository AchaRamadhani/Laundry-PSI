<x-layouts::app :title="__('Dashboard')">
    @php
        $totalLayanan = $dataLayanan->sum('jumlah');
        $dateFormat = \App\Support\LaundryDateFormatter::pattern();
        $datePlaceholder = \App\Support\LaundryDateFormatter::inputPlaceholder();
    @endphp

    <div class="dashboard-page">
        <section class="dashboard-intro">
            <div>
                <p class="dashboard-kicker">Ringkasan Operasional</p>
                <h1>Dashboard</h1>
                <p class="dashboard-welcome">Selamat datang kembali, {{ auth()->user()->name ?? 'Admin' }}! <span aria-hidden="true">👋</span></p>
                <p class="dashboard-caption">Berikut adalah ringkasan data operasional G'Laundry</p>
            </div>

            <form class="dashboard-period" method="GET" action="{{ route('dashboard') }}">
                <label class="sr-only" for="bulan">Pilih bulan</label>
                <x-icons.ui name="calendar-days" variant="outline" />
                <select id="bulan" name="bulan" onchange="this.form.submit()">
                    @foreach ($namaBulan as $nomor => $nama)
                        <option value="{{ $nomor }}" {{ $bulan == $nomor ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <input type="hidden" name="tanggal_operasional" value="{{ $tanggalOperasional }}">
                <x-icons.ui name="chevron-down" variant="outline" class="period-chevron" />
            </form>
        </section>

        <section class="dashboard-metrics" aria-label="Ringkasan operasional">
            <article class="metric-card">
                <span class="metric-icon metric-blue" aria-hidden="true">
                    <x-icons.ui name="users" variant="solid" />
                </span>
                <div class="metric-copy"><span>Total Pelanggan</span><strong>{{ number_format($totalPelanggan, 0, ',', '.') }}</strong><small>Terdaftar</small></div>
            </article>

            <article class="metric-card">
                <span class="metric-icon metric-green" aria-hidden="true">
                    <x-icons.ui name="shopping-bag" variant="solid" />
                </span>
                <div class="metric-copy"><span>Total Transaksi</span><strong>{{ number_format($totalTransaksi, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div>
            </article>

            <article class="metric-card">
                <span class="metric-icon metric-purple" aria-hidden="true">
                    <x-icons.ui name="wallet" variant="solid" />
                </span>
                <div class="metric-copy"><span>Total Pendapatan</span><strong class="metric-currency">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div>
            </article>

            <article class="metric-card">
                <span class="metric-icon metric-orange" aria-hidden="true">
                    <x-icons.ui name="clipboard-document-list" variant="solid" />
                </span>
                <div class="metric-copy"><span>Pesanan Berjalan</span><strong>{{ number_format($totalPesanan, 0, ',', '.') }}</strong><small>Belum selesai atau diambil</small></div>
            </article>

            <article class="metric-card">
                <span class="metric-icon metric-teal" aria-hidden="true">
                    <x-icons.ui name="clock" variant="solid" />
                </span>
                <div class="metric-copy">
                    <span>Ketepatan Estimasi</span>
                    <strong>{{ $persentaseSesuaiTarget !== null ? number_format($persentaseSesuaiTarget, 1, ',', '.').'%' : '—' }}</strong>
                    <small>
                        @if ($jumlahPesananTerukur > 0)
                            {{ number_format($jumlahPesananSesuaiTarget, 0, ',', '.') }}/{{ number_format($jumlahPesananTerukur, 0, ',', '.') }} tepat waktu · {{ \App\Support\LaundryDateFormatter::format($tanggalOperasional) }}
                        @elseif ($jumlahPesananSelesaiPadaTanggal > 0)
                            {{ number_format($jumlahPesananSelesaiPadaTanggal, 0, ',', '.') }} selesai tanpa estimasi
                        @else
                            @if ($totalTransaksiOperasional > 0)
                                0 selesai · {{ \App\Support\LaundryDateFormatter::format($tanggalOperasional) }}
                            @else
                                0 transaksi · {{ \App\Support\LaundryDateFormatter::format($tanggalOperasional) }}
                            @endif
                        @endif
                    </small>
                </div>
            </article>
        </section>

        <section class="dashboard-analytics" aria-label="Grafik operasional">
            <article class="dashboard-panel revenue-panel">
                <div class="panel-heading">
                    <div><h2>Grafik Pendapatan</h2><p>Pergerakan pendapatan harian</p></div>
                    <form class="chart-period chart-period-select" method="GET" action="{{ route('dashboard') }}">
                        <label class="sr-only" for="dashboard-revenue-month">Pilih bulan grafik pendapatan</label>
                        <select id="dashboard-revenue-month" name="bulan" onchange="this.form.submit()">
                            @foreach ($namaBulan as $nomor => $nama)
                                <option value="{{ $nomor }}" @selected((int) $bulan === (int) $nomor)>{{ $nama }}</option>
                            @endforeach
                        </select>
                        <x-icons.ui name="chevron-down" variant="outline" />
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                        <input type="hidden" name="tanggal_operasional" value="{{ $tanggalOperasional }}">
                    </form>
                </div>
                <div class="revenue-chart-wrap"><canvas id="pendapatanChart" aria-label="Grafik pendapatan harian"></canvas></div>
                <div class="revenue-summary">
                    <div class="summary-icon" aria-hidden="true"><x-icons.ui name="wallet" variant="solid" /></div>
                    <div class="summary-value"><span>Total Pendapatan</span><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></div>
                    <div class="summary-divider"></div>
                    <div class="summary-value"><span>Rata-rata per Hari</span><strong>Rp {{ number_format($rataRataHarian, 0, ',', '.') }}</strong></div>
                </div>
            </article>

            <article class="dashboard-panel status-panel">
                <div class="panel-heading">
                    <div><h2>Status Cucian</h2><p>Ringkasan status pesanan</p></div>
                    <form class="chart-period dashboard-status-filter" method="GET" action="{{ route('dashboard') }}">
                        <label class="sr-only" for="dashboard-status-filter">Pilih status cucian</label>
                        <select id="dashboard-status-filter" name="status" onchange="this.form.submit()">
                            <option value="" @selected($statusFilter === '')>Semua Status</option>
                            @foreach ($dataStatus as $status)
                                <option value="{{ $status->key }}" @selected($statusFilter === $status->key)>{{ $status->label }}</option>
                            @endforeach
                        </select>
                        <x-icons.ui name="chevron-down" variant="outline" />
                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input type="hidden" name="tanggal_operasional" value="{{ $tanggalOperasional }}">
                    </form>
                </div>
                <div class="status-chart-layout">
                    <div class="status-donut-column">
                        <div class="status-donut-wrap">
                            <canvas id="statusChart" aria-label="Diagram status cucian"></canvas>
                            <div class="donut-center"><span>Total</span><strong>{{ number_format($totalStatus, 0, ',', '.') }}</strong><small>Pesanan</small></div>
                        </div>
                        <div class="status-total-label"><span>Total Pesanan</span><strong>{{ number_format($totalStatus, 0, ',', '.') }}</strong></div>
                    </div>

                    <div class="status-legend">
                        @forelse ($dataStatus as $status)
                            <div class="status-legend-row">
                                <span class="legend-name"><i style="--status-color: {{ $status->warna }}"></i>{{ $status->label }}</span>
                                <span class="legend-value">{{ $status->jumlah }} <small>({{ $totalStatus ? number_format(($status->jumlah / $totalStatus) * 100, 0) : 0 }}%)</small></span>
                            </div>
                        @empty
                            <p class="empty-dashboard-data">Belum ada data status cucian.</p>
                        @endforelse
                    </div>
                </div>
            </article>
        </section>

        <section class="dashboard-daily-operations" aria-label="Transaksi dan grafik status berdasarkan tanggal masuk">
            <form class="dashboard-period daily-date-filter" method="GET" action="{{ route('dashboard') }}">
                <label class="sr-only" for="dashboard-operational-date">Pilih tanggal transaksi dan diagram</label>
                <div class="date-input-control dashboard-operational-date-control" data-date-field>
                    <input id="dashboard-operational-date" type="text" value="{{ \App\Support\LaundryDateFormatter::formatInput($tanggalOperasional) }}" data-date-display data-date-format="{{ $dateFormat }}" placeholder="{{ $datePlaceholder }}" autocomplete="off" readonly aria-label="Pilih tanggal transaksi dan diagram">
                    <input class="date-picker-native" type="date" data-date-picker value="{{ $tanggalOperasional }}" tabindex="-1" aria-hidden="true">
                    <button class="date-picker-trigger" type="button" data-date-picker-trigger aria-label="Buka kalender tanggal operasional"><x-icons.ui name="calendar-days" variant="outline" /></button>
                    <input type="hidden" name="tanggal_operasional" value="{{ $tanggalOperasional }}" data-date-value>
                </div>
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            </form>
            <article class="dashboard-panel daily-transactions-panel">
                <div class="panel-heading">
                    <div><h2>Transaksi Harian</h2></div>
                </div>
                <div class="table-scroll">
                    <table class="dashboard-table orders-table daily-transactions-table">
                        <thead><tr><th>No. Nota</th><th>Pelanggan</th><th>Layanan</th><th>Status</th><th>Estimasi</th></tr></thead>
                        <tbody>
                            @forelse ($transaksiTerbaru as $transaksi)
                                <tr>
                                    <td class="receipt-cell">{{ $transaksi->no_nota }}</td>
                                    <td>{{ $transaksi->nama_pelanggan ?? 'Pelanggan tidak ditemukan' }}</td>
                                    <td class="service-cell" title="{{ $transaksi->nama_layanan }}">{{ $transaksi->nama_layanan }}</td>
                                    <td><span class="order-status" style="--status-color: {{ $transaksi->status_warna }}">{{ $transaksi->status_label }}</span></td>
                                    <td class="daily-estimate-time">{{ \App\Support\LaundryDateFormatter::format($transaksi->estimasi_selesai) }}</td>
                                </tr>
                            @empty
                                <tr><td class="empty-table-row" colspan="5">Tidak ada transaksi pada tanggal ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
            <article class="dashboard-panel daily-operations-panel">
                <div class="panel-heading">
                    <div><h2>Perbandingan Status Cucian</h2><p>Status terkini transaksi yang masuk pada tanggal terpilih</p></div>
                    <span class="daily-operations-date">{{ \App\Support\LaundryDateFormatter::format($tanggalOperasional) }}</span>
                </div>
                @if ($totalTransaksiOperasional > 0)
                    <div class="daily-status-chart-wrap">
                        <canvas id="dailyStatusChart" aria-label="Grafik status terkini transaksi yang masuk pada tanggal terpilih"></canvas>
                    </div>
                @else
                    <p class="daily-empty-state">Tidak ada transaksi masuk pada tanggal ini.</p>
                @endif
            </article>
        </section>

        <section class="dashboard-details" aria-label="Transaksi per layanan">
            <article class="dashboard-panel services-panel">
                <div class="panel-heading">
                    <div><h2>Transaksi Per Layanan</h2><p>Paket laundry yang paling banyak dipilih</p></div>
                </div>
                <div class="table-scroll">
                    <table class="dashboard-table service-table">
                        <thead><tr><th>Layanan</th><th>Jumlah Transaksi</th><th>Persentase</th></tr></thead>
                        <tbody>
                            @forelse ($dataLayanan as $layanan)
                                @php($persentase = $totalLayanan ? ($layanan->jumlah / $totalLayanan) * 100 : 0)
                                <tr>
                                    <td>{{ $layanan->nama_paket }}</td>
                                    <td>{{ number_format($layanan->jumlah, 0, ',', '.') }}</td>
                                    <td>
                                        <div class="service-share">
                                            <span class="service-bar"><i style="width: {{ max(4, $persentase) }}%"></i></span>
                                            <small>{{ number_format($persentase, 1, ',', '.') }}%</small>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="empty-table-row" colspan="3">Belum ada transaksi layanan pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/date-format.js') }}?v={{ filemtime(public_path('js/date-format.js')) }}" defer></script>
    <script>
        (() => {
            const operationalDatePicker = document.querySelector('.daily-date-filter [data-date-picker]');
            const operationalDateValue = document.querySelector('.daily-date-filter [data-date-value]');
            operationalDatePicker?.addEventListener('change', () => {
                operationalDateValue.value = operationalDatePicker.value;
                if (operationalDatePicker.value) operationalDatePicker.form?.requestSubmit();
            });
        })();

        document.addEventListener('DOMContentLoaded', () => {
            const revenueLabels = @json($pendapatanHarian->pluck('hari')->values());
            const revenueValues = @json($pendapatanHarian->pluck('pendapatan')->values());
            const statusLabels = @json($dataStatus->pluck('label')->values());
            const statusValues = @json($dataStatus->pluck('jumlah')->values());
            const statusColors = @json($dataStatus->pluck('warna')->values());
            const dailyStatusLabels = @json($dataTahapOperasional->pluck('label')->values());
            const dailyStatusValues = @json($dataTahapOperasional->pluck('jumlah')->values());
            const dailyStatusColors = @json($dataTahapOperasional->pluck('warna')->values());
            const dailyStatusTotalValues = dailyStatusLabels.map(() => @json($totalTransaksiOperasional));
            const dailyStatusMaximum = Math.max(1, ...dailyStatusValues, ...dailyStatusTotalValues);
            const dailyStatusStep = 3;
            const dailyStatusAxisMaximum = Math.max(
                dailyStatusStep,
                Math.ceil((dailyStatusMaximum + 1) / dailyStatusStep) * dailyStatusStep,
            );
            const dailyStatusCountLabels = {
                id: 'dailyStatusCountLabels',
                afterDatasetsDraw(chart) {
                    const context = chart.ctx;
                    context.save();
                    context.fillStyle = '#46546b';
                    context.font = '600 12px Inter, system-ui, sans-serif';
                    context.textAlign = 'center';
                    context.textBaseline = 'bottom';
                    chart.data.datasets.forEach((dataset, datasetIndex) => {
                        const bars = chart.getDatasetMeta(datasetIndex).data;
                        bars.forEach((bar, index) => {
                            const value = Number(dataset.data[index] ?? 0);
                            if (value > 0) {
                                context.fillText(String(value), bar.x, bar.y - 5);
                            }
                        });
                    });
                    context.restore();
                },
            };

            const revenueCanvas = document.getElementById('pendapatanChart');
            if (revenueCanvas && window.Chart) {
                new Chart(revenueCanvas, {
                    type: 'line',
                    data: {
                        labels: revenueLabels,
                        datasets: [{
                            data: revenueValues,
                            borderColor: '#337fe8',
                            backgroundColor: 'rgba(51, 127, 232, .08)',
                            fill: false,
                            tension: .25,
                            borderWidth: 1.5,
                            pointRadius: 2.5,
                            pointHoverRadius: 4,
                            pointBackgroundColor: '#29337c',
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: context => `Rp ${new Intl.NumberFormat('id-ID').format(context.raw)}` } },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { maxTicksLimit: 4, callback: value => new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value) },
                                grid: { color: '#e9edf4' },
                            },
                            x: { ticks: { maxTicksLimit: 5 }, grid: { display: false } },
                        },
                    },
                });
            }

            const statusCanvas = document.getElementById('statusChart');
            if (statusCanvas && window.Chart) {
                new Chart(statusCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{ data: statusValues, backgroundColor: statusColors, borderWidth: 0, hoverOffset: 3 }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        cutout: '68%',
                        plugins: { legend: { display: false }, tooltip: { callbacks: { label: context => `${context.label}: ${context.raw}` } } },
                    },
                });
            }

            const dailyStatusCanvas = document.getElementById('dailyStatusChart');
            if (dailyStatusCanvas && window.Chart) {
                new Chart(dailyStatusCanvas, {
                    type: 'bar',
                    data: {
                        labels: dailyStatusLabels,
                        datasets: [
                            {
                                label: 'Jumlah status',
                                data: dailyStatusValues,
                                backgroundColor: dailyStatusColors,
                                borderRadius: 6,
                                categoryPercentage: 0.62,
                                barPercentage: 1,
                            },
                            {
                                label: 'Total transaksi harian',
                                data: dailyStatusTotalValues,
                                backgroundColor: '#b8c4d6',
                                borderRadius: 6,
                                categoryPercentage: 0.62,
                                barPercentage: 1,
                            },
                        ],
                    },
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        layout: { padding: { top: 18 } },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom',
                                labels: {
                                    color: '#667085',
                                    generateLabels: () => [
                                        ...dailyStatusLabels.map((label, index) => ({
                                            text: `Jumlah ${label.toLowerCase()}`,
                                            fillStyle: dailyStatusColors[index],
                                            strokeStyle: dailyStatusColors[index],
                                            lineWidth: 0,
                                            hidden: false,
                                            datasetIndex: 0,
                                            index,
                                        })),
                                        {
                                            text: 'Total transaksi harian',
                                            fillStyle: '#b8c4d6',
                                            strokeStyle: '#b8c4d6',
                                            lineWidth: 0,
                                            hidden: false,
                                            datasetIndex: 1,
                                            index: 0,
                                        },
                                    ],
                                },
                                onClick: () => {},
                            },
                            tooltip: { callbacks: { label: context => `${context.dataset.label}: ${context.raw} transaksi` } },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: dailyStatusAxisMaximum,
                                ticks: { precision: 0, stepSize: dailyStatusStep },
                                grid: { color: '#e9edf4' },
                            },
                            x: { grid: { display: false } },
                        },
                    },
                    plugins: [dailyStatusCountLabels],
                });
            }
        });
    </script>
</x-layouts::app>
