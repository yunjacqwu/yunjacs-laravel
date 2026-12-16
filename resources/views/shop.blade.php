@extends('layouts.app')

@section('title', 'Shop')

@section('content')
    <section class="flex h-[250px] flex-col items-center justify-center bg-cover bg-center px-5 text-center max-[600px]:h-[180px]" style="background-image: url({{ asset('img/b1.jpg') }})">
        <h2 class="m-0 mb-1.5 text-[56px] font-extrabold leading-[1.1] text-white max-[600px]:text-4xl">#BuyItAtHome</h2>
        <p class="m-0 text-lg leading-[1.22] font-bold text-white max-[600px]:text-sm">Save more with coupons &amp; up to 40% off!</p>
    </section>

    <main class="px-[8%] pt-14 pb-28 max-[600px]:px-5 max-[600px]:pt-8">
        @if ($products->isEmpty())
            @if ($search !== '')
                <p class="py-20 text-center text-muted">Tidak ada produk untuk “{{ $search }}”.</p>
            @else
                <p class="py-20 text-center text-muted">Belum ada produk.</p>
            @endif
        @else
            @if ($search !== '')
                <p class="mb-6 text-muted">Hasil untuk “{{ $search }}”</p>
            @endif
            <div class="mx-auto grid max-w-[1000px] grid-cols-4 gap-6 max-[1024px]:grid-cols-2 max-[600px]:gap-3.5">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif

        @if ($products->hasPages())
            <nav class="mt-12 flex items-center justify-center gap-[18px]" aria-label="Halaman produk">
                @if ($products->previousPageUrl())
                    <a class="inline-flex h-11 w-11 items-center justify-center text-[22px] text-accent hover:text-accent focus-visible:outline-3 focus-visible:outline-accent focus-visible:outline-offset-2" href="{{ $products->previousPageUrl() }}" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
                @endif

                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if ($page === $products->currentPage())
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-accent text-xl font-extrabold text-white" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="inline-flex h-11 w-11 items-center justify-center rounded-full text-xl font-extrabold text-muted hover:text-accent focus-visible:outline-3 focus-visible:outline-accent focus-visible:outline-offset-2" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($products->nextPageUrl())
                    <a class="inline-flex h-11 w-11 items-center justify-center text-[22px] text-accent hover:text-accent focus-visible:outline-3 focus-visible:outline-accent focus-visible:outline-offset-2" href="{{ $products->nextPageUrl() }}" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
                @endif
            </nav>
        @endif
    </main>
@endsection
