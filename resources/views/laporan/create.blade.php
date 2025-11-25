@extends('layouts.ao')

@section('title', 'Input Laporan Harian')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12 col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Form Laporan Kunjungan</h4>
                    </div>
                    <a href="{{ route('laporan.riwayat') }}" class="btn btn-sm btn-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    {{-- Tampilkan Error Validasi jika ada --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            {{-- 1. Tanggal & Supervisi --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tanggal">Hari / Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="supervisi">Supervisi (Leader) <span class="text-danger">*</span></label>
                                <select class="form-select" id="supervisi" name="supervisi" required>
                                    <option value="" selected disabled>Pilih Leader...</option>
                                    @foreach($leaders as $leader)
                                        <option value="{{ $leader->name }}">{{ $leader->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- 2. Sesuai Kolom Excel --}}
                            <div class="col-md-12 mb-3">
                                {{-- Kolom Excel: PERORANGAN/INSTANSI --}}
                                <label class="form-label" for="kategori_target">PERORANGAN / INSTANSI <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kategori_target" name="kategori_target" 
                                       placeholder="Salin persis dari kolom Excel 'Perorangan/Instansi'" 
                                       value="{{ old('kategori_target') }}" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                {{-- Kolom Excel: CALON NASABAH (Bebas isi Nama Orang / Instansi / Banyak Nama) --}}
                                <label class="form-label" for="nama_target">CALON NASABAH <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_target" name="nama_target" 
                                       placeholder="Salin persis dari kolom Excel 'Calon Nasabah'" 
                                       value="{{ old('nama_target') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="jenis_pekerjaan">Jenis Usaha / Pekerjaan</label>
                                <input type="text" class="form-control" id="jenis_pekerjaan" name="jenis_pekerjaan" placeholder="Cth: ASN, Dagang, Guru" value="{{ old('jenis_pekerjaan') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="no_telepon">Nomor HP / WA</label>
                                <input type="text" class="form-control" id="no_telepon" name="no_telepon" placeholder="0812xxx" value="{{ old('no_telepon') }}">
                            </div>

                            {{-- 3. Hasil & Dokumentasi --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="hasil_kunjungan">Hasil Kunjungan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="hasil_kunjungan" name="hasil_kunjungan" rows="3" placeholder="Tuliskan hasil prospek..." required>{{ old('hasil_kunjungan') }}</textarea>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="foto_dokumentasi">Foto Dokumentasi</label>
                                <input type="file" class="form-control" id="foto_dokumentasi" name="foto_dokumentasi" accept="image/*">
                                <small class="text-muted">Format: JPG/PNG. Maks 5MB.</small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="reset" class="btn btn-danger me-2">Reset</button>
                            <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection