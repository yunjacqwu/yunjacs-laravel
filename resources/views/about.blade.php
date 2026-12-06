@extends('layouts.app')

@section('title', 'About')

@section('content')
    <section class="flex h-[250px] flex-col items-center justify-center bg-cover bg-center px-5 text-center max-[600px]:h-[180px]" style="background-image: url({{ asset('img/b1.jpg') }})">
        <h2 class="m-0 mb-1.5 text-[56px] font-extrabold leading-[1.1] text-white max-[600px]:text-4xl">#KnowUs</h2>
        <p class="m-0 text-lg font-bold text-white max-[600px]:text-sm">Experience the Difference of Our Trusted Brand</p>
    </section>

    <main class="mx-auto w-[min(1170px,100%-40px)] pt-28 pb-[166px]">
        {{-- Feature rows: text and photo swap sides --}}
        <section class="flex items-start justify-between gap-10 max-[900px]:flex-col">
            <div class="max-w-[600px] flex-1">
                <h3 class="m-0 mb-4 whitespace-nowrap text-[44px] font-extrabold leading-[52px] text-ink max-[900px]:whitespace-normal max-[900px]:text-[30px] max-[900px]:leading-[38px]"><span class="text-[40px]" aria-hidden="true">🔥</span> Always On-Trend</h3>
                <p class="m-0 mb-4 text-[17px] leading-[21px] text-ink">Stay updated with the latest drops and timeless staples—carefully selected so you don’t have to scroll for hours.</p>
            </div>
            <div class="relative h-[260px] w-[470px] flex-none overflow-hidden max-[900px]:aspect-[470/260] max-[900px]:h-auto max-[900px]:w-full">
                <img class="absolute left-0 top-[-288px] block h-auto w-[470px] max-w-none max-[900px]:left-0 max-[900px]:top-0 max-[900px]:w-full" src="{{ asset('img/ab%201.jpg') }}" alt="">
            </div>
        </section>

        <section class="mt-[107px] flex items-start justify-start gap-[53px] max-[900px]:flex-col-reverse">
            <div class="relative h-[260px] w-[470px] flex-none overflow-hidden max-[900px]:aspect-[470/260] max-[900px]:h-auto max-[900px]:w-full">
                <img class="absolute left-[-21px] top-[-229px] block h-auto w-[510px] max-w-none max-[900px]:left-0 max-[900px]:top-0 max-[900px]:w-full" src="{{ asset('img/ab%202.jpg') }}" alt="">
            </div>
            <div class="max-w-[600px] flex-1">
                <h3 class="m-0 mb-4 whitespace-nowrap text-[44px] font-extrabold leading-[52px] text-ink max-[900px]:whitespace-normal max-[900px]:text-[30px] max-[900px]:leading-[38px]"><span class="text-[40px]" aria-hidden="true">⚡</span> Smooth Experience</h3>
                <p class="m-0 mb-4 text-[17px] leading-[21px] text-ink">From browsing to checkout, everything’s built to be fast, simple, and stress-free.</p>
            </div>
        </section>

        <section class="mt-[107px] flex items-start justify-between gap-10 max-[900px]:flex-col">
            <div class="max-w-[600px] flex-1">
                <h3 class="m-0 mb-4 whitespace-nowrap text-[44px] font-extrabold leading-[52px] text-ink max-[900px]:whitespace-normal max-[900px]:text-[30px] max-[900px]:leading-[38px]"><span class="text-[40px]" aria-hidden="true">📦</span> Fast &amp; Reliable Delivery</h3>
                <p class="m-0 mb-4 text-[17px] leading-[21px] text-ink">What you see is what you get—authentic products, ready to ship, tracked to your door.</p>
                <p class="m-0 mb-4 text-[17px] leading-[21px] text-ink">Fresh drops. Clean visuals. Easy checkouts.<br>No loud branding. No fake scarcity.<br>Just sneakers, delivered right.</p>
                <a href="{{ url('/shop') }}" class="mt-[7px] inline-flex h-[50px] w-[137px] items-center justify-center rounded-lg bg-accent text-[17px] font-bold text-white no-underline transition-colors duration-300 hover:bg-accent-dark hover:text-white">Shop</a>
            </div>
            <div class="relative h-[260px] w-[470px] flex-none overflow-hidden max-[900px]:aspect-[470/260] max-[900px]:h-auto max-[900px]:w-full">
                <img class="absolute left-[-7px] top-[-99px] block h-auto w-[500px] max-w-none max-[900px]:left-0 max-[900px]:top-0 max-[900px]:w-full" src="{{ asset('img/ab%203.jpg') }}" alt="">
            </div>
        </section>
    </main>

    {{-- Testimonials: placeholder text until real reviews exist --}}
    <section class="bg-[#d9d9d9] pt-[45px] pb-[74px]" aria-labelledby="testimonials-title">
        <div class="mx-auto w-[min(1230px,100%-40px)]">
            <h3 id="testimonials-title" class="mb-14 ml-[25px] text-xl font-bold leading-[26px] text-ink">Testimonials</h3>
            <div class="flex gap-5 max-[900px]:flex-col">
                @foreach (['B' => 'brian', 'K' => 'ken', 'L' => 'lluv'] as $initial => $name)
                    <article class="box-border h-[215px] flex-1 rounded-lg bg-white px-[30px] pt-[29px] shadow-[0_2px_6px_rgba(0,0,0,0.06)] max-[900px]:h-auto">
                        <div class="flex items-center gap-4">
                            <span class="inline-flex h-[55px] w-[55px] flex-none items-center justify-center rounded-full bg-[#bdbdbd] text-[22px] font-bold text-white" aria-hidden="true">{{ $initial }}</span>
                            <div class="min-w-0 flex-1">
                                <strong class="block text-[18px] font-medium leading-6">{{ $name }}</strong>
                                <span class="block text-base leading-5 text-muted">Customer</span>
                            </div>
                            <div class="flex gap-1 text-[15px] text-accent" aria-label="5 out of 5 stars">
                                @for ($i = 0; $i < 5; $i++)
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="mt-[22px] mb-0 text-[15px] leading-[21px] text-[#3a3a3a]">Pellentesque eu nibh eget mauris congue mattis mattis nec tellus. Phasellus imperdiet elit eu magna dictum, bibendum cursus velit sodales. Donec sed neque eget</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
