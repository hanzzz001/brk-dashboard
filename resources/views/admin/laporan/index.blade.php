@extends('layouts.app')

@section('title', 'Laporan Masuk')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title">
                            @if(Auth::user()->role == 'pimpinan')
                                Arsip Laporan AO (Read-Only)
                            @else
                                Verifikasi Laporan Harian AO
                            @endif
                        </h4>
                    </div>
                    
                    {{-- Form Filter Tanggal --}}
                    <div class="header-action">
                        <form action="{{ route('admin.laporan.index') }}" method="GET" class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm">
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" title="Tanggal Mulai">
                                <span class="input-group-text bg-light">-</span>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" title="Tanggal Selesai">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                            @if(request('start_date'))
                                <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-secondary" title="Reset">
                                    <i class="fa-solid fa-rotate-right"></i>
                                </a>
                            @endif
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        <table id="laporanTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama AO</th>
                                    <th>Target / Nasabah</th>
                                    <th>Hasil Kunjungan</th>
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
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('assets/images/avatars/01.png') }}" class="img-fluid rounded-circle avatar-40 me-2" alt="user">
                                                <div>
                                                    <h6 class="mb-0">{{ $item->user->name ?? 'AO' }}</h6>
                                                    <small class="text-muted">{{ $item->user->unit_kantor ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="mb-0">{{ $item->nama_target }}</h6>
                                            <span class="text-muted small">{{ $item->kategori_target }}</span>
                                        </td>
                                        <td>{{ Str::limit($item->hasil_kunjungan, 40) }}</td>
                                        <td class="text-center">
                                            @if($item->status == 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($item->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif($item->status == 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{-- Tombol Aksi Berbeda Warna untuk Admin vs Pimpinan --}}
                                            <button type="button" 
                                                class="btn btn-sm {{ Auth::user()->role == 'admin' ? 'btn-primary' : 'btn-info' }} btn-icon" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#approvalModal"
                                                data-id="{{ $item->id }}"
                                                data-ao="{{ $item->user->name ?? '-' }}"
                                                data-nik="{{ $item->user->nik ?? '-' }}"
                                                data-unit="{{ $item->user->unit_kantor ?? '-' }}"
                                                data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMMM Y') }}"
                                                data-target="{{ $item->nama_target }}"
                                                data-kategori="{{ $item->kategori_target }}"
                                                data-supervisi="{{ $item->supervisi }}"
                                                data-hasil="{{ $item->hasil_kunjungan }}"
                                                data-foto="{{ $item->foto_dokumentasi ? asset('storage/' . $item->foto_dokumentasi) : '' }}"
                                                data-status="{{ $item->status }}">
                                                <span class="btn-inner">
                                                    @if(Auth::user()->role == 'admin')
                                                        <i class="fa-solid fa-pen-to-square"></i> Verifikasi
                                                    @else
                                                        <i class="fa-solid fa-eye"></i> Detail
                                                    @endif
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

{{-- MODAL DETAIL / APPROVAL --}}
<div class="modal fade" id="approvalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Laporan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         {{-- Header Data AO --}}
         <div class="alert alert-soft-primary border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-primary fw-bold">DATA ACCOUNT OFFICER</small>
                    <h5 class="mb-0" id="modal-ao-name">-</h5>
                    <small class="text-dark">NIK: <span id="modal-ao-nik">-</span> | Unit: <span id="modal-ao-unit">-</span></small>
                </div>
                <div class="text-end">
                     <small class="text-primary fw-bold">SUPERVISI</small>
                     <h6 class="mb-0" id="modal-supervisi">-</h6>
                </div>
            </div>
         </div>

         {{-- Isi Laporan --}}
         <div class="row g-3 mt-2">
            <div class="col-md-6">
                <label class="small text-muted">Hari / Tanggal</label>
                <p class="fw-bold text-dark" id="modal-tanggal">-</p>
            </div>
            <div class="col-md-6">
                 <label class="small text-muted">Target / Instansi</label>
                 <p class="fw-bold text-dark">
                    <span id="modal-target">-</span> <br>
                    <span class="badge bg-info" id="modal-kategori">-</span>
                 </p>
            </div>
            <div class="col-12">
                <div class="p-3 bg-light rounded border">
                    <label class="small text-primary fw-bold mb-1">Hasil Kunjungan:</label>
                    <p class="mb-0 text-dark" id="modal-hasil" style="white-space: pre-line;">-</p>
                </div>
            </div>
            <div class="col-12 text-center mt-3" id="modal-foto-container"></div>
         </div>
      </div>

      <div class="modal-footer d-flex justify-content-end">
        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Tutup</button>
        
        {{-- [LOGIKA PENTING] Tombol ACC/Tolak HANYA muncul untuk ADMIN (Leader) --}}
        @if(Auth::user()->role == 'admin')
            <div class="d-flex gap-2">
                 <form id="form-reject" action="" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak laporan ini?')">
                        <i class="fa-solid fa-times me-1"></i> Tolak
                    </button>
                 </form>

                 <form id="form-approve" action="" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-success">
                        <i class="fa-solid fa-check me-1"></i> Setujui
                    </button>
                 </form>
            </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (window.jQuery) {
             if ($.fn.DataTable.isDataTable('#laporanTable')) {
                $('#laporanTable').DataTable().destroy();
            }
            $('#laporanTable').DataTable({
                "order": [[ 1, "desc" ]],
                "language": { "search": "Cari Laporan:", "paginate": { "previous": "Sebelumnya", "next": "Berikutnya" } }
            });
        }

        var approvalModal = document.getElementById('approvalModal');
        if(approvalModal) {
            approvalModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                
                document.getElementById('modal-ao-name').innerText = button.getAttribute('data-ao');
                document.getElementById('modal-ao-nik').innerText = button.getAttribute('data-nik');
                document.getElementById('modal-ao-unit').innerText = button.getAttribute('data-unit');
                document.getElementById('modal-supervisi').innerText = button.getAttribute('data-supervisi');
                document.getElementById('modal-tanggal').innerText = button.getAttribute('data-tanggal');
                document.getElementById('modal-target').innerText = button.getAttribute('data-target');
                document.getElementById('modal-kategori').innerText = button.getAttribute('data-kategori');
                document.getElementById('modal-hasil').innerText = button.getAttribute('data-hasil');

                var fotoUrl = button.getAttribute('data-foto');
                var fotoContainer = document.getElementById('modal-foto-container');
                if(fotoUrl) {
                    fotoContainer.innerHTML = `<p class="mb-2 fw-bold text-muted">Dokumentasi:</p><img src="${fotoUrl}" class="img-fluid rounded shadow-sm" style="max-height: 350px;">`;
                } else {
                    fotoContainer.innerHTML = `<p class="text-muted"><em>Tidak ada dokumentasi foto.</em></p>`;
                }

                // URL Action hanya perlu di-set jika elemen form-nya ada (untuk Admin)
                var formReject = document.getElementById('form-reject');
                var formApprove = document.getElementById('form-approve');
                
                if(formReject && formApprove) {
                    var id = button.getAttribute('data-id');
                    var baseUrl = "{{ url('/admin/laporan') }}"; 
                    formReject.action = baseUrl + "/" + id + "/status";
                    formApprove.action = baseUrl + "/" + id + "/status";
                }
            });
        }
    });
</script>
@endpush