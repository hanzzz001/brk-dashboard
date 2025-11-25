@extends('layouts.ao')

@section('title', 'Riwayat Laporan Saya')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Riwayat Laporan Harian</h4>
                    </div>
                    {{-- Tombol Tambah DIHAPUS karena sudah ada di Sidebar --}}
                </div>
                <div class="card-body">
                    {{-- Alert Sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        {{-- Tetap tanpa data-toggle="data-table" agar tidak error --}}
                        <table id="datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Target / Nasabah</th>
                                    <th>Kategori</th>
                                    <th>Hasil Kunjungan</th>
                                    {{-- [BARU] Kolom Status --}}
                                    <th class="text-center">Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($laporans as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                        <td>
                                            <h6 class="mb-0">{{ $item->nama_target }}</h6>
                                            <small class="text-muted">{{ $item->jenis_pekerjaan ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <span class="text-dark">{{ $item->kategori_target }}</span>
                                        </td>
                                        <td>
                                            {{ Str::limit($item->hasil_kunjungan, 50) }}
                                        </td>
                                        {{-- [BARU] Logika Badge Status --}}
                                        <td class="text-center">
                                            @if($item->status == 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($item->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif($item->status == 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{-- Tombol Detail --}}
                                            <button type="button" class="btn btn-sm btn-info btn-icon" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailLaporanModal"
                                                data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMMM Y') }}"
                                                data-target="{{ $item->nama_target }}"
                                                data-kategori="{{ $item->kategori_target }}"
                                                data-pekerjaan="{{ $item->jenis_pekerjaan ?? '-' }}"
                                                data-telepon="{{ $item->no_telepon ?? '-' }}"
                                                data-supervisi="{{ $item->supervisi }}"
                                                data-hasil="{{ $item->hasil_kunjungan }}"
                                                data-status="{{ ucfirst($item->status) }}" {{-- Kirim status ke modal juga --}}
                                                data-foto="{{ $item->foto_dokumentasi ? asset('storage/' . $item->foto_dokumentasi) : '' }}">
                                                <span class="btn-inner">
                                                    <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M22 12C22 17.52 17.52 22 12 22C6.48 22 2 17.52 2 12C2 6.48 6.48 2 12 2C17.52 2 22 6.48 22 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M12 8V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M11.9945 16H12.0035" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </span>
                                            </button>
                                        </td>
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

{{-- MODAL DETAIL LAPORAN --}}
<div class="modal fade" id="detailLaporanModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Laporan Kunjungan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modal-detail-body">
        {{-- Konten akan diisi via JavaScript --}}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Init DataTables
        if (window.jQuery) {
            if ($.fn.DataTable.isDataTable('#datatable')) {
                $('#datatable').DataTable().destroy();
            }

            $('#datatable').DataTable({
                "order": [[ 1, "desc" ]], 
                "language": {
                    "search": "Cari Laporan:",
                    "paginate": { "previous": "Sebelumnya", "next": "Berikutnya" },
                    "zeroRecords": "Belum ada laporan yang ditemukan",
                    "emptyTable": "Belum ada data laporan tersedia"
                }
            });
        }

        // 2. Logika Modal Detail
        var detailModal = document.getElementById('detailLaporanModal');
        if(detailModal) {
            detailModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var data = {
                    tanggal: button.getAttribute('data-tanggal'),
                    target: button.getAttribute('data-target'),
                    kategori: button.getAttribute('data-kategori'),
                    pekerjaan: button.getAttribute('data-pekerjaan'),
                    telepon: button.getAttribute('data-telepon'),
                    supervisi: button.getAttribute('data-supervisi'),
                    hasil: button.getAttribute('data-hasil'),
                    status: button.getAttribute('data-status'), // Ambil status
                    foto: button.getAttribute('data-foto')
                };

                var modalBody = document.getElementById('modal-detail-body');
                
                // Badge Status di Modal
                var statusBadge = '';
                if(data.status === 'Approved') statusBadge = '<span class="badge bg-success ms-2">Disetujui</span>';
                else if(data.status === 'Rejected') statusBadge = '<span class="badge bg-danger ms-2">Ditolak</span>';
                else statusBadge = '<span class="badge bg-warning text-dark ms-2">Menunggu Konfirmasi</span>';

                var fotoHtml = '';
                if(data.foto) {
                    fotoHtml = `
                        <div class="mt-3 text-center">
                            <p class="mb-2 fw-bold">Dokumentasi:</p>
                            <img src="${data.foto}" class="img-fluid rounded border shadow-sm" style="max-height: 300px;" alt="Dokumentasi">
                        </div>
                    `;
                } else {
                    fotoHtml = `<div class="mt-3 text-center text-muted"><em>Tidak ada dokumentasi foto.</em></div>`;
                }

                modalBody.innerHTML = `
                    <div class="alert alert-light border mb-3 d-flex align-items-center justify-content-between">
                        <strong>Status Laporan:</strong>
                        ${statusBadge}
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small text-muted">Hari / Tanggal</label>
                            <p class="fw-bold text-dark">${data.tanggal}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Supervisi (Leader)</label>
                            <p class="fw-bold text-dark">${data.supervisi}</p>
                        </div>
                        <div class="col-md-12"><hr class="my-1"></div>
                        
                        <div class="col-md-6">
                            <label class="small text-muted">Target Nasabah</label>
                            <p class="fw-bold text-primary">${data.target} <span class="badge bg-secondary ms-2">${data.kategori}</span></p>
                        </div>
                         <div class="col-md-6">
                            <label class="small text-muted">Pekerjaan / Usaha</label>
                            <p class="fw-bold text-dark">${data.pekerjaan}</p>
                        </div>
                         <div class="col-md-6">
                            <label class="small text-muted">Nomor HP</label>
                            <p class="fw-bold text-dark">${data.telepon}</p>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="p-3 bg-soft-primary rounded">
                                <label class="small text-primary fw-bold mb-1">Hasil Kunjungan:</label>
                                <p class="mb-0 text-dark" style="white-space: pre-line;">${data.hasil}</p>
                            </div>
                        </div>
                    </div>
                    ${fotoHtml}
                `;
            });
        }
    });
</script>
@endpush