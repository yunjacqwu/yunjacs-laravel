@extends('layouts.checkout')

@section('title', 'Checkout')

@section('bar')
    <a class="inline-flex min-h-11 items-center gap-3 text-[22px] font-bold text-ink no-underline hover:text-accent" href="{{ route('cart') }}"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i> Back to Cart</a>
    <a href="{{ url('/') }}" aria-label="SHOE, ke beranda"><img class="block h-auto w-[150px]" src="{{ asset('img/shoe-logo.svg') }}" alt="SHOE" width="150" height="61"></a>
@endsection

@section('footer')
    @include('partials.footer')
@endsection

@section('content')
    <main class="mx-auto w-[min(1180px,100%-40px)] pb-28">
        <h1 class="mt-10 mb-2 text-[40px] font-extrabold">Cart Summary</h1>

        {{-- Outside the form, so it also shows when the cart is empty --}}
        @if ($errors->any())
            <div class="mt-6 rounded-lg border-l-4 border-[#b3261e] bg-[#fdecea] px-5 py-4 text-[#5c1410]" role="alert">
                <p class="mb-1.5 font-bold">Periksa lagi isian berikut:</p>
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($items->isEmpty())
            <p class="py-20 text-center text-muted">Anda belum memasukkan produk ke dalam keranjang.</p>
            <p class="mt-4"><a class="inline-flex h-[54px] w-[226px] items-center justify-center rounded-lg bg-accent text-lg font-bold text-white hover:bg-accent-dark hover:text-white" href="{{ url('/shop') }}">Return to Shop</a></p>
        @else
            <div class="mt-7 overflow-x-auto">
                <table class="w-full border-collapse text-center">
                    <thead>
                        <tr class="border-y border-[#cfcfcf]">
                            <th class="py-4 text-lg font-bold" scope="col">Image</th>
                            <th class="py-4 text-lg font-bold" scope="col">Product</th>
                            <th class="py-4 text-lg font-bold" scope="col">Price</th>
                            <th class="py-4 text-lg font-bold" scope="col">Quantity</th>
                            <th class="py-4 text-lg font-bold" scope="col">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr class="h-[90px]">
                                <td class="px-2"><img class="mx-auto h-14 w-28 object-contain" src="{{ asset('uploads/product/' . $item->image) }}" alt="{{ $item->product_name }}"></td>
                                <td class="px-2 text-[17px] font-bold">{{ $item->product_name }}({{ $item->product_size }})</td>
                                <td class="px-2 font-bold">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="px-2">{{ $item->quantity }}</td>
                                <td class="px-2 font-bold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <form class="mt-14 max-w-[880px]" action="{{ route('checkout.store') }}" method="post" id="checkout-form">
                @csrf

                <h2 class="mb-5 text-[26px] font-extrabold">Billing Information</h2>
                <div class="grid grid-cols-4 gap-x-4 gap-y-5 max-[700px]:grid-cols-1 max-[700px]:[&>*]:col-span-1">
                    @include('partials.billing-fields', ['defaults' => $defaults])
                </div>

                <input class="peer mt-6 mr-2.5 h-[22px] w-[22px] cursor-pointer align-middle accent-accent" id="ship_different" name="ship_different" type="checkbox" value="1" @checked(old('ship_different'))>
                <label class="ml-1 inline-block cursor-pointer align-middle text-[15px] font-medium" for="ship_different">Ship to a different address</label>

                @php($shipInput = 'h-12 w-full rounded-lg border border-[#d6d6d6] bg-white px-4 text-base text-ink placeholder:text-[#8a8a8a] focus:border-accent focus:outline-3 focus:outline-accent focus:outline-offset-1')
                <div class="mt-5 hidden grid-cols-4 gap-x-4 gap-y-5 peer-checked:grid max-[700px]:grid-cols-1 max-[700px]:[&>*]:col-span-1">
                    <div class="col-span-4">
                        <label class="mb-2 block text-sm font-medium" for="ship_address">Shipping Street Address</label>
                        <input class="{{ $shipInput }}" id="ship_address" name="ship_address" type="text" value="{{ old('ship_address') }}" placeholder="Street, house number, RT/RW" maxlength="255" autocomplete="shipping street-address">
                    </div>
                    <div class="col-span-1">
                        <label class="mb-2 block text-sm font-medium" for="ship_province">States</label>
                        <select class="{{ $shipInput }}" id="ship_province" name="ship_province">
                            <option value="">Selects</option>
                            @foreach (config('provinces') as $province)
                                <option value="{{ $province }}" @selected(old('ship_province') === $province)>{{ $province }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="mb-2 block text-sm font-medium" for="ship_city">City</label>
                        <input class="{{ $shipInput }}" id="ship_city" name="ship_city" type="text" value="{{ old('ship_city') }}" placeholder="City" maxlength="100" autocomplete="shipping address-level2">
                    </div>
                    <div class="col-span-1">
                        <label class="mb-2 block text-sm font-medium" for="ship_postal_code">Zip Code</label>
                        <input class="{{ $shipInput }}" id="ship_postal_code" name="ship_postal_code" type="text" value="{{ old('ship_postal_code') }}" placeholder="12345" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" autocomplete="shipping postal-code">
                    </div>
                </div>

                <hr class="mt-8 border-t border-[#dddddd]">

                <h2 class="mt-10 mb-5 text-[26px] font-extrabold">Additional Info</h2>
                <div>
                    <label class="mb-2 block text-sm font-medium" for="notes">Order Notes (Optional)</label>
                    <textarea class="w-full rounded-lg border border-[#d6d6d6] bg-white px-4 py-3 text-base text-ink placeholder:text-[#8a8a8a] focus:border-accent focus:outline-3 focus:outline-accent focus:outline-offset-1" id="notes" name="notes" rows="4" maxlength="500" placeholder="Notes about your order, e.g. special notes for delivery">{{ old('notes') }}</textarea>
                </div>

                <h2 class="mt-10 mb-5 text-[26px] font-extrabold">Payment Method</h2>
                <fieldset class="grid gap-3">
                    <legend class="sr-only">Payment Method</legend>
                    @foreach (['cod' => 'Cash on Delivery', 'bank' => 'Bank', 'mbanking' => 'MBanking'] as $value => $text)
                        <label class="inline-flex min-h-8 cursor-pointer items-center gap-2.5 text-base">
                            <input class="h-[22px] w-[22px] cursor-pointer accent-accent" type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', $defaults['payment_method']) === $value)>
                            {{ $text }}
                        </label>
                    @endforeach
                </fieldset>

                <div class="mt-12 max-w-[560px] rounded-xl bg-white p-6 shadow-[0_2px_8px_rgba(0,0,0,0.12)]">
                    <h3 class="mb-4 text-[22px] font-extrabold">Cart Totals</h3>
                    <table class="w-full border-collapse text-left text-[17px]">
                        <tbody>
                            <tr class="border-b border-[#e5e5e5]">
                                <th class="py-4 pl-3 font-medium" scope="row">Cart Subtotal</th>
                                <td class="py-4 pr-3">Rp{{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="border-b border-[#e5e5e5]">
                                <th class="py-4 pl-3 font-medium" scope="row">Shipping</th>
                                <td class="py-4 pr-3">Free</td>
                            </tr>
                            <tr>
                                <th class="py-4 pl-3 font-bold" scope="row">Total</th>
                                <td class="py-4 pr-3 font-bold">Rp{{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="mt-4 h-[54px] w-full rounded-lg bg-accent text-lg font-bold text-white transition-colors duration-300 hover:bg-accent-dark disabled:cursor-wait disabled:bg-[#9e9e9e]" type="submit" id="place-order">Place Order</button>
                </div>
            </form>
        @endif
    </main>

    <script>
        (function () {
            // The shipping fields are required only while "Ship to a different address" is ticked
            var shipBox = document.getElementById('ship_different');
            var shipFields = ['ship_address', 'ship_province', 'ship_city', 'ship_postal_code'];
            function syncShip() {
                shipFields.forEach(function (id) { document.getElementById(id).required = shipBox.checked; });
            }
            shipBox.addEventListener('change', syncShip);
            syncShip();

            // One click only: stops a double submit from creating the order twice
            var form = document.getElementById('checkout-form');
            form.addEventListener('submit', function () {
                var btn = document.getElementById('place-order');
                btn.disabled = true;
                btn.textContent = 'Memproses...';
            });
        })();
    </script>
@endsection
