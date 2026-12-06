@extends('layouts.app')

@section('title', 'Order History')

@section('content')
    @include('partials.account-banner', ['title' => '#OrderHistory', 'text' => 'View your order status'])

    <main class="grid grid-cols-[312px_minmax(0,1fr)] items-start gap-6 px-[4.1667%] pt-12 pb-16 max-[1000px]:grid-cols-1 max-[1000px]:px-5 max-[1000px]:pt-8">
        @include('partials.account-nav', ['active' => 'orders'])

        <section class="min-w-0 rounded-lg border border-line bg-white" aria-labelledby="history-title">
            <h2 class="px-6 pt-4 pb-[18px] text-[19.5px] font-medium leading-[27px]" id="history-title">Order History</h2>

            @include('partials.order-table', ['orders' => $orders])

            @if ($pages > 1)
                @php($arrow = 'mx-3 inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink')
                @php($number = 'inline-flex h-9 w-9 items-center justify-center rounded-full text-sm text-muted no-underline hover:text-accent')
                <nav class="flex items-center justify-center pt-[25px] pb-[31px]" aria-label="Pages">
                    @if ($page > 1)
                        <a class="{{ $arrow }} transition-colors duration-300 hover:border-accent hover:text-accent" href="{{ route('orders', ['page' => $page - 1]) }}" aria-label="Previous page"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
                    @else
                        <span class="{{ $arrow }} bg-[#f1f1f1] text-[#b5b5b5]" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
                    @endif

                    @for ($i = 1; $i <= $pages; $i++)
                        @if ($i === $page)
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#0aa800] text-sm text-white" aria-current="page">{{ $i }}</span>
                        @else
                            <a class="{{ $number }}" href="{{ route('orders', ['page' => $i]) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    @if ($page < $pages)
                        <a class="{{ $arrow }} transition-colors duration-300 hover:border-accent hover:text-accent" href="{{ route('orders', ['page' => $page + 1]) }}" aria-label="Next page"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
                    @else
                        <span class="{{ $arrow }} bg-[#f1f1f1] text-[#b5b5b5]" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </nav>
            @endif
        </section>
    </main>
@endsection
