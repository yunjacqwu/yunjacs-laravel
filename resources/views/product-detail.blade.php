@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <section class="grid grid-cols-[minmax(0,5fr)_minmax(0,6fr)] items-start gap-16 px-[8%] pt-20 max-[900px]:grid-cols-1 max-[900px]:gap-8 max-[900px]:pt-12 max-[600px]:px-5">
        <div>
            <img class="block h-auto w-full object-contain max-h-[560px] max-[900px]:max-h-[380px]" src="{{ asset('uploads/product/' . $product->image) }}" alt="{{ $product->name }}">
        </div>

        <div class="text-left">
            <p class="mb-7 text-sm font-bold text-ink"><a class="text-ink no-underline hover:text-accent" href="{{ url('/shop') }}">Shop</a> / Detail</p>
            <h1 class="mb-2 text-[26px] font-extrabold leading-[1.25]">{{ $product->name }}</h1>
            <p class="mb-7 text-4xl font-extrabold leading-[1.1] max-[600px]:text-[30px]">Rp{{ $product->price }}</p>
            @php($inStock = (int) $product->quantity > 0)
            <p class="mb-4 text-sm font-bold">Stock Total: {{ $product->quantity }}</p>

            <div class="mb-4 flex flex-wrap items-center gap-3">
                <span class="min-w-[90px] text-base font-bold" id="size-label">Size :</span>
                <div class="flex flex-wrap gap-2" role="group" aria-labelledby="size-label" id="size-list">
                    @foreach (range(40, 44) as $size)
                        <button type="button" class="size-btn h-11 min-w-[46px] rounded-lg bg-[#d9d9d9] px-3 text-sm font-bold text-ink hover:bg-[#bdbdbd] aria-pressed:bg-accent aria-pressed:text-white" aria-pressed="false">{{ $size }}</button>
                    @endforeach
                </div>
            </div>

            <div class="mb-4 flex flex-wrap items-center gap-3">
                <span class="min-w-[90px] text-base font-bold" id="qty-label">Quantity :</span>
                <div class="inline-flex items-center gap-1 rounded-lg bg-[#d9d9d9] px-1" role="group" aria-labelledby="qty-label">
                    <button type="button" class="h-11 min-w-9 rounded-lg text-lg font-bold text-ink hover:bg-[#bdbdbd]" id="decrease-btn" aria-label="Kurangi jumlah">&minus;</button>
                    <input type="number" class="h-11 w-11 border-0 bg-transparent text-center text-sm font-bold text-ink [-moz-appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" id="quantity-input" value="1" min="1" max="{{ $product->quantity }}" readonly aria-label="Jumlah">
                    <button type="button" class="h-11 min-w-9 rounded-lg text-lg font-bold text-ink hover:bg-[#bdbdbd]" id="increase-btn" aria-label="Tambah jumlah">+</button>
                </div>
            </div>

            <button type="button" class="hover-btn mt-3 h-[52px] rounded-[10px] bg-accent px-8 text-base font-bold text-white enabled:hover:bg-[#075f34] disabled:cursor-not-allowed disabled:bg-[#9e9e9e]" id="add-to-cart-btn" data-product-id="{{ $product->id }}" data-add-url="{{ url('/cart/add') }}" data-cart-url="{{ url('/cart') }}" data-login-url="{{ route('login') }}" data-guest="{{ auth()->check() ? '0' : '1' }}" @disabled(! $inStock)>{{ $inStock ? (auth()->check() ? 'Add To Cart' : 'Login to Add To Cart') : 'Out of stock' }}</button>
            <p class="mt-2.5 min-h-6 text-sm font-semibold text-[#b3261e]" id="cart-msg" role="alert"></p>

            <h2 class="mt-8 mb-3 text-lg font-extrabold">Product Details</h2>
            <div>
                <p class="mb-3 max-w-[560px] text-[15px] leading-[1.7] text-[#1a1a1a]">{{ trim($product->long_description ?? '') }}</p>
                <p class="mb-3 max-w-[560px] text-[15px] leading-[1.7] text-[#1a1a1a]">{{ trim($product->small_description ?? '') }}</p>
            </div>
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="mx-auto w-[min(1180px,100%-40px)] pt-24 pb-28 max-[600px]:pt-16">
            <h2 class="mb-2 text-center text-4xl font-extrabold max-[600px]:text-[26px]">Featured Products</h2>
            <p class="mb-10 text-center text-sm text-muted">Summer Collection New Morden Design</p>
            <div class="mx-auto grid max-w-[1000px] grid-cols-4 gap-6 max-[1024px]:grid-cols-2 max-[600px]:gap-3.5">
                @foreach ($featured as $item)
                    @include('partials.product-card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif

    <script>
        (function () {
            var sizeButtons = document.querySelectorAll('.size-btn');
            var input = document.getElementById('quantity-input');
            var cartBtn = document.getElementById('add-to-cart-btn');
            var msg = document.getElementById('cart-msg');
            var selected = null;

            // One size at a time; clicking the chosen size again clears it
            sizeButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (selected) { selected.setAttribute('aria-pressed', 'false'); }
                    if (selected === btn) { selected = null; return; }
                    btn.setAttribute('aria-pressed', 'true');
                    selected = btn;
                    msg.textContent = '';
                });
            });

            document.getElementById('increase-btn').addEventListener('click', function () {
                var value = parseInt(input.value, 10), max = parseInt(input.max, 10);
                if (value < max) input.value = value + 1;
            });
            document.getElementById('decrease-btn').addEventListener('click', function () {
                var value = parseInt(input.value, 10), min = parseInt(input.min, 10);
                if (value > min) input.value = value - 1;
            });

            cartBtn.addEventListener('click', function () {
                if (cartBtn.dataset.guest === '1') { window.location.href = cartBtn.dataset.loginUrl; return; }
                if (!selected) { msg.textContent = 'Pilih ukuran dulu.'; return; }
                cartBtn.disabled = true;
                msg.textContent = '';

                fetch(cartBtn.dataset.addUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: new URLSearchParams({
                        product_id: cartBtn.dataset.productId,
                        quantity: input.value,
                        size: selected.textContent.trim()
                    })
                }).then(function (res) {
                    if (res.ok) { window.location.href = cartBtn.dataset.cartUrl; return; }
                    if (res.status === 401) { window.location.href = cartBtn.dataset.loginUrl; return; }
                    throw new Error('HTTP ' + res.status);
                }).catch(function () {
                    msg.textContent = 'Gagal menambahkan ke keranjang. Coba lagi.';
                    cartBtn.disabled = false;
                });
            });
        })();
    </script>
@endsection
