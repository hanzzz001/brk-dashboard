<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
  <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>Login | BRK Syariah Dashboard</title>
      
      <!-- Favicon -->
      <link rel="shortcut icon" href="{{ asset('assets/images/logoBrkMini.png') }}">
      
      <!-- Hope Ui Design System Css -->
      <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=4.0.0') }}">
      
      <!-- Custom Css -->
      <link rel="stylesheet" href="{{ asset('assets/css/custom.css?v=1.0.3') }}">
  </head>
  <body class=" " data-bs-spy="scroll" data-bs-target="#elements-section" data-bs-offset="0" tabindex="0">
    <!-- loader Start -->
    <div id="loading">
      <div class="loader simple-loader">
          <div class="loader-body">
          </div>
      </div>
    </div>
    <!-- loader END -->
    
    <div class="wrapper">
        <section class="login-content">
            <div class="row m-0 align-items-center bg-white vh-100">            
                <div class="col-md-6">
                    <div class="row justify-content-center">
                        <div class="col-md-10">
                            <div class="card card-transparent shadow-none d-flex justify-content-center mb-0 auth-card">
                                <div class="card-body">
                                    <a href="{{ route('dashboard') }}" class="navbar-brand d-flex align-items-center mb-3">
                                        <img src="{{ asset('assets/images/logoBrk.png') }}" class="img-fluid" alt="Logo BRK Syariah" style="max-width: 250px;">
                                    </a>
                                    
                                    {{ $slot }}

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- [PERUBAHAN] Mengganti <img> dengan div background-image untuk kontrol yang lebih baik --}}
                <div class="col-md-6 d-md-block d-none p-0 mt-n1 vh-100 overflow-hidden" 
                     style="background: url('{{ asset('assets/images/auth/gedung2.png') }}') no-repeat center center; background-size: cover;">
                    {{-- Gambar sekarang menjadi latar belakang div ini --}}
                </div>
            </div>
        </section>
    </div>
    
    <!-- Library Bundle Script -->
    <script src="{{ asset('assets/js/core/libs.min.js') }}"></script>
    <!-- App Script -->
    <script src="{{ asset('assets/js/hope-ui.js') }}" defer></script>
  </body>
</html>

