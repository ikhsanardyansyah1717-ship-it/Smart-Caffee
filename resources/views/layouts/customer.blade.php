<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('favicon.png') }}?v=20261130d">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=20261130d">

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>
        @yield('title', 'Quattro Coffee')
    </title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    {{-- Font Awesome --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    {{-- CSS Customer --}}
    <link
        rel="stylesheet"
       href="{{ asset('css/customer.css') }}?v=20261201-privacy-terms-modern-2"
    >

    {{-- CSS tambahan --}}
    @stack('styles')
</head>

<body>

    {{-- CONTENT --}}
    @yield('content')

    {{-- SCRIPT TAMBAHAN --}}
    @stack('scripts')

    <script src="{{ asset('js/customer-language.js') }}?v=6"></script>

<script src="{{ asset('js/notifications.js') }}?v=20261130-auto-dismiss-4s"></script>
    @vite('resources/js/app.js')
</body>

</html>


