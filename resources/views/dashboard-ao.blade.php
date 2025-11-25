@extends('layouts.ao')

@section('title', 'Dashboard Kinerja AO')

@section('content')
<div class="conatiner-fluid content-inner mt-n5 py-0">
    
    {{-- 1. Komponen: KPI Sorotan Kinerja --}}
    <div class="row row-stretch">
        <div class="col-md-4 d-flex">
            <div class="card w-100">
                <div class="card-body text-center bg-soft-primary rounded d-flex flex-column justify-content-center">
                    <p class="mb-2">Total Plafon Tim ({{ $selectedYear }})</p>
                    <h4 class="mb-0">Rp {{ number_format($totalPlafonTim, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 d-flex">
            <div class="card w-100">
                <div class="card-body text-center bg-soft-success rounded d-flex flex-column justify-content-center">
                    <p class="mb-2">AO Performa Tertinggi</p>
                    <h4 class="mb-0">{{ $topAo->ao ?? 'N/A' }}</h4>
                    <small>(Rp {{ number_format($topAo->total_plafon ?? 0, 0, ',', '.') }})</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 d-flex">
            <div class="card w-100">
                <div class="card-body text-center bg-soft-info rounded d-flex flex-column justify-content-center">
                    <p class="mb-2">Rata-rata Plafon per AO</p>
                    <h4 class="mb-0">Rp {{ number_format($rataRataPlafon, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    
    {{-- 2. Komponen Interaktif: Grafik Kiri dan Kanan --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title">Pemetaan Kinerja AO</h4>
                    </div>
                     <div class="card-header-toolbar d-flex align-items-center">
                        <form action="{{ route('ao.dashboard') }}" method="GET" id="yearFilterForm" class="d-flex align-items-center">
                            <select class="form-select form-select-sm" name="year" id="yearFilterSelect">
                                @forelse ($availableYears as $year)
                                    <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                                        Tahun {{ $year }}
                                    </option>
                                @empty
                                    <option>{{ date('Y') }}</option>
                                @endforelse
                            </select>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div id="scatter-plot-ao"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
             <div class="card">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title" id="donut-chart-title">Komposisi Produk</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div id="donut-ao-skim"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Komponen: Tabel Peringkat Interaktif --}}
    {{-- BARIS BARU: Tabel Peringkat di Kiri, Grafik Komposisi di Kanan --}}
    <div class="row">
        {{-- Kolom Kiri: Tabel Peringkat AO --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Peringkat Interaktif AO</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="ao-performance-table" class="table table-striped" style="width:100%">
                            {{-- Isi tabelmu yang sudah ada (thead dan tbody) tetap di sini --}}
                            <thead>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Nama AO</th>
                                    <th>Total Plafon</th>
                                    <th>Jml Kontrak</th>
                                    <th>Rata-rata Growth</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($performanceData as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->ao }}</td>
                                        <td>Rp {{ number_format($item->total_plafon, 0, ',', '.') }}</td>
                                        <td>{{ $item->jumlah_kontrak }}</td>
                                        <td>{{ number_format($item->rata_rata_growth, 2) }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Grafik Komposisi AO Teratas (BARU) --}}
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h4 class="card-title">Kontribusi & Komposisi AO Teratas</h4>
                </div>
                <div class="card-body">
                    <div id="komposisi-ao-chart"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const aoSkimData = @json($aoSkimData);
        const yearFilterSelect = document.getElementById('yearFilterSelect');
        if (yearFilterSelect) {
            yearFilterSelect.addEventListener('change', function() {
                document.getElementById('yearFilterForm').submit();
            });
        }

        var donutOptions = {
            series: [],
            chart: { type: 'donut', height: 420 },
            labels: [],
            legend: { position: 'bottom' },
            noData: {
                text: 'Klik titik pada grafik di kiri untuk melihat detail produk.'
            }
        };
        var donutChart = new ApexCharts(document.querySelector("#donut-ao-skim"), donutOptions);
        donutChart.render();

        var scatterOptions = {
            series: @json($scatterData),
            chart: {
                height: 450,
                type: 'bubble',
                toolbar: { show: true },
                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        const selectedAoName = config.w.globals.seriesNames[config.seriesIndex];
                        const donutTitle = document.getElementById('donut-chart-title');
                        
                        donutTitle.innerText = `Komposisi Produk: ${selectedAoName}`;
                        
                        // [PERBAIKAN] Mencari data AO tanpa mempedulikan huruf besar/kecil DAN spasi
                        const aoDataKey = Object.keys(aoSkimData).find(key => key.trim().toLowerCase() === selectedAoName.trim().toLowerCase());

                        if (aoDataKey && aoSkimData[aoDataKey]) {
                            donutChart.updateOptions({
                                labels: aoSkimData[aoDataKey].labels,
                                series: aoSkimData[aoDataKey].series,
                                noData: { text: '' }
                            });
                        } else {
                            donutChart.updateOptions({
                                labels: [],
                                series: [],
                                noData: { text: `Data produk untuk ${selectedAoName} tidak ditemukan.` }
                            });
                        }
                    }
                }
            },
            dataLabels: { enabled: false },
            fill: { opacity: 0.7, type: 'gradient', gradient: { shade: 'light', type: "vertical", shadeIntensity: 0.25, inverseColors: true, opacityFrom: 1, opacityTo: 0.7, stops: [0, 100] } },
            title: { text: 'Klik sebuah titik untuk melihat detail produk di kanan', align: 'center', style: { fontSize: '14px', fontWeight: 'normal', color: '#999' } },
            xaxis: {
                tickAmount: 10,
                type: 'numeric',
                title: { text: 'Jumlah Kontrak (Kuantitas)' },
                labels: { formatter: function(val) { return val.toFixed(0); } }
            },
            yaxis: {
                title: { text: 'Total Plafon (Kualitas)' },
                labels: {
                    formatter: function (val) {
                        if (val >= 1000000000) { return (val / 1000000000).toFixed(1) + ' M'; }
                        if (val >= 1000000) { return (val / 1000000).toFixed(0) + ' Jt'; }
                        return val.toLocaleString('id-ID');
                    }
                }
            },
            annotations: {
                yaxis: [{ y: {{ $avgPlafon }}, borderColor: '#CC231E', borderWidth: 2, strokeDashArray: 5, label: { borderColor: '#CC231E', style: { color: '#fff', background: '#CC231E' }, text: 'Rata-rata Plafon' } }],
                xaxis: [{ x: {{ $avgKontrak }}, borderColor: '#CC231E', borderWidth: 2, strokeDashArray: 5, label: { borderColor: '#CC231E', style: { color: '#fff', background: '#CC231E' }, text: 'Rata-rata Kontrak' } }],
                points: [
                    { x: {{ $avgKontrak * 1.5 }}, y: {{ $avgPlafon * 1.5 }}, label: { text: 'Bintang Performa', textAnchor: 'middle', offsetY: -15, style: { color: '#6C757D' } }, marker: {size: 0} },
                    { x: {{ $avgKontrak * 0.5 }}, y: {{ $avgPlafon * 1.5 }}, label: { text: 'Spesialis', textAnchor: 'middle', offsetY: -15, style: { color: '#6C757D' } }, marker: {size: 0} },
                    { x: {{ $avgKontrak * 1.5 }}, y: {{ $avgPlafon * 0.5 }}, label: { text: 'Pekerja Keras', textAnchor: 'middle', offsetY: -15, style: { color: '#6C757D' } }, marker: {size: 0} },
                    { x: {{ $avgKontrak * 0.5 }}, y: {{ $avgPlafon * 0.5 }}, label: { text: 'Perlu Peningkatan', textAnchor: 'middle', offsetY: -15, style: { color: '#6C757D' } }, marker: {size: 0} }
                ]
            },
            tooltip: {
                custom: function({ seriesIndex, dataPointIndex, w }) {
                    const seriesData = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
                    const aoName = w.globals.initialSeries[seriesIndex].name;
                    const jumlahKontrak = seriesData[0];
                    const totalPlafon = seriesData[1];
                    const avgGrowth = seriesData[2];
                    return `<div class="p-2"><strong>${aoName}</strong><hr class="my-1"><div>Total Plafon: <strong>Rp ${totalPlafon.toLocaleString('id-ID')}</strong></div><div>Jumlah Kontrak: <strong>${jumlahKontrak}</strong></div><div>Rata-rata Growth: <strong>${avgGrowth}%</strong></div></div>`;
                }
            },
            legend: { show: false }
        };
        var scatterChart = new ApexCharts(document.querySelector("#scatter-plot-ao"), scatterOptions);
        scatterChart.render();

        if (window.jQuery) {
            $('#ao-performance-table').DataTable({
                 "language": {
                    "search": "Cari AO:",
                    "paginate": { "previous": "Sebelumnya", "next": "Berikutnya" },
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ AO"
                }
            });
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // ===============================================
        // BAGIAN BARU UNTUK GRAFIK KOMPOSISI AO
        // ===============================================
        var optionsKomposisiAo = {
            series: [{
                name: 'Nasabah Baru (New)',
                data: @json($topAoPlafonNew)
            }, {
                name: 'Nasabah Lama (Top Up)',
                data: @json($topAoPlafonTopUp)
            }],
            chart: {
                type: 'bar',
                height: 400,
                stacked: true, // Ini kunci untuk membuat grafiknya bertumpuk
            },
            plotOptions: {
                bar: {
                    horizontal: true, // Membuatnya horizontal
                },
            },
            xaxis: {
                categories: @json($topAoNames),
                labels: {
                    formatter: function (val) {
                        if (val >= 1000000000) return (val / 1000000000).toFixed(1) + ' M';
                        if (val >= 1000000) return (val / 1000000).toFixed(0) + ' Jt';
                        return val;
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "Rp " + val.toLocaleString('id-ID')
                    }
                }
            },
            legend: {
                position: 'top',
            }
        };

        var chartKomposisiAoElement = document.querySelector("#komposisi-ao-chart");
        if(chartKomposisiAoElement) {
            var chartKomposisiAo = new ApexCharts(chartKomposisiAoElement, optionsKomposisiAo);
            chartKomposisiAo.render();
        }
    });
</script>
@endpush

