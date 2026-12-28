<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'eLEARNING')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="{{ asset('elearning/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('elearning/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('elearning/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('elearning/css/style.css') }}" rel="stylesheet">
</head>
<body>
    @include('landing.partials.navbar')

    @yield('content')

    @include('landing.partials.footer')

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('elearning/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('elearning/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('elearning/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('elearning/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('elearning/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>