<?php

namespace App\Http\Controllers;

use App\Models\Pencairan;
use Illuminate\Http\Request;

class PencairanController extends Controller
{
    /**
     * Menampilkan halaman utama untuk manajemen data.
     */
    public function index()
    {
        $pencairans = Pencairan::orderBy('tanggal_transaksi', 'desc')->get();

        // Mengambil data unik untuk dropdown di modal
        $jenisSkims = Pencairan::select('jenis_skim')->distinct()->orderBy('jenis_skim')->pluck('jenis_skim');
        $keterangans = Pencairan::select('keterangan')->distinct()->orderBy('keterangan')->pluck('keterangan');
        $aos = Pencairan::select('ao')->distinct()->orderBy('ao')->pluck('ao');
        $leaders = Pencairan::select('leader')->whereNotNull('leader')->where('leader', '!=', '')->distinct()->orderBy('leader')->pluck('leader');

        return view('pencairan.index', compact('pencairans', 'jenisSkims', 'keterangans', 'aos', 'leaders'));
    }

    /**
     * Menyimpan data baru dari form modal ke database.
     */
    public function store(Request $request)
    {
        // Validasi input, termasuk input 'Lainnya'
        $request->validate([
            'nomor_kontrak' => 'required|string|max:255|unique:pencairans',
            'nama_nasabah' => 'required|string|max:255',
            'tanggal_transaksi' => 'required|date',
            'tgl_jatuh_tempo' => 'required|date',
            'plafon' => 'required|numeric|min:0',
            'sisa_baki_debet' => 'required|numeric|min:0',
            'jenis_skim' => 'required|string|max:255',
            'keterangan' => 'required|string|max:255',
            'ao' => 'required|string|max:255',
            'ao_other' => 'required_if:ao,Other|nullable|string|max:255', // Wajib diisi jika 'ao' adalah 'Other'
            'cabang_tujuan' => 'required|string|max:255',
            'nomor_rekening' => 'nullable|string|max:255',
            'growth' => 'nullable|numeric',
            'leader' => 'nullable|string|max:255',
            'leader_other' => 'required_if:leader,Other|nullable|string|max:255', // Wajib diisi jika 'leader' adalah 'Other'
        ]);

        // Menyiapkan data untuk disimpan
        $dataToStore = $request->except(['_token', 'ao_other', 'leader_other']);

        // Jika 'Lainnya' dipilih untuk AO, gunakan nilai dari input teks
        if ($request->ao === 'Other') {
            $dataToStore['ao'] = $request->ao_other;
        }

        // Jika 'Lainnya' dipilih untuk Leader, gunakan nilai dari input teks
        if ($request->leader === 'Other') {
            $dataToStore['leader'] = $request->leader_other;
        }

        // Buat data baru
        Pencairan::create($dataToStore);

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('pencairan.index')
                         ->with('success', 'Data pencairan baru berhasil ditambahkan.');
    }
    
    /**
     * Memperbarui data di database.
     */
    public function update(Request $request, Pencairan $pencairan)
    {
        $request->validate([
            // Validasi unik diupdate agar mengabaikan data yang sedang diedit
            'nomor_kontrak' => 'required|string|max:255|unique:pencairans,nomor_kontrak,' . $pencairan->id,
            'nama_nasabah' => 'required|string|max:255',
            'tanggal_transaksi' => 'required|date',
            'tgl_jatuh_tempo' => 'required|date',
            'plafon' => 'required|numeric|min:0',
            'sisa_baki_debet' => 'required|numeric|min:0',
            'jenis_skim' => 'required|string|max:255',
            'keterangan' => 'required|string|max:255',
            'ao' => 'required|string|max:255',
            'ao_other' => 'required_if:ao,Other|nullable|string|max:255',
            'cabang_tujuan' => 'required|string|max:255',
            'nomor_rekening' => 'nullable|string|max:255',
            'growth' => 'nullable|numeric',
            'leader' => 'nullable|string|max:255',
            'leader_other' => 'required_if:leader,Other|nullable|string|max:255',
        ]);

        $dataToUpdate = $request->except(['_token', '_method', 'ao_other', 'leader_other']);

        if ($request->ao === 'Other') {
            $dataToUpdate['ao'] = $request->ao_other;
        }
        if ($request->leader === 'Other') {
            $dataToUpdate['leader'] = $request->leader_other;
        }
        
        $pencairan->update($dataToUpdate);

        return redirect()->route('pencairan.index')->with('success', 'Data pencairan berhasil diperbarui.');
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(Pencairan $pencairan)
    {
        $pencairan->delete();

        return redirect()->route('pencairan.index')
                         ->with('success', 'Data pencairan berhasil dihapus.');
    }
}

