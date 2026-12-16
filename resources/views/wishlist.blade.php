@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')
    @include('partials.account-banner', ['title' => '#Wishlist', 'text' => 'Products you have saved'])

    <main class="grid grid-cols-[312px_minmax(0,1fr)] items-start gap-6 px-[4.1667%] pt-12 pb-16 max-[1000px]:grid-cols-1 max-[1000px]:px-5 max-[1000px]:pt-8">
        @include('partials.account-nav', ['active' => 'wishlist'])

        <section class="min-w-0 rounded-lg border border-line bg-white p-6" aria-labelledby="wishlist-title">
            <h2 class="m-0 mb-6 text-[19.5px] font-medium leading-[27px]" id="wishlist-title">Wishlist</h2>

            @if ($items->isEmpty())
                <p class="py-12 text-center text-muted">You have no saved products yet. <a class="font-bold text-accent" href="{{ route('shop') }}">Start shopping</a></p>
            @else
                <div class="grid grid-cols-[repeat(auto-fill,232px)] gap-6">
                    @foreach ($items as $item)
                        {{-- Unsaving here removes the card from the list (see the wish-btn script in app.js) --}}
                        <div data-wish-item>
                            @include('partials.product-card', ['product' => $item])
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
