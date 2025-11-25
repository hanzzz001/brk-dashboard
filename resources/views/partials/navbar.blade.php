<style>
    /* [FIX] Mencegah background jadi biru tua saat diklik */
    .dropdown-item.custom-drop-item:active, 
    .dropdown-item.custom-drop-item:focus {
        background-color: #f5f6fa !important; /* Abu-abu lembut */
        color: #333 !important; /* Teks tetap gelap */
    }
    
    /* [FIX] Khusus tombol Logout (Merah) */
    .dropdown-item.custom-drop-item.text-danger:active,
    .dropdown-item.custom-drop-item.text-danger:focus {
        background-color: #fff5f5 !important; /* Merah sangat pudar */
        color: #c03221 !important; /* Teks tetap merah */
    }
</style>

<!--Nav Start-->
<nav class="nav navbar navbar-expand-lg navbar-light iq-navbar">
  <div class="container-fluid navbar-inner">
    <div class="input-group search-input">
      <span class="input-group-text" id="search-input">
        <svg class="icon-18" width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="11.7669" cy="11.7666" r="8.98856" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></circle>
          <path d="M18.0186 18.4851L21.5426 22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </span>
      <input type="search" class="form-control" placeholder="Search...">
    </div>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="mb-2 navbar-nav ms-auto align-items-center navbar-list mb-lg-0">
        <li class="nav-item dropdown">
          <a class="py-0 nav-link d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset('assets/images/avatars/01.png') }}" alt="User-Profile" class="img-fluid avatar avatar-50 avatar-rounded">
            <div class="caption ms-3 d-none d-md-block ">
                <h6 class="mb-0 caption-title">{{ Auth::user()->name }}</h6>
                <p class="mb-0 caption-sub-title">
                    @if(Auth::user()->role == 'admin')
                        Leader
                    @elseif(Auth::user()->role == 'ao')
                        Account Officer
                    @elseif(Auth::user()->role == 'pimpinan')
                        Pimpinan Cabang
                    @else
                        User
                    @endif
                </p>
            </div>
          </a>
          
          {{-- Dropdown Menu --}}
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2" aria-labelledby="navbarDropdown" style="min-width: 220px;">
              
              <li><h6 class="dropdown-header text-uppercase text-secondary font-size-12">Akun Saya</h6></li>

              {{-- Menu Ubah Password --}}
              <li>
                  {{-- [UPDATE] Tambahkan class 'custom-drop-item' --}}
                  <a class="dropdown-item custom-drop-item d-flex align-items-center py-2" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                      <div class="bg-soft-primary p-2 rounded me-3">
                        <i class="fa-solid fa-key text-primary"></i>
                      </div>
                      <span class="fw-medium">Ubah Password</span>
                  </a>
              </li>
              
              <li><hr class="dropdown-divider my-2"></li>

              {{-- Menu Logout --}}
              <li>
                  <form method="POST" action="{{ route('logout') }}" class="m-0">
                      @csrf
                      {{-- [UPDATE] Tambahkan class 'custom-drop-item' --}}
                      <button type="submit" class="dropdown-item custom-drop-item d-flex align-items-center py-2 text-danger">
                          <div class="bg-soft-danger p-2 rounded me-3">
                            <i class="fa-solid fa-right-from-bracket text-danger"></i>
                          </div>
                          <span class="fw-bold">Logout</span>
                      </button>
                  </form>
              </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>  

<!-- Nav Header Component Start -->
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Hello {{ Auth::user()->name }}</h1>
                        <p>Semoga Hari mu Menyenangkan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('assets/images/dashboard/top-header1.png') }}" alt="header" class="theme-color-purple-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('assets/images/dashboard/top-header2.png') }}" alt="header" class="theme-color-blue-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('assets/images/dashboard/top-header3.png') }}" alt="header" class="theme-color-green-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('assets/images/dashboard/top-header4.png') }}" alt="header" class="theme-color-yellow-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('assets/images/dashboard/top-header5.png') }}" alt="header" class="theme-color-pink-img img-fluid w-100 h-100 animated-scaleX">
    </div>
</div>

{{-- ========================================================== --}}
{{-- MODAL UBAH PASSWORD --}}
{{-- ========================================================== --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Password Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-check-circle me-2"></i> Password berhasil diperbarui!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('put')

                    <div class="form-group mb-3">
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                               id="current_password" name="current_password" autocomplete="current-password">
                        @error('current_password', 'updatePassword') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                               id="password" name="password" autocomplete="new-password">
                        @error('password', 'updatePassword') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" 
                               id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                        @error('password_confirmation', 'updatePassword') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if($errors->hasBag('updatePassword') || session('status') === 'password-updated')
            var myModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
            myModal.show();
        @endif
    });
</script>