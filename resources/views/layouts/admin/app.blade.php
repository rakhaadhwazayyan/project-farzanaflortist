<!--
  Tata letak panel Admin & Owner Farzana Florist.
  Berbasis Volt Bootstrap 5 Dashboard (Themesberg) seperti pada proyek laravel-13.
-->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') - Farzana Florist</title>
    <meta name="author" content="Farzana Florist">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
    <meta name="theme-color" content="#493B32">

    {{-- start css --}}
    @include('layouts.admin.css')
    {{-- end css --}}
</head>

<body>
    {{-- start sidebar --}}
    @include('layouts.admin.sidebar')
    {{-- end sidebar --}}

    <main class="content">
        {{-- start header --}}
        @include('layouts.admin.header')
        {{-- end header --}}

        @include('layouts._alert')

        {{-- start main content --}}
        @yield('content')
        {{-- end main content --}}

        {{-- start footer--}}
        @include('layouts.admin.footer')
        {{-- end footer --}}
    </main>

    {{-- start js --}}
    @include('layouts.admin.js')
    {{-- end js --}}
    @include('layouts._lightbox')
    @stack('scripts')
</body>

</html>
