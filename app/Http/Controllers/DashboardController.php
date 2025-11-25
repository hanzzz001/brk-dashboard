<?php

namespace App\Http\Controllers;

use App\Models\Pencairan;
use App\Models\LaporanHarian; // Import Model Laporan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. CEK ROLE
        $user = Auth::user();
        if ($user->role == 'ao') {
            return redirect()->route('ao.dashboard');
        }

        // 2. LOGIKA WIDGET NOTIFIKASI (DINAMIS)
        // Inisialisasi variabel agar tidak undefined
        $widgetNotifikasi = null;
        $laporanPending = collect(); // Default koleksi kosong
        $jumlahLaporanPending = 0;   // Default 0

        if ($user->role == 'admin') {
            // ADMIN: Notifikasi Laporan PENDING (Tugas untuk di-ACC)
            // Ambil datanya untuk jaga-jaga jika view membutuhkannya, meski widget pakai array sendiri
            $laporanPending = LaporanHarian::with('user')
                                ->where('status', 'pending')
                                ->latest()
                                ->limit(5)
                                ->get();
            $jumlahLaporanPending = LaporanHarian::where('status', 'pending')->count();

            if ($jumlahLaporanPending > 0) {
                $widgetNotifikasi = [
                    'type' => 'warning',
                    'icon' => 'fa-bell',
                    'title' => "Perhatian! Ada $jumlahLaporanPending Laporan Menunggu Approval",
                    'message' => "Segera verifikasi laporan harian dari AO.",
                    'btn_text' => 'Verifikasi Sekarang',
                    'btn_class' => 'btn-warning text-white'
                ];
            }
        } elseif ($user->role == 'pimpinan') {
            // PIMPINAN: Notifikasi Laporan SELESAI HARI INI (Info update terbaru)
            $count = LaporanHarian::where('status', '!=', 'pending')
                        ->whereDate('updated_at', Carbon::today())
                        ->count();
            
            if ($count > 0) {
                $widgetNotifikasi = [
                    'type' => 'success',
                    'icon' => 'fa-check-circle',
                    'title' => "Update: $count Laporan Telah Diproses Hari Ini",
                    'message' => "Laporan AO sudah diverifikasi Leader dan siap Anda tinjau.",
                    'btn_text' => 'Lihat Laporan',
                    'btn_class' => 'btn-success text-white'
                ];
            }
        }

        // 3. LOGIKA UTAMA DASHBOARD (STATISTIK & GRAFIK) - KEMBALI KE FILTER TAHUN
        $availableYears = Pencairan::selectRaw('YEAR(tanggal_transaksi) as year')
                                     ->distinct()
                                     ->orderBy('year', 'desc')
                                     ->pluck('year');
        
        // Default tahun ini jika tidak ada pilihan
        $selectedYear = $request->input('year', $availableYears->first() ?? date('Y'));

        // Query dasar berdasarkan tahun yang dipilih
        $query = Pencairan::query()->whereYear('tanggal_transaksi', $selectedYear);

        // Hitung Data
        $totalPlafonTahunIni = $query->clone()->sum('plafon');

        // Data Ringkasan Global (Seumur Hidup)
        $totalPlafon = Pencairan::sum('plafon');
        $totalBaki = Pencairan::sum('sisa_baki_debet');
        $totalKontrak = Pencairan::count('nomor_kontrak');
        $totalNasabah = Pencairan::distinct('nama_nasabah')->count('nama_nasabah');

        // Grafik Time Series (Bulanan)
        $timeSeriesData = $query->clone()->selectRaw('
                MONTH(tanggal_transaksi) as month_num,
                SUM(plafon) as total_plafon,
                SUM(growth) as total_growth
            ')
            ->groupBy('month_num')
            ->orderBy('month_num')
            ->get()
            ->keyBy('month_num');

        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $plafonPerBulan = [];
        $growthPerBulan = [];

        for ($i = 1; $i <= 12; $i++) {
            $plafonPerBulan[] = $timeSeriesData->has($i) ? $timeSeriesData[$i]->total_plafon : 0;
            $growthPerBulan[] = $timeSeriesData->has($i) ? $timeSeriesData[$i]->total_growth : 0;
        }

        // Grafik Pie/Donut
        $skim = $query->clone()->select('jenis_skim', DB::raw('COUNT(*) as total'))->groupBy('jenis_skim')->get();
        $skimNames = $skim->pluck('jenis_skim');
        $skimCounts = $skim->pluck('total');

        $keterangan = $query->clone()->select('keterangan', DB::raw('COUNT(*) as total'))->groupBy('keterangan')->whereIn('keterangan', ['New', 'Top Up', 'Take Over'])->get();
        $keteranganNames = $keterangan->pluck('keterangan');
        $keteranganCounts = $keterangan->pluck('total');

        // Tabel Performa AO
        $aoPerformance = $query->clone()->select('ao', DB::raw('SUM(plafon) as total_plafon'), DB::raw('SUM(sisa_baki_debet) as total_baki_debet'), DB::raw('ROUND(AVG(growth), 2) as growth'))->groupBy('ao')->get();

        // Grafik Leader
        $leaders = $query->clone()->selectRaw('COALESCE(NULLIF(leader, ""), "Tanpa Leader") as leader, SUM(plafon) as total_plafon')->groupBy('leader')->orderByDesc('total_plafon')->limit(5)->get();
        $leaderNames = $leaders->pluck('leader');
        $leaderPlafon = $leaders->pluck('total_plafon');

        // Grafik Nasabah
        $topNasabah = $query->clone()
            ->select('nama_nasabah', DB::raw('SUM(plafon) as total_plafon'))
            ->groupBy('nama_nasabah')
            ->orderByRaw('SUM(plafon) DESC')
            ->limit(10)
            ->get();
            
        $nasabahNames = $topNasabah->pluck('nama_nasabah');
        $nasabahPlafon = $topNasabah->pluck('total_plafon');
        
        // Aktivitas Terbaru
        $aktivitasTerbaru = Pencairan::orderBy('tanggal_transaksi', 'desc')->limit(5)->get();

        return view('dashboard', compact(
            // Data Widget
            'laporanPending', 'jumlahLaporanPending', 
            
            // Data Statistik
            'totalPlafon', 'totalBaki', 'totalKontrak', 'totalNasabah',
            'bulanLabels', 'plafonPerBulan', 'growthPerBulan',
            'aoPerformance', 'skimNames', 'skimCounts',
            'keteranganNames', 'keteranganCounts',
            'leaderNames', 'leaderPlafon',
            'nasabahNames', 'nasabahPlafon',
            'aktivitasTerbaru',
            'availableYears', 'selectedYear',
            'totalPlafonTahunIni','laporanPending','widgetNotifikasi', // Variabel utama widget
            'laporanPending',   // Variabel legacy (jaga-jaga view butuh)
            'jumlahLaporanPending',
        ));
    }

    // Fungsi Dashboard AO (Tidak Berubah)
    public function aoDashboard(Request $request)
    {
        $availableYears = Pencairan::selectRaw('YEAR(tanggal_transaksi) as year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $selectedYear = $request->input('year', $availableYears->first() ?? date('Y'));
        
        $queryForYear = Pencairan::query()->whereYear('tanggal_transaksi', $selectedYear);
        
        $totalPlafonTim = $queryForYear->clone()->sum('plafon');
        $topAo = $queryForYear->clone()->select('ao', DB::raw('SUM(plafon) as total_plafon'))->groupBy('ao')->orderByDesc('total_plafon')->first();
        $jumlahAoUnik = $queryForYear->clone()->distinct('ao')->count();
        $rataRataPlafon = $jumlahAoUnik > 0 ? $totalPlafonTim / $jumlahAoUnik : 0;
        
        $performanceData = $queryForYear->clone()
            ->select('ao', 
                DB::raw('SUM(plafon) as total_plafon'), 
                DB::raw('COUNT(nomor_kontrak) as jumlah_kontrak'), 
                DB::raw('AVG(growth) as rata_rata_growth')
            )
            ->groupBy('ao')
            ->orderByDesc('total_plafon')
            ->get();

        $scatterData = $performanceData->map(function ($item) {
            return ['name' => $item->ao, 'data' => [[$item->jumlah_kontrak, $item->total_plafon, round($item->rata_rata_growth)]]];
        });

        $avgKontrak = $performanceData->avg('jumlah_kontrak');
        $avgPlafon = $performanceData->avg('total_plafon');
        
        $skimPerAo = $queryForYear->clone()->select('ao', 'jenis_skim', DB::raw('COUNT(*) as total'))->groupBy('ao', 'jenis_skim')->get()->groupBy('ao');
        $aoSkimData = $skimPerAo->map(function ($skims) {
            return ['labels' => $skims->pluck('jenis_skim'), 'series' => $skims->pluck('total')->map(fn($val) => (int)$val)];
        });

        $topAoByKontrak = $performanceData->sortByDesc('jumlah_kontrak')->first();
        $totalKontrakTim = $performanceData->sum('jumlah_kontrak');
        $avgNilaiPerKontrak = $totalKontrakTim > 0 ? $totalPlafonTim / $totalKontrakTim : 0;

        $topAoData = $queryForYear->clone()
            ->select('ao', 
                DB::raw('SUM(CASE WHEN keterangan = "New" THEN plafon ELSE 0 END) as plafon_new'),
                DB::raw('SUM(CASE WHEN keterangan = "Top Up" THEN plafon ELSE 0 END) as plafon_top_up'),
                DB::raw('SUM(plafon) as total_plafon')
            )
            ->groupBy('ao')
            ->orderByDesc('total_plafon')
            ->limit(5)
            ->get();

        $topAoNames = $topAoData->pluck('ao');
        $topAoPlafonNew = $topAoData->pluck('plafon_new');
        $topAoPlafonTopUp = $topAoData->pluck('plafon_top_up');

        return view('dashboard-ao', compact(
            'totalPlafonTim', 
            'topAo',
            'rataRataPlafon', 
            'availableYears', 'selectedYear',
            'scatterData', 'avgKontrak', 'avgPlafon',
            'performanceData', 'aoSkimData',
            'topAoByKontrak', 'avgNilaiPerKontrak',
            'topAoNames',
            'topAoPlafonNew',
            'topAoPlafonTopUp'
        ));
    }
}