<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Dashboard AO') | BRK Syariah</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/logoBrkMini.png') }}">
    
    <!-- Hope Ui Design System Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=4.0.0') }}">
    
    <!-- Custom Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css?v=1.0.4') }}">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="ao-layout"> 
    <!-- loader Start -->
    <div id="loading">
      <div class="loader simple-loader">
          <div class="loader-body"></div>
      </div>
    </div>
    <!-- loader END -->
    
    {{-- 1. KITA PANGGIL KEMBALI SIDEBAR DI SINI --}}
    @include('partials.sidebar')  {{-- << TAMBAHKAN BARIS INI --}}

    <main class="main-content">
      <div class="position-relative iq-banner">
        @include('partials.navbar')
      </div>
      
      @yield('content')

      @include('partials.footer')
    </main>
    
    @include('partials.scripts')
  </body>
</html>