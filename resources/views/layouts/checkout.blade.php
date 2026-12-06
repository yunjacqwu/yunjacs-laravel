<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>yunjac's | @yield('title', 'Checkout')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{ \Illuminate\Support\Facades\Vite::fonts(['montserrat']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink bg-white">
    @hasSection('bar')
        <header class="flex items-center justify-between px-[8%] py-6 shadow-[0_4px_12px_rgba(0,0,0,0.12)] max-[700px]:px-5 max-[700px]:py-4">
            @yield('bar')
        </header>
    @endif

    @yield('content')

    @hasSection('footer')
        @yield('footer')
    @endif
</body>
</html>
