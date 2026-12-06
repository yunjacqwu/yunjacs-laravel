@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <section class="flex h-[250px] flex-col items-center justify-center bg-cover bg-center px-5 text-center max-[600px]:h-[180px]" style="background-image: url({{ asset('img/b1.jpg') }})">
        <h2 class="m-0 mb-1.5 text-[56px] font-extrabold leading-[1.1] text-white max-[600px]:text-4xl">#Cart</h2>
        <p class="m-0 text-lg leading-[1.22] font-bold text-white max-[600px]:text-sm">Effortless Checkout. Shop with Confidence!</p>
    </section>

    <main class="cart-wrap">
        <a class="cart-btn hover-btn" href="{{ url('/shop') }}">Return to Shop</a>

        <div class="cart-table-wrap" id="cart" data-remove-url="{{ url('/cart/remove') }}" data-update-url="{{ url('/cart/update') }}">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th scope="col">Remove</th>
                        <th scope="col">Image</th>
                        <th scope="col">Product</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php($qty = (int) $item->quantity)
                        @php($max = max(1, (int) ($item->stock ?? $qty)))
                        <tr>
                            <td class="cart-remove-cell">
                                <button type="button" class="cart-remove" data-remove="{{ $item->id }}" aria-label="Hapus {{ $item->product_name }} dari keranjang"><i class="fa-regular fa-circle-xmark" aria-hidden="true"></i></button>
                            </td>
                            <td class="cart-image"><img src="{{ asset('uploads/product/' . $item->image) }}" alt="{{ $item->product_name }}"></td>
                            <td class="cart-product" data-label="Product">{{ $item->product_name }}({{ $item->product_size }})</td>
                            <td data-label="Price">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td data-label="Quantity">
                                <div class="cart-qty" role="group" aria-label="Jumlah {{ $item->product_name }}">
                                    <button type="button" class="cart-qty-btn" data-cart-id="{{ $item->id }}" data-quantity="{{ $qty - 1 }}" aria-label="Kurangi jumlah" @disabled($qty <= 1)>&minus;</button>
                                    <output>{{ $qty }}</output>
                                    <button type="button" class="cart-qty-btn" data-cart-id="{{ $item->id }}" data-quantity="{{ $qty + 1 }}" aria-label="Tambah jumlah" @disabled($qty >= $max)>+</button>
                                </div>
                            </td>
                            <td data-label="Subtotal">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="cart-empty" colspan="6">Anda belum memasukkan produk ke dalam keranjang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="cart-msg" id="cart-msg" role="alert"></p>

        <div class="cart-bottom">
            <div class="cart-voucher">
                <h3>Apply Voucer</h3>
                <form class="voucher-row" id="voucher-form">
                    <input type="text" id="voucher-input" placeholder="Enter Your Voucer" aria-label="Kode voucer" autocomplete="off">
                    <button class="cart-btn hover-btn" type="submit">Apply</button>
                </form>
                <p class="voucher-msg" id="voucher-msg" role="status"></p>
            </div>

            <div class="cart-totals">
                <h3>Cart Totals</h3>
                <table>
                    <tbody>
                        <tr>
                            <th scope="row">Cart Subtotal</th>
                            <td>Rp{{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Shipping</th>
                            <td>Free</td>
                        </tr>
                        <tr class="total">
                            <th scope="row">Total</th>
                            <td>Rp{{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                @if ($items->isNotEmpty())
                    <a class="cart-btn hover-btn" href="{{ url('/checkout') }}">Proceed To Checkout</a>
                @else
                    <button class="cart-btn" type="button" disabled>Proceed To Checkout</button>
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

            document.querySelectorAll('.cart-qty-btn').forEach(function (btn) {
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
