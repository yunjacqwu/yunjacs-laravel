<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>yunjac's | @yield('title', 'Account')</title>
    {{ \Illuminate\Support\Facades\Vite::fonts(['montserrat']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink bg-white">
    {{-- Halaman login dan register tidak punya header dan footer, sesuai Figma --}}
    <main class="flex min-h-screen items-center justify-center p-6">
        <div class="flex w-full max-w-[718px] overflow-hidden rounded-2xl bg-white shadow-[0_10px_30px_rgba(0,0,0,0.12)] max-[700px]:max-w-[420px] max-[700px]:flex-col">
            <div class="w-1/2 bg-[#e9edf0] bg-cover bg-center max-[700px]:h-44 max-[700px]:w-full" style="background-image: url({{ asset('img/login.png') }})" aria-hidden="true"></div>

            <div class="flex w-1/2 flex-col justify-center px-12 py-10 max-[700px]:w-full max-[700px]:px-8">
                <h1 class="mb-8 text-center text-xl font-bold">@yield('heading')</h1>

                @if (session('status'))
                    <p class="mb-4 text-sm text-accent" role="status">{{ session('status') }}</p>
                @endif

                @if ($errors->any())
                    <div class="mb-4 text-sm text-[#b3261e]" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('form')
            </div>
        </div>
    </main>
</body>
</html>
