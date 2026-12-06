<!DOCTYPE html>
<html lang="id" class="{{ request()->query('from') === 'login' ? 'arrive-hidden' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>yunjac's | @yield('title', 'Home')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{ \Illuminate\Support\Facades\Vite::fonts(['montserrat']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink bg-white">
    <noscript><style>html.arrive-hidden body { opacity: 1; }</style></noscript>
    @include('partials.header')

    @yield('content')

    @include('partials.footer')
</body>
</html>
