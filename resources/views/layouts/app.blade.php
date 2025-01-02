<!DOCTYPE html>
<html>
<head>
    {{-- <base href="https://upmsc.edu.ml/" /> --}}
    <title>@yield('title', 'Université Privée Mary Saint Claire - UPMSC Bamako')</title>
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/programmes.css') }}" rel="stylesheet">
    <link href="{{ asset('css/inscription.css') }}" rel="stylesheet">
    <script src="{{ asset('js/script.js') }}" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo.png') }}">
</head>
<body>
    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
