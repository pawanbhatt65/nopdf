<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NoPDF - Free PDF Extraction Tool')</title>

    {{-- meta --}}
    <meta name="description"
        content="NoPDF offers free tools to merge, split and convert PDF files directly in your browser—no installation, no watermark.">
    <meta name="keywords" content="merge pdf, split pdf, pdf converter, online pdf tools, PDF to Word">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://nopdf.in/">
    <meta name="theme-color" content="#3490dc">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" as="style"
        onload="this.onload=null;this.rel='stylesheet'" />

    {{-- <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet"> --}}
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
    </noscript>

    {{-- favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48" type="image/x-icon">
    
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('img/favicon/site.webmanifest') }}">

    {{-- tailwind css --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- CSS -->
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
    <link rel="preload" as="style" href="{{ asset('css/app.css') }}"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </noscript>
    @yield('styles')

    {{-- canonical-tag --}}
    <link rel="canonical" href="http://www.localhost:8000" />
</head>

<body>
    <div class="bg-gradient-to-b from-primary/10 to-white">
        @include('layouts.header')

        <main>
            @yield('content')
        </main>

        @include('layouts.footer')
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @yield('scripts')



    <script>
        @if (Session::has('message'))
            var type = "{{ Session::get('alert-type', 'info') }}"
            switch (type) {
                case 'info':

                    toastr.options.timeOut = 10000;
                    toastr.info("{{ Session::get('message') }}");
                    // var audio = new Audio('audio.mp3');
                    // audio.play();
                    break;
                case 'success':

                    toastr.options.timeOut = 10000;
                    toastr.success("{{ Session::get('message') }}");
                    // var audio = new Audio('audio.mp3');
                    // audio.play();

                    break;
                case 'warning':

                    toastr.options.timeOut = 10000;
                    toastr.warning("{{ Session::get('message') }}");
                    // var audio = new Audio('audio.mp3');
                    // audio.play();

                    break;
                case 'error':

                    toastr.options.timeOut = 10000;
                    toastr.error("{{ Session::get('message') }}");
                    // var audio = new Audio('audio.mp3');
                    // audio.play();

                    break;
            }
        @endif
    </script>
</body>

</html>
