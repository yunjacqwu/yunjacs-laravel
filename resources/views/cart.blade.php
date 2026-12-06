@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <section class="flex h-[250px] flex-col items-center justify-center bg-cover bg-center px-5 text-center max-[600px]:h-[180px]" style="background-image: url({{ asset('img/b1.jpg') }})">
        <h2 class="m-0 mb-1.5 text-[56px] font-extrabold leading-[1.1] text-white max-[600px]:text-4xl">#Cart</h2>
        <p class="m-0 text-lg font-bold text-white max-[600px]:text-sm">Effortless Checkout. Shop with Confidence!</p>
    </section>

    <main class="mx-auto w-[min(1180px,100%-40px)] pt-[26px] pb-28 max-[600px]:pt-6">
        <a class="inline-flex h-[54px] w-[226px] items-center justify-center rounded-lg bg-accent text-lg font-bold text-white transition-colors duration-300 hover:bg-accent-dark hover:text-white" href="{{ url('/shop') }}">Return to Shop</a>

        <div class="mt-9 overflow-x-auto" id="cart" data-remove-url="{{ url('/cart/remove') }}" data-update-url="{{ url('/cart/update') }}">
            <table class="w-full border-collapse text-center">
                <thead>
                    <tr class="border-y border-[#cfcfcf]">
                        <th class="py-5 text-[22px] font-bold" scope="col">Remove</th>
                        <th class="py-5 text-[22px] font-bold" scope="col">Image</th>
                        <th class="py-5 text-[22px] font-bold" scope="col">Product</th>
                        <th class="py-5 text-[22px] font-bold" scope="col">Price</th>
                        <th class="py-5 text-[22px] font-bold" scope="col">Quantity</th>
                        <th class="py-5 text-[22px] font-bold" scope="col">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php($qty = (int) $item->quantity)
                        @php($max = max(1, (int) ($item->stock ?? $qty)))
                        <tr class="h-[100px]">
                            <td class="px-2">
                                <button type="button" class="cart-remove text-2xl" data-remove="{{ $item->id }}" aria-label="Hapus {{ $item->product_name }} dari keranjang"><i class="fa-regular fa-circle-xmark" aria-hidden="true"></i></button>
                            </td>
                            <td class="px-2"><img class="mx-auto h-14 w-28 object-contain" src="{{ asset('uploads/product/' . $item->image) }}" alt="{{ $item->product_name }}"></td>
                            <td class="px-2 text-[17px] font-bold">{{ $item->product_name }}({{ $item->product_size }})</td>
                            <td class="px-2 text-[22px] font-bold">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-2">
                                <div class="mx-auto inline-flex items-center gap-1 rounded-lg bg-[#d9d9d9] px-1" role="group" aria-label="Jumlah {{ $item->product_name }}">
                                    <button type="button" class="cart-qty h-11 w-11 rounded-lg text-lg font-bold hover:bg-[#bdbdbd] disabled:opacity-40 disabled:hover:bg-transparent" data-cart-id="{{ $item->id }}" data-quantity="{{ $qty - 1 }}" aria-label="Kurangi jumlah" @disabled($qty <= 1)>&minus;</button>
                                    <output class="min-w-6 text-base font-bold">{{ $qty }}</output>
                                    <button type="button" class="cart-qty h-11 w-11 rounded-lg text-lg font-bold hover:bg-[#bdbdbd] disabled:opacity-40 disabled:hover:bg-transparent" data-cart-id="{{ $item->id }}" data-quantity="{{ $qty + 1 }}" aria-label="Tambah jumlah" @disabled($qty >= $max)>+</button>
                                </div>
                            </td>
                            <td class="px-2 text-[22px] font-bold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-20 text-muted" colspan="6">Anda belum memasukkan produk ke dalam keranjang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-3 min-h-6 text-sm font-semibold text-[#b3261e]" id="cart-msg" role="alert"></p>

        <div class="mt-16 grid grid-cols-[minmax(0,1fr)_595px] items-start gap-14 max-[900px]:grid-cols-1">
            <div>
                <h3 class="mb-5 text-[22px] font-extrabold">Apply Voucer</h3>
                <form class="flex gap-4" id="voucher-form">
                    <input class="h-14 min-w-0 flex-1 rounded-lg border border-[#e0e0e0] px-6 text-base shadow-[0_0_10px_rgba(0,0,0,0.08)] outline-none" type="text" id="voucher-input" placeholder="Enter Your Voucer" aria-label="Kode voucer" autocomplete="off">
                    <button class="h-14 w-[123px] rounded-lg bg-accent text-base font-bold text-white hover:bg-accent-dark" type="submit">Apply</button>
                </form>
                <p class="mt-3 min-h-6 text-sm font-semibold text-muted" id="voucher-msg" role="status"></p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-[0_2px_8px_rgba(0,0,0,0.12)]">
                <h3 class="mb-4 text-[22px] font-extrabold">Cart Totals</h3>
                <table class="w-full border-collapse text-left text-[17px]">
                    <tbody>
                        <tr class="border-b border-[#e5e5e5]">
                            <th class="py-5 pl-3 font-medium" scope="row">Cart Subtotal</th>
                            <td class="py-5 pr-3">Rp{{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-b border-[#e5e5e5]">
                            <th class="py-5 pl-3 font-medium" scope="row">Shipping</th>
                            <td class="py-5 pr-3">Free</td>
                        </tr>
                        <tr>
                            <th class="py-5 pl-3 font-bold" scope="row">Total</th>
                            <td class="py-5 pr-3 font-bold">Rp{{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                @if ($items->isNotEmpty())
                    <a class="mt-4 flex h-[54px] items-center justify-center rounded-lg bg-accent text-lg font-bold text-white transition-colors duration-300 hover:bg-accent-dark hover:text-white" href="{{ url('/checkout') }}">Proceed To Checkout</a>
                @else
                    <button class="mt-4 h-[54px] w-full cursor-not-allowed rounded-lg bg-[#9e9e9e] text-lg font-bold text-white" type="button" disabled>Proceed To Checkout</button>
                @endif
            </div>
        </div>
    </main>

    <script>
        (function () {
            var cart = document.getElementById('cart');
            var msg = document.getElementById('cart-msg');
            var token = document.querySelector('meta[name="csrf-token"]').content;

            // Send one change to the server, then reload so the totals are recalculated there
            function send(url, params, button) {
                msg.textContent = '';
                if (button) button.disabled = true;
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': token
                    },
                    body: new URLSearchParams(params)
                }).then(function (response) {
                    if (!response.ok) throw new Error('request failed');
                    location.reload();
                }).catch(function () {
                    msg.textContent = 'Gagal memperbarui keranjang. Coba lagi.';
                    if (button) button.disabled = false;
                });
            }

            document.querySelectorAll('[data-remove]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    send(cart.dataset.removeUrl, { cart_id: btn.dataset.remove }, btn);
                });
            });

            document.querySelectorAll('.cart-qty').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    send(cart.dataset.updateUrl, { cart_id: btn.dataset.cartId, quantity: btn.dataset.quantity }, btn);
                });
            });

            // Vouchers are not available yet; say so instead of doing nothing
            document.getElementById('voucher-form').addEventListener('submit', function (event) {
                event.preventDefault();
                document.getElementById('voucher-msg').textContent = 'Voucer belum tersedia saat ini.';
            });
        })();
    </script>
@endsection
