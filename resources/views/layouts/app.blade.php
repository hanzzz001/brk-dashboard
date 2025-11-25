<!doctype html>
<html lang="en" dir="ltr">
  <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>@yield('title', 'Dashboard') | BRK Syariah</title>
      
      <!-- Favicon -->
      <link rel="shortcut icon" href="{{ asset('assets/images/logoBrkMini.png') }}">
      
      <!-- Library / Plugin Css Build -->
      <link rel="stylesheet" href="{{ asset('assets/css/core/libs.min.css') }}">
      
      <!-- Aos Animation Css -->
      <link rel="stylesheet" href="{{ asset('assets/vendor/aos/dist/aos.css') }}">
      
      <!-- Hope Ui Design System Css -->
      <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=4.0.0') }}">
      
      <!-- Custom Css -->
      <link rel="stylesheet" href="{{ asset('assets/css/custom.css?v=1.0.3') }}">
      
      <!-- Dark Css -->
      <link rel="stylesheet" href="{{ asset('assets/css/dark.min.css') }}">
      
      <!-- Customizer Css -->
      <link rel="stylesheet" href="{{ asset('assets/css/customizer.min.css') }}">
      
      <!-- RTL Css -->
      <link rel="stylesheet" href="{{ asset('assets/css/rtl.min.css') }}">
      
      <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  </head>
  <body class="  ">
    <!-- loader Start -->
    <div id="loading">
      <div class="loader simple-loader">
          <div class="loader-body">
          </div>
      </div>    </div>
    <!-- loader END -->
    
    {{-- 1. Memanggil Sidebar --}}
    @include('partials.sidebar')

    <main class="main-content">
      
      {{-- 2. Memanggil Navbar dan Banner Header --}}
      @include('partials.navbar')
      
      {{-- 3. Di sinilah KONTEN UTAMA dari setiap halaman akan ditampilkan --}}
      @yield('content')
      
      {{-- 4. Memanggil Footer --}}
      @include('partials.footer')
      
    </main>
    <!-- Wrapper End-->

    <!-- Library Bundle Script -->
    <script src="{{ asset('assets/js/core/libs.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/external.min.js') }}"></script>
    <script src="{{ asset('assets/js/charts/widgetcharts.js') }}"></script>
    <script src="{{ asset('assets/js/charts/vectore-chart.js') }}"></script>
    <script src="{{ asset('assets/js/charts/dashboard.js') }}" ></script>
    <script src="{{ asset('assets/js/plugins/fslightbox.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/setting.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/slider-tabs.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/form-wizard.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/dist/aos.js') }}"></script>
    <script src="{{ asset('assets/js/hope-ui.js') }}" defer></script>
    
    {{-- 5. Tempat untuk skrip khusus halaman (seperti skrip chart) --}}
    @stack('page-scripts')
    @stack('scripts') {{-- <-- TAMBAHKAN BARIS INI --}}
  </body>
</html>

