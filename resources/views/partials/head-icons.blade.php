<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48.png') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<meta name="theme-color" content="#0B5E4E">
<meta name="apple-mobile-web-app-title" content="Inventaris">
@auth
{{-- Pasang sebagai aplikasi hanya untuk pegawai yang login; tamu yang memindai stiker QR tidak ditawari. --}}
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="halodek-sw" content="{{ asset('sw.js') }}">
@endauth
