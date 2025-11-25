<?php

namespace App\Http\Controllers;

use App\Models\LaporanHarian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanHarianController extends Controller
{
    // ==========================================
    // FITUR AO (INPUT & RIWAYAT)
    // ==========================================

    public function create()
    {
        $leaders = User::where('role', 'admin')->get();
        return view('laporan.create', compact('leaders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'supervisi' => 'required|string',
            'kategori_target' => 'required',
            'nama_target' => 'required|string',
            'hasil_kunjungan' => 'required|string',
            'foto_dokumentasi' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto_dokumentasi')) {
            $path = $request->file('foto_dokumentasi')->store('dokumentasi', 'public');
            $data['foto_dokumentasi'] = $path;
        }

        LaporanHarian::create($data);

        return redirect()->route('laporan.riwayat')->with('success', 'Laporan berhasil disimpan!');
    }

    public function riwayat()
    {
        $laporans = LaporanHarian::where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('laporan.riwayat', compact('laporans'));
    }

    // ==========================================
    // FITUR KHUSUS ADMIN / PIMPINAN (PAK RONI)
    // ==========================================

    // 4. Menampilkan Laporan Masuk (GABUNGAN LENGKAP)
    public function indexAdmin(Request $request)
    {
        $user = Auth::user();
        
        // Mulai query dasar dengan relasi user
        $query = LaporanHarian::with('user')->latest();

        // --- A. LOGIKA HIERARKI & ROLE ---
        
        if ($user->role == 'admin') {
            // 1. Jika Admin/Leader: HANYA lihat laporan milik bawahan langsungnya
            // Cari ID semua AO yang supervisor_id-nya adalah user yang sedang login
            $mySubordinatesIds = User::where('supervisor_id', $user->id)->pluck('id');
            
            // Filter query laporan: User ID harus ada dalam daftar bawahan
            $query->whereIn('user_id', $mySubordinatesIds);
            
        } elseif ($user->role == 'pimpinan') {
            // 2. Jika Pimpinan (Pak Roni): Lihat SEMUA laporan tapi HANYA yang sudah diproses
            // (Menyembunyikan yang masih Pending)
            $query->where('status', '!=', 'pending');
        }

        // --- B. LOGIKA FILTER TANGGAL ---

        // Cek apakah ada input tanggal dari user
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        // --- EKSEKUSI QUERY ---
        $laporans = $query->get();

        return view('admin.laporan.index', compact('laporans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending'
        ]);

        $laporan = LaporanHarian::findOrFail($id);
        $laporan->status = $request->status;
        $laporan->save();

        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui.');
    }
}