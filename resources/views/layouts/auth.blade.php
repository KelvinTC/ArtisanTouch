<!DOCTYPE html>
<html lang="en" data-menu-color="light">

<head>
    <meta charset="utf-8" />
    <title>{{ $title  }} | {{ config('app.name')  }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Steward Bank" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Theme Defaults -->
    <link rel="shortcut icon" href="{{ asset('images/favicon_0.png') }}">
    <script src="{{ asset('assets/js/hyper-config.j') }}s"></script>
    <link href="{{ asset('assets/css/app-saas.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- App Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>

<body class="authentication-bg">
<div id="app" class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
    <div class="container">
        <div class="row justify-content-center">
            @yield('content')
        </div>
        <!-- end row -->
    </div>
    <!-- end container -->
</div>
<!-- end page -->

<footer class="footer footer-alt">
    © {{ now()->format('Y') }} {{ config('app.name') }}
</footer>
<!-- Vendor js -->
<script src="{{ asset('assets/js/vendor.min.js') }}"></script>
<script src="{{ asset('assets/js/app.min.js') }}"></script>

</body>
</html>