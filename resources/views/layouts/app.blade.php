<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Secure Image Encryption Dashboard</title>
    <link rel="stylesheet" href="{{ asset('public/assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/style-web.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('public/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/app.js') }}"></script>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        @include('layouts/sidebar')
        <!-- Main Content -->
        <div class="main-content">
            @yield('content')
        </div>
        
    </body>
</html>
