@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- Hero: the Yeezy banner image, with the text on the left and the caption bottom right --}}
    <section class="relative flex h-[840px] items-center overflow-hidden bg-[#e3e2e3] bg-cover bg-center bg-no-repeat px-[8%] py-20 max-[1280px]:bg-[position:20%_center] max-[600px]:h-auto max-[600px]:flex-col max-[600px]:items-start max-[600px]:px-5 max-[600px]:py-14" style="background-image: url({{ asset('img/home/hero.png') }})">
        <div class="relative z-10 max-w-[42%] max-[1024px]:max-w-[52%] max-[600px]:max-w-full">
            <p class="m-0 mb-2 text-base font-bold">Trade-in-Offer</p>
            <h1 class="m-0 text-[44px] font-extrabold leading-[1.1] max-[1280px]:text-4xl max-[600px]:text-[32px]">Super value deals</h1>
            <h2 class="mt-1 mb-4 text-[44px] font-extrabold leading-[1.1] text-accent max-[1280px]:text-4xl max-[600px]:text-[32px]">On all Sneakers</h2>
            <p class="mb-7 text-base">Save more with coupons &amp; up to 40% off!</p>
            <a class="hover-btn inline-flex min-h-11 items-center rounded-full bg-accent px-8 py-3 text-base font-bold text-white no-underline hover:bg-[#075f34] hover:text-white" href="{{ route('shop') }}">Shop</a>
        </div>
        <img class="absolute right-[8%] bottom-9 h-auto w-[218px] max-[600px]:static max-[600px]:mt-6" src="{{ asset('img/home/yeezy-caption.png') }}" alt="Yeezy Boost 350 V2" width="218" height="65">
    </section>

    <section class="px-[8%] py-20 max-[600px]:px-5 max-[600px]:py-14" aria-labelledby="featured-title">
        <h2 class="m-0 mb-10 text-center text-4xl font-extrabold max-[600px]:text-[26px]" id="featured-title">Featured Products</h2>
        <p class="-mt-7 mb-10 text-center text-sm text-muted">Summer Collection</p>
        <div class="mx-auto grid max-w-[1000px] grid-cols-4 gap-6 max-[1000px]:grid-cols-3 max-[700px]:grid-cols-2 max-[600px]:gap-3">
            @foreach ($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    {{-- Repair Service banner --}}
    <section class="bg-cover bg-center px-[8%] py-20 text-center text-white max-[600px]:px-5 max-[600px]:py-14 max-[768px]:h-auto md:h-[30vh] md:py-0 md:flex md:flex-col md:items-center md:justify-center" style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url({{ asset('img/banner/b2.jpg') }})">
        <h4 class="m-0 mb-2 text-base font-normal">Repair Service</h4>
        <h2 class="m-0 mb-6 text-4xl font-extrabold max-[600px]:text-[26px]">Up to <span class="text-[#ef3636]">40% off</span> - All Sneakers</h2>
        <a class="hover-btn inline-flex min-h-11 items-center rounded-full bg-white px-8 py-3 text-base font-bold text-[#1c1c1c] no-underline hover:bg-[#ececec] hover:text-[#1c1c1c]" href="{{ route('shop') }}">Explore More</a>
    </section>

    <section class="px-[8%] py-20 max-[600px]:px-5 max-[600px]:py-14" aria-labelledby="arrivals-title">
        <h2 class="m-0 mb-10 text-center text-4xl font-extrabold max-[600px]:text-[26px]" id="arrivals-title">New Arrivals</h2>
        <p class="-mt-7 mb-10 text-center text-sm text-muted">Summer Collection</p>
        <div class="mx-auto grid max-w-[1000px] grid-cols-4 gap-6 max-[1000px]:grid-cols-3 max-[700px]:grid-cols-2 max-[600px]:gap-3">
            @foreach ($newArrivals as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    {{-- Two large promo boxes, then three tiles --}}
    <section class="mx-auto grid max-w-[1170px] grid-cols-2 gap-9 pt-5 max-[700px]:grid-cols-1 max-[600px]:px-5">
        @foreach ([
            ['bg' => 'b17', 'label' => 'Crazy deals', 'title' => 'Buy 1 get 1 free apparel', 'text' => 'The best Sneakers in on sale at Shoe'],
            ['bg' => 'b10', 'label' => 'Springs/Summer', 'title' => 'Upcomming Season', 'text' => 'The best Sneakers in on sale at Shoe'],
        ] as $box)
            <a class="hover-card flex min-h-[317px] flex-col justify-end rounded-xl bg-cover bg-left px-8 pt-0 pb-[67px] text-white no-underline max-[600px]:px-6 max-[600px]:py-10" style="background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url({{ asset('img/banner/'.$box['bg'].'.jpg') }})" href="{{ route('shop') }}">
                <h4 class="m-0 text-base font-normal leading-6">{{ $box['label'] }}</h4>
                <h2 class="mt-0 mb-1 text-[36px] leading-[43px] font-extrabold max-[600px]:text-[26px]">{{ $box['title'] }}</h2>
                <p class="mt-0 mb-3.5 text-sm leading-6">{{ $box['text'] }}</p>
                <span class="hover-btn inline-flex min-h-[50px] w-fit items-center rounded-full bg-white px-6 text-[15px] font-semibold text-[#1c1c1c] hover:bg-[#ececec]">Learn More</span>
            </a>
        @endforeach
    </section>

    <section class="mx-auto mt-9 grid max-w-[1170px] grid-cols-3 gap-9 pb-20 max-[1024px]:grid-cols-1 max-[600px]:px-5">
        @foreach ([
            ['bg' => 'b7', 'title' => 'SEASONAL SALE', 'text' => 'Winter Collection -50% OFF', 'pad' => 'px-[42px]', 'size' => 'text-[32px]'],
            ['bg' => 'b4', 'title' => 'NEW FOOTWEAR COLLECTION', 'text' => 'Spring / Summer 2023', 'pad' => 'px-5', 'size' => 'whitespace-nowrap text-[20px]'],
            ['bg' => 'b18', 'title' => 'APPARELS', 'text' => 'New Trendy Prints', 'pad' => 'px-[30px]', 'size' => 'text-[32px]'],
        ] as $tile)
            <a class="hover-card flex min-h-[215px] flex-col justify-start rounded-xl bg-cover bg-center {{ $tile['pad'] }} pt-[79px] text-white no-underline" style="background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url({{ asset('img/banner/'.$tile['bg'].'.jpg') }})" href="{{ route('shop') }}">
                <h3 class="m-0 {{ $tile['size'] }} leading-10 font-extrabold text-white">{{ $tile['title'] }}</h3>
                <p class="m-0 text-[17px] leading-5 text-[#ef3636]">{{ $tile['text'] }}</p>
            </a>
        @endforeach
    </section>
@endsection
