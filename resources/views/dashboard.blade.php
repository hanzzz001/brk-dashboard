@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    
    {{-- [WIDGET DINAMIS] Menyesuaikan Role Admin / Pimpinan --}}
    @if($widgetNotifikasi)
    <div class="row mb-4" style="position: relative; z-index: 10;">
        <div class="col-12">
            {{-- Warna Border mengikuti tipe notifikasi (Warning/Success) --}}
            <div class="card bg-white shadow-sm border-start border-{{ $widgetNotifikasi['type'] }} border-5" style="background-color: #fff !important;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        {{-- Warna Ikon --}}
                        <div class="p-3 rounded me-3 bg-soft-{{ $widgetNotifikasi['type'] }} text-{{ $widgetNotifikasi['type'] }}">
                            <i class="fa-solid {{ $widgetNotifikasi['icon'] }} fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 text-dark fw-bold">{{ $widgetNotifikasi['title'] }}</h5>
                            <p class="mb-0 text-secondary">{{ $widgetNotifikasi['message'] }}</p>
                        </div>
                    </div>
                    {{-- Tombol Aksi --}}
                    <a href="{{ route('admin.laporan.index') }}" class="btn {{ $widgetNotifikasi['btn_class'] }}">
                        {{ $widgetNotifikasi['btn_text'] }} <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        {{-- Card Ringkasan (Slider) --}}
        <div class="col-md-12 col-lg-12">
            <div class="row row-cols-1">
                <div class="overflow-hidden d-slider1 ">
                    <ul class="p-0 m-0 mb-2 swiper-wrapper list-inline">
                        <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="700">
                            <div class="card-body">
                                <div class="progress-widget">
                                    <div class="progress-detail">
                                        <p class="mb-2">Total Plafon</p>
                                        <h4 class="counter">Rp {{ number_format($totalPlafon, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="800">
                            <div class="card-body">
                                <div class="progress-widget">
                                    <div class="progress-detail">
                                        <p class="mb-2">Total Sisa Baki Debet</p>
                                        <h4 class="counter">Rp {{ number_format($totalBaki, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="900">
                            <div class="card-body">
                                <div class="progress-widget">
                                    <div class="progress-detail">
                                        <p class="mb-2">Jumlah Kontrak Aktif</p>
                                        <h4 class="counter">{{ $totalKontrak }}</h4>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1000">
                            <div class="card-body">
                                <div class="progress-widget">
                                    <div class="progress-detail">
                                        <p class="mb-2">Jumlah Nasabah</p>
                                        <h4 class="counter">{{ $totalNasabah }}</h4>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <div class="swiper-button swiper-button-next"></div>
                    <div class="swiper-button swiper-button-prev"></div>
                </div>
            </div>
        </div>

        {{-- Kolom Kiri Dashboard (Grafik & Tabel) --}}
        <div class="col-md-12 col-lg-8">
            <div class="row">
                <div class="col-md-12">
                    <div class="card" data-aos="fade-up" data-aos-delay="800">
                        <div class="flex-wrap card-header d-flex justify-content-between align-items-center">
                            <div class="header-title">
                                <h4 class="card-title">Rp {{ number_format($totalPlafonTahunIni, 0, ',', '.') }}</h4>
                                <p class="mb-0">Total Plafon Tahun {{ $selectedYear }}</p>    
                            </div>
                            <div class="d-flex align-items-center align-self-center">
                                <div class="d-flex align-items-center text-primary">
                                    <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor"><g><circle cx="12" cy="12" r="8" fill="#009A44"></circle></g></svg>
                                    <div class="ms-2"><span class="text-gray">Plafon</span></div>
                                </div>
                                <div class="d-flex align-items-center ms-3 text-info">
                                    <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor"><g><circle cx="12" cy="12" r="8" fill="#F7B52C"></circle></g></svg>
                                    <div class="ms-2"><span class="text-gray">Growth</span></div>
                                </div>
                            </div>
                            <div class="card-header-toolbar d-flex align-items-center">
                                <form action="{{ route('dashboard') }}" method="GET" id="yearFilterForm" class="d-flex align-items-center">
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
                            <div id="grafik-time-series" class="d-main"></div>
                        </div>
                    </div>
                </div>
    
                <div class="row">
                    <div class="col-md-12 col-xl-6">
                        <div class="card" data-aos="fade-up" data-aos-delay="900">
                            <div class="flex-wrap card-header d-flex justify-content-between">
                                <div class="header-title">
                                <h4 class="card-title">Distribusi Jenis Skim</h4>       
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="chart-skim" class="myChart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-xl-6">
                        <div class="card" data-aos="fade-up" data-aos-delay="1000">
                            <div class="flex-wrap card-header d-flex justify-content-between">
                                <div class="header-title">
                                <h4 class="card-title">Keterangan Kredit</h4>       
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="chart-keterangan" class="d-activity"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 col-lg-12">
                        <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
                            <div class="flex-wrap card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="mb-2 card-title">Performa AO</h4>
                                </div>
                            </div>
                            <div class="p-0 card-body">
                                <div class="mt-4 table-responsive">
                                    <table id="tabel-ao" class="table mb-0 table-striped" role="grid">
                                        <thead>
                                            <tr>
                                                <th>Nama AO</th>
                                                <th>Total Plafon</th>
                                                <th>Total Baki Debet</th>
                                                <th>Growth</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($aoPerformance as $ao)
                                                <tr>
                                                    <td><h6>{{ $ao->ao }}</h6></td>
                                                    <td>Rp. {{ number_format($ao->total_plafon, 2) }}</td>
                                                    <td>Rp. {{ number_format($ao->total_baki_debet, 2) }}</td>
                                                    <td>Rp. {{ number_format ($ao->growth, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan Dashboard --}}
        <div class="col-md-12 col-lg-4">
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card credit-card-widget" data-aos="fade-up" data-aos-delay="900">
                        <div class="pb-4 border-0 card-header">
                            <div class="p-4 border border-white rounded primary-gradient-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="font-weight-bold">Top 5 Leaders</h5>
                                        <p class="mb-0">Top Performers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="top-leader-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-12">
                    <div class="card" data-aos="fade-up" data-aos-delay="600">
                        <div class="flex-wrap card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="mb-2 card-title">Top 10 Nasabah</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="top-nasabah-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-12">
                    <div class="card" data-aos="fade-up" data-aos-delay="700">
                        <div class="flex-wrap card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="mb-2 card-title">Aktivitas Terbaru</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            @forelse($aktivitasTerbaru as $aktivitas)
                                <div class="mb-2 d-flex profile-media align-items-top">
                                    <div class="mt-1 profile-dots-pills border-primary"></div>
                                    <div class="ms-4">
                                        <h6 class="mb-1">Pencairan: {{ $aktivitas->nama_nasabah }}</h6>
                                        <span class="mb-0">
                                            Rp {{ number_format($aktivitas->plafon, 0, ',', '.') }} &middot; 
                                            {{ \Carbon\Carbon::parse($aktivitas->tanggal_transaksi)->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <p>Tidak ada aktivitas terbaru.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Script untuk auto-submit filter tahun
        const yearFilterSelect = document.getElementById('yearFilterSelect');
        if (yearFilterSelect) {
            yearFilterSelect.addEventListener('change', function() {
                document.getElementById('yearFilterForm').submit();
            });
        }

        // Konfigurasi Grafik Time Series
        var timeSeriesOptions = {
            chart: {
                type: 'area', 
                height: 350,
                toolbar: { show: false },
            },
            dataLabels: { enabled: false },
            series: [{ 
                name: 'Plafon', 
                data: @json($plafonPerBulan) 
            }, 
            { 
                name: 'Growth', 
                data: @json($growthPerBulan) 
            }],
            stroke: { 
                width: 2, 
                curve: 'smooth'
            },
            colors: ['#009A44', '#F7B52C'],
            xaxis: { 
                categories: @json($bulanLabels),
                axisBorder: { show: false },
                axisTicks: { show: false },
            },
            yaxis: {
                labels: { show: false }
            },
            grid: {
                show: false,
                padding: { left: 0, right: 0 }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.6,
                    stops: [0, 90, 100]
                }
            },
            tooltip: {
                shared: true,
                intersect: false,
                y: {
                    formatter: function (val) {
                        if (val > 1000) {
                            return "Rp " + val.toLocaleString('id-ID');
                        }
                        return val;
                    }
                }
            },
            legend: { show: false }
        };
        var timeSeriesChart = new ApexCharts(document.querySelector("#grafik-time-series"), timeSeriesOptions);
        timeSeriesChart.render();
        
        // --- CHART LAINNYA ---
        var skimChart = new ApexCharts(document.querySelector("#chart-skim"), {
            chart: { type: 'donut', height: 300 },
            series: @json($skimCounts),
            labels: @json($skimNames),
            colors: ['#009A44', '#CC231E', '#F7B52C', '#6C757D', '#A9A9A9'],
            legend: { show: true, position: 'bottom' }
        });
        skimChart.render();

        var keteranganChart = new ApexCharts(document.querySelector("#chart-keterangan"), {
            chart: { type: 'pie', height: 300 },
            series: @json($keteranganCounts),
            labels: @json($keteranganNames),
            colors: ['#009A44', '#CC231E', '#F7B52C'],
            legend: { show: true, position: 'bottom' }
        });
        keteranganChart.render();

        var leaderChart = new ApexCharts(document.querySelector("#top-leader-chart"), {
            chart: { type: 'bar', height: 350 },
            series: [{ name: 'Total Plafon', data: @json($leaderPlafon) }],
            xaxis: { categories: @json($leaderNames) },
            colors: ['#009A44']
        });
        leaderChart.render();

        var nasabahChart = new ApexCharts(document.querySelector("#top-nasabah-chart"), {
            chart: { type: 'bar', height: 400 },
            series: [{ name: 'Total Plafon', data: @json($nasabahPlafon) }],
            xaxis: {
                categories: @json($nasabahNames),
                labels: {
                    formatter: function(val) {
                        if (val >= 1000000000) { return (val / 1000000000).toFixed(1).replace('.', ',') + ' M'; }
                        if (val >= 1000000) { return (val / 1000000).toFixed(0) + ' Jt'; }
                        return val;
                    }
                }
            },
            plotOptions: { bar: { horizontal: true } }
        });
        nasabahChart.render();

        if (window.jQuery) {
            $('#tabel-ao').DataTable({
                "pageLength": 7,
                "lengthChange": false,
                "searching": true,
                "info": true,
                "paging": true,
                "language": {
                    "search": "Cari:",
                    "paginate": { "previous": "Sebelumnya", "next": "Berikutnya" },
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ AO"
                }
            });
        }
    });
</script>
@endpush