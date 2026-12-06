<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>yunjac's | @yield('title', 'Account')</title>
    @yield('head')
    {{ \Illuminate\Support\Facades\Vite::fonts(['montserrat']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink {{ ($intro ?? false) ? 'intro' : '' }} @yield('body-class')">
    {{-- Halaman login dan register tidak punya header dan footer, sesuai login.css lama --}}
    <main class="login-main">
        <div class="login-row">
            <div class="login-side" aria-hidden="true">
                {{-- Slideshow: each slide holds for 4s with 1s crossfades, see login-slide in app.css --}}
                @foreach (['login.png', 'login1.jpg', 'login2.jpg', 'login3.jpg', 'login4.jpg'] as $i => $file)
                    <span class="login-slide" style="--i: {{ $i }}; background-image: url('{{ asset('img/' . $file) }}')"></span>
                @endforeach
            </div>

            <div class="login-right">
                <div class="login-box">
                    <header class="login-title">@yield('heading')</header>

                    @if (session('status'))
                        <p class="mb-4 text-center text-sm text-accent" role="status">{{ session('status') }}</p>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 rounded-md bg-[#fdecea] px-3 py-2 text-sm text-[#b3261e]" role="alert">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @yield('form')
                </div>
            </div>
        </div>
    </main>
</body>
</html>
