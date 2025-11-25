@extends('layouts.app')

@section('title', 'Manajemen Data Pencairan')

@section('content')
<div class="conatiner-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Data Pencairan</h4>
                    </div>
                    <div class="header-action">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPencairanModal">
                            Tambah Data Baru
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No. Kontrak</th>
                                    <th>Nama Nasabah</th>
                                    <th>Tanggal Transaksi</th>
                                    <th>Plafon</th>
                                    <th>AO</th>
                                    <th style="min-width: 140px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pencairans as $data)
                                    <tr>
                                        <td>{{ $data->nomor_kontrak }}</td>
                                        <td>{{ $data->nama_nasabah }}</td>
                                        <td data-order="{{ \Carbon\Carbon::parse($data->tanggal_transaksi)->timestamp }}">
                                            {{ \Carbon\Carbon::parse($data->tanggal_transaksi)->format('d M Y') }}
                                        </td>
                                        <td>Rp {{ number_format($data->plafon, 0, ',', '.') }}</td>
                                        <td>{{ $data->ao }}</td>
                                        <td>
                                            <div class="flex align-items-center list-user-action">
                                                <a class="btn btn-sm btn-icon btn-info" data-bs-toggle="modal" data-bs-target="#detailModal" 
                                                   href="#"
                                                   data-kontrak="{{ $data->nomor_kontrak }}"
                                                   data-nasabah="{{ $data->nama_nasabah }}"
                                                   data-rekening="{{ $data->nomor_rekening ?? '-' }}"
                                                   data-tanggal_transaksi="{{ \Carbon\Carbon::parse($data->tanggal_transaksi)->format('d F Y') }}"
                                                   data-jatuh_tempo="{{ \Carbon\Carbon::parse($data->tgl_jatuh_tempo)->format('d F Y') }}"
                                                   data-plafon="Rp {{ number_format($data->plafon, 0, ',', '.') }}"
                                                   data-baki_debet="Rp {{ number_format($data->sisa_baki_debet, 0, ',', '.') }}"
                                                   data-growth="{{ $data->growth ?? '0' }}%"
                                                   data-skim="{{ $data->jenis_skim }}"
                                                   data-keterangan="{{ $data->keterangan }}"
                                                   data-ao="{{ $data->ao }}"
                                                   data-leader="{{ $data->leader ?? '-' }}"
                                                   data-cabang="{{ $data->cabang_tujuan }}">
                                                    <span class="btn-inner">
                                                        <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M22 12C22 17.52 17.52 22 12 22C6.48 22 2 17.52 2 12C2 6.48 6.48 2 12 2C17.52 2 22 6.48 22 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M12 8V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M11.9945 16H12.0035" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </span>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-warning" data-bs-toggle="modal" data-bs-target="#editPencairanModal"
                                                   href="#"
                                                   data-id="{{ $data->id }}"
                                                   data-nomor_kontrak="{{ $data->nomor_kontrak }}"
                                                   data-nama_nasabah="{{ $data->nama_nasabah }}"
                                                   data-nomor_rekening="{{ $data->nomor_rekening }}"
                                                   data-tanggal_transaksi="{{ $data->tanggal_transaksi }}"
                                                   data-tgl_jatuh_tempo="{{ $data->tgl_jatuh_tempo }}"
                                                   data-plafon="{{ $data->plafon }}"
                                                   data-sisa_baki_debet="{{ $data->sisa_baki_debet }}"
                                                   data-growth="{{ $data->growth }}"
                                                   data-jenis_skim="{{ $data->jenis_skim }}"
                                                   data-keterangan="{{ $data->keterangan }}"
                                                   data-ao="{{ $data->ao }}"
                                                   data-leader="{{ $data->leader }}"
                                                   data-cabang_tujuan="{{ $data->cabang_tujuan }}">
                                                    <span class="btn-inner">
                                                        <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M11.4925 2.78906H7.75349C4.67849 2.78906 2.75049 4.96606 2.75049 8.04806V16.3621C2.75049 19.4441 4.66949 21.6211 7.75349 21.6211H16.5775C19.6625 21.6211 21.5815 19.4441 21.5815 16.3621V12.3341" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.82812 10.921L16.3011 3.44799C17.2321 2.51799 18.7411 2.51799 19.6721 3.44799L20.8891 4.66499C21.8201 5.59599 21.8201 7.10599 20.8891 8.03599L13.3801 15.545C12.9731 15.952 12.4211 16.181 11.8451 16.181H8.09912L8.19312 12.401C8.20712 11.845 8.43412 11.315 8.82812 10.921Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M15.1655 4.60254L19.7315 9.16854" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </span>
                                                </a>
                                                <form action="{{ route('pencairan.destroy', $data->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-icon btn-danger">
                                                        <span class="btn-inner">
                                                            <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                                                <path d="M19.3248 9.46826C19.3248 9.46826 18.7818 16.2033 18.4668 19.0403C18.3168 20.3953 17.4798 21.1893 16.1088 21.2143C13.4998 21.2613 10.8878 21.2643 8.27979 21.2093C6.96079 21.1823 6.13779 20.3783 5.99079 19.0473C5.67379 16.1853 5.13379 9.46826 5.13379 9.46826" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M20.708 6.23975H3.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M17.4406 6.23973C16.6556 6.23973 15.9796 5.68473 15.8256 4.91573L15.5826 3.69973C15.4326 3.13873 14.9246 2.75073 14.3456 2.75073H10.1126C9.53358 2.75073 9.02558 3.13873 8.87558 3.69973L8.63258 4.91573C8.47858 5.68473 7.80258 6.23973 7.01758 6.23973" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL UNTUK DETAIL DATA --}}
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">Detail Data Pencairan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="modal-content-body">
            {{-- Konten detail akan dimuat di sini oleh JavaScript --}}
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL UNTUK TAMBAH DATA BARU --}}
<div class="modal fade" id="createPencairanModal" tabindex="-1" aria-labelledby="createPencairanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createPencairanModalLabel">Tambah Data Pencairan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('pencairan.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Kontrak *</label>
                    <input type="text" class="form-control @error('nomor_kontrak') is-invalid @enderror" name="nomor_kontrak" value="{{ old('nomor_kontrak') }}" required>
                    @error('nomor_kontrak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Nasabah *</label>
                    <input type="text" class="form-control @error('nama_nasabah') is-invalid @enderror" name="nama_nasabah" value="{{ old('nama_nasabah') }}" required>
                    @error('nama_nasabah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Rekening</label>
                    <input type="text" class="form-control" name="nomor_rekening" value="{{ old('nomor_rekening') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Transaksi *</label>
                    <input type="date" class="form-control @error('tanggal_transaksi') is-invalid @enderror" name="tanggal_transaksi" value="{{ old('tanggal_transaksi') }}" required>
                    @error('tanggal_transaksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Jatuh Tempo *</label>
                    <input type="date" class="form-control @error('tgl_jatuh_tempo') is-invalid @enderror" name="tgl_jatuh_tempo" value="{{ old('tgl_jatuh_tempo') }}" required>
                    @error('tgl_jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                 <div class="col-md-6 mb-3">
                    <label class="form-label">Plafon *</label>
                    <input type="number" class="form-control @error('plafon') is-invalid @enderror" name="plafon" value="{{ old('plafon') }}" required>
                    @error('plafon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sisa Baki Debet *</label>
                    <input type="number" class="form-control @error('sisa_baki_debet') is-invalid @enderror" name="sisa_baki_debet" value="{{ old('sisa_baki_debet') }}" required>
                    @error('sisa_baki_debet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                 <div class="col-md-6 mb-3">
                    <label class="form-label">Growth (%)</label>
                    <input type="number" step="0.01" class="form-control" name="growth" value="{{ old('growth') }}">
                </div>
                 <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Skim *</label>
                    <select class="form-select @error('jenis_skim') is-invalid @enderror" name="jenis_skim" required>
                        <option selected disabled value="">Pilih Jenis Skim...</option>
                        @foreach($jenisSkims as $skim)
                            <option value="{{ $skim }}" {{ old('jenis_skim') == $skim ? 'selected' : '' }}>{{ $skim }}</option>
                        @endforeach
                    </select>
                    @error('jenis_skim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Keterangan *</label>
                    <select class="form-select @error('keterangan') is-invalid @enderror" name="keterangan" required>
                        <option selected disabled value="">Pilih Keterangan...</option>
                        @foreach($keterangans as $ket)
                            <option value="{{ $ket }}" {{ old('keterangan') == $ket ? 'selected' : '' }}>{{ $ket }}</option>
                        @endforeach
                    </select>
                    @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Account Officer (AO) *</label>
                    <select class="form-select @error('ao') is-invalid @enderror" id="ao_select" name="ao" required>
                        <option selected disabled value="">Pilih AO...</option>
                        @foreach($aos as $ao_option)
                            <option value="{{ $ao_option }}" {{ old('ao') == $ao_option ? 'selected' : '' }}>{{ $ao_option }}</option>
                        @endforeach
                        <option value="Other" {{ old('ao') == 'Other' ? 'selected' : '' }}>Lainnya (Input Baru)...</option>
                    </select>
                    @error('ao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3" id="other_ao_container" style="{{ old('ao') == 'Other' ? '' : 'display: none;' }}">
                    <label class="form-label">Nama AO Baru *</label>
                    <input type="text" class="form-control @error('ao_other') is-invalid @enderror" id="ao_other_input" name="ao_other" value="{{ old('ao_other') }}">
                    @error('ao_other') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                 <div class="col-md-6 mb-3">
                    <label class="form-label">Leader</label>
                    <select class="form-select" id="leader_select" name="leader">
                        <option selected value="">Pilih Leader (Opsional)...</option>
                        @foreach($leaders as $leader_option)
                            <option value="{{ $leader_option }}" {{ old('leader') == $leader_option ? 'selected' : '' }}>{{ $leader_option }}</option>
                        @endforeach
                        <option value="Other" {{ old('leader') == 'Other' ? 'selected' : '' }}>Lainnya (Input Baru)...</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3" id="other_leader_container" style="{{ old('leader') == 'Other' ? '' : 'display: none;' }}">
                    <label class="form-label">Nama Leader Baru *</label>
                    <input type="text" class="form-control @error('leader_other') is-invalid @enderror" id="leader_other_input" name="leader_other" value="{{ old('leader_other') }}">
                    @error('leader_other') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                 <div class="col-md-6 mb-3">
                    <label class="form-label">Cabang Tujuan *</label>
                    <input type="text" class="form-control @error('cabang_tujuan') is-invalid @enderror" name="cabang_tujuan" value="{{ old('cabang_tujuan') }}" required>
                    @error('cabang_tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- MODAL UNTUK EDIT DATA --}}
<div class="modal fade" id="editPencairanModal" tabindex="-1" aria-labelledby="editPencairanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editPencairanModalLabel">Edit Data Pencairan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editForm" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="edit_nomor_kontrak" class="form-label">Nomor Kontrak *</label>
                    <input type="text" class="form-control" name="nomor_kontrak" id="edit_nomor_kontrak" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="edit_nama_nasabah" class="form-label">Nama Nasabah *</label>
                    <input type="text" class="form-control" name="nama_nasabah" id="edit_nama_nasabah" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="edit_nomor_rekening" class="form-label">Nomor Rekening</label>
                    <input type="text" class="form-control" name="nomor_rekening" id="edit_nomor_rekening">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="edit_tanggal_transaksi" class="form-label">Tanggal Transaksi *</label>
                    <input type="date" class="form-control" name="tanggal_transaksi" id="edit_tanggal_transaksi" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="edit_tgl_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo *</label>
                    <input type="date" class="form-control" name="tgl_jatuh_tempo" id="edit_tgl_jatuh_tempo" required>
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="edit_plafon" class="form-label">Plafon *</label>
                    <input type="number" class="form-control" name="plafon" id="edit_plafon" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="edit_sisa_baki_debet" class="form-label">Sisa Baki Debet *</label>
                    <input type="number" class="form-control" name="sisa_baki_debet" id="edit_sisa_baki_debet" required>
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="edit_growth" class="form-label">Growth (%)</label>
                    <input type="number" step="0.01" class="form-control" name="growth" id="edit_growth">
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="edit_jenis_skim" class="form-label">Jenis Skim *</label>
                    <select class="form-select" name="jenis_skim" id="edit_jenis_skim" required>
                        <option disabled value="">Pilih Jenis Skim...</option>
                        @foreach($jenisSkims as $skim)
                            <option value="{{ $skim }}">{{ $skim }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="edit_keterangan" class="form-label">Keterangan *</label>
                    <select class="form-select" name="keterangan" id="edit_keterangan" required>
                        <option disabled value="">Pilih Keterangan...</option>
                        @foreach($keterangans as $ket)
                            <option value="{{ $ket }}">{{ $ket }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="edit_ao_select" class="form-label">Account Officer (AO) *</label>
                    <select class="form-select" name="ao" id="edit_ao_select" required>
                        <option disabled value="">Pilih AO...</option>
                        @foreach($aos as $ao_option)
                            <option value="{{ $ao_option }}">{{ $ao_option }}</option>
                        @endforeach
                        <option value="Other">Lainnya (Input Baru)...</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3" id="edit_other_ao_container" style="display: none;">
                    <label for="ao_other" class="form-label">Nama AO Baru *</label>
                    <input type="text" class="form-control" name="ao_other" id="edit_ao_other_input">
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="edit_leader_select" class="form-label">Leader</label>
                    <select class="form-select" name="leader" id="edit_leader_select">
                        <option value="">Pilih Leader (Opsional)...</option>
                        @foreach($leaders as $leader_option)
                            <option value="{{ $leader_option }}">{{ $leader_option }}</option>
                        @endforeach
                        <option value="Other">Lainnya (Input Baru)...</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3" id="edit_other_leader_container" style="display: none;">
                    <label for="leader_other" class="form-label">Nama Leader Baru *</label>
                    <input type="text" class="form-control" name="leader_other" id="edit_leader_other_input">
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="edit_cabang_tujuan" class="form-label">Cabang Tujuan *</label>
                    <input type="text" class="form-control" name="cabang_tujuan" id="edit_cabang_tujuan" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Update Data</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (window.jQuery) {
            $('#datatable').DataTable({"order": [[ 2, "desc" ]]});
        }
        
        var detailModal = document.getElementById('detailModal');
        if(detailModal) {
            detailModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var modalBody = detailModal.querySelector('#modal-content-body');
                var data = {
                    kontrak: button.getAttribute('data-kontrak'),
                    nasabah: button.getAttribute('data-nasabah'),
                    rekening: button.getAttribute('data-rekening'),
                    tanggal_transaksi: button.getAttribute('data-tanggal_transaksi'),
                    jatuh_tempo: button.getAttribute('data-jatuh_tempo'),
                    plafon: button.getAttribute('data-plafon'),
                    baki_debet: button.getAttribute('data-baki_debet'),
                    growth: button.getAttribute('data-growth'),
                    skim: button.getAttribute('data-skim'),
                    keterangan: button.getAttribute('data-keterangan'),
                    ao: button.getAttribute('data-ao'),
                    leader: button.getAttribute('data-leader'),
                    cabang: button.getAttribute('data-cabang')
                };
                modalBody.innerHTML = `
                    <dl class="row">
                        <dt class="col-sm-4">Nomor Kontrak</dt> <dd class="col-sm-8">: ${data.kontrak}</dd>
                        <dt class="col-sm-4">Nama Nasabah</dt> <dd class="col-sm-8">: ${data.nasabah}</dd>
                        <dt class="col-sm-4">Nomor Rekening</dt> <dd class="col-sm-8">: ${data.rekening}</dd>
                        <hr class="my-2">
                        <dt class="col-sm-4">Tanggal Transaksi</dt> <dd class="col-sm-8">: ${data.tanggal_transaksi}</dd>
                        <dt class="col-sm-4">Tanggal Jatuh Tempo</dt> <dd class="col-sm-8">: ${data.jatuh_tempo}</dd>
                        <hr class="my-2">
                        <dt class="col-sm-4">Plafon</dt> <dd class="col-sm-8">: ${data.plafon}</dd>
                        <dt class="col-sm-4">Sisa Baki Debet</dt> <dd class="col-sm-8">: ${data.baki_debet}</dd>
                        <dt class="col-sm-4">Growth</dt> <dd class="col-sm-8">: ${data.growth}</dd>
                        <hr class="my-2">
                        <dt class="col-sm-4">Jenis Skim</dt> <dd class="col-sm-8">: ${data.skim}</dd>
                        <dt class="col-sm-4">Keterangan</dt> <dd class="col-sm-8">: ${data.keterangan}</dd>
                        <hr class="my-2">
                        <dt class="col-sm-4">Account Officer (AO)</dt> <dd class="col-sm-8">: ${data.ao}</dd>
                        <dt class="col-sm-4">Leader</dt> <dd class="col-sm-8">: ${data.leader}</dd>
                        <dt class="col-sm-4">Cabang Tujuan</dt> <dd class="col-sm-8">: ${data.cabang}</dd>
                    </dl>
                `;
            });
        }

        var editModal = document.getElementById('editPencairanModal');
        if(editModal) {
            editModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                var form = editModal.querySelector('#editForm');
                var actionUrl = "{{ url('pencairan') }}/" + id;
                form.setAttribute('action', actionUrl);

                // [PERBAIKAN] Menggunakan mapping yang benar
                const fieldMapping = {
                    'nomor_kontrak': 'edit_nomor_kontrak',
                    'nama_nasabah': 'edit_nama_nasabah',
                    'nomor_rekening': 'edit_nomor_rekening',
                    'tanggal_transaksi': 'edit_tanggal_transaksi',
                    'tgl_jatuh_tempo': 'edit_tgl_jatuh_tempo',
                    'plafon': 'edit_plafon',
                    'sisa_baki_debet': 'edit_sisa_baki_debet',
                    'growth': 'edit_growth',
                    'jenis_skim': 'edit_jenis_skim',
                    'keterangan': 'edit_keterangan',
                    'ao': 'edit_ao_select',
                    'leader': 'edit_leader_select',
                    'cabang_tujuan': 'edit_cabang_tujuan'
                };

                for (const fieldName in fieldMapping) {
                    const inputId = fieldMapping[fieldName];
                    const value = button.getAttribute('data-' + fieldName);
                    const inputElement = document.getElementById(inputId);

                    if (inputElement) {
                        if (inputElement.tagName === 'SELECT') {
                            var optionExists = Array.from(inputElement.options).some(opt => opt.value === value);
                            if (optionExists) {
                                inputElement.value = value;
                            } else if (value && value.trim() !== '' && value.trim() !== '-') {
                                inputElement.value = 'Other';
                                let otherContainerId = 'edit_other_' + (fieldName === 'ao' ? 'ao' : 'leader') + '_container';
                                let otherContainer = document.getElementById(otherContainerId);
                                if(otherContainer) {
                                    otherContainer.querySelector('input').value = value;
                                }
                            } else {
                                inputElement.value = '';
                            }
                        } else {
                            inputElement.value = value;
                        }
                    }
                }
                
                editModal.querySelector('#edit_ao_select').dispatchEvent(new Event('change'));
                editModal.querySelector('#edit_leader_select').dispatchEvent(new Event('change'));
            });
        }
        
        var deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var action = button.getAttribute('data-action');
                var nasabah = button.getAttribute('data-nasabah');
                
                var form = deleteModal.querySelector('#deleteForm');
                form.setAttribute('action', action);
                
                var nasabahNameSpan = deleteModal.querySelector('#nasabahNameToDelete');
                nasabahNameSpan.textContent = nasabah;
            });
        }

        function setupOtherField(selectId, containerId, inputId, isRequired) {
            const selectElement = document.getElementById(selectId);
            const containerElement = document.getElementById(containerId);
            const inputElement = document.getElementById(inputId);

            if(!selectElement || !containerElement || !inputElement) return;

            function toggleVisibility() {
                if (selectElement.value === 'Other') {
                    containerElement.style.display = 'block';
                    if(isRequired) {
                        inputElement.setAttribute('required', 'required');
                    }
                } else {
                    containerElement.style.display = 'none';
                    inputElement.removeAttribute('required');
                    inputElement.value = '';
                }
            }
            selectElement.addEventListener('change', toggleVisibility);
            toggleVisibility();
        }

        // Untuk form create
        setupOtherField('ao_select', 'other_ao_container', 'ao_other_input', true);
        setupOtherField('leader_select', 'other_leader_container', 'leader_other_input', true);
        // Untuk form edit
        setupOtherField('edit_ao_select', 'edit_other_ao_container', 'edit_ao_other_input', true);
        setupOtherField('edit_leader_select', 'edit_other_leader_container', 'edit_leader_other_input', true);

        @if($errors->any())
            var errorModalId = "{{ old('form_type') === 'edit' ? 'editPencairanModal' : 'createPencairanModal' }}";
            var errorModal = new bootstrap.Modal(document.getElementById(errorModalId));
            if(errorModalId === 'editPencairanModal'){
                // Jika error pada edit, kita perlu set action form secara manual
                var editForm = document.getElementById('editForm');
                var errorId = "{{ old('id') }}";
                editForm.action = "{{ url('pencairan') }}/" + errorId;
            }
            errorModal.show();
        @endif
    });
</script>
@endpush

