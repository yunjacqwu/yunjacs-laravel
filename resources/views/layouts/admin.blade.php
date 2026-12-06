<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>yunjac's Admin | @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{ \Illuminate\Support\Facades\Vite::fonts(['montserrat']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f6f8] font-sans text-ink">
<div class="flex min-h-screen">
    <aside class="flex w-60 shrink-0 flex-col border-r border-line bg-white">
        <a class="block px-6 py-6 no-underline" href="{{ route('admin.dashboard') }}">
            <img class="block h-auto w-[130px]" src="{{ asset('img/shoe-logo.svg') }}" alt="SHOE Admin" width="130">
        </a>
        @php($link = 'flex items-center gap-3 border-l-[3px] px-6 py-3 text-[15px] no-underline hover:bg-[#f3f7f5] hover:text-ink')
        <nav class="flex flex-col" aria-label="Admin">
            @foreach ([
                ['admin.dashboard', 'Dashboard', 'fa-solid fa-gauge', 'admin.dashboard'],
                ['admin.products.index', 'Products', 'fa-solid fa-shoe-prints', 'admin.products.*'],
                ['admin.categories.index', 'Categories', 'fa-solid fa-tags', 'admin.categories.*'],
                ['admin.orders.index', 'Orders', 'fa-solid fa-receipt', 'admin.orders.*'],
                ['admin.users.index', 'Users', 'fa-solid fa-users', 'admin.users.*'],
            ] as [$route, $label, $icon, $active])
                @php($on = request()->routeIs($active))
                <a class="{{ $link }} {{ $on ? 'border-accent bg-[#eaf2ee] font-bold text-ink' : 'border-transparent text-muted' }}" href="{{ route($route) }}" @if ($on) aria-current="page" @endif>
                    <i class="{{ $icon }} w-5 text-center" aria-hidden="true"></i>{{ $label }}
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b border-line bg-white px-8 py-4">
            <h1 class="m-0 text-xl font-bold">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-5 text-sm">
                <a class="font-semibold text-accent no-underline hover:underline" href="{{ url('/') }}">Lihat toko</a>
                <span class="text-muted">{{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="font-semibold text-[#d93025] hover:underline" type="submit">Log-out</button>
                </form>
            </div>
        </header>

        <main class="p-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border-l-4 border-accent bg-[#e7f4ed] px-4 py-3 text-sm text-[#054d2a]" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
