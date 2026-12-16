{{-- Kartu produk untuk halaman shop, beranda, detail, dan wishlist. Butuh $product: id, name, price, image. --}}
{{-- Kartu selalu persegi; nama yang terlalu panjang berjalan (class marquee, diatur di app.js) --}}
<div class="relative">
<a class="hover-card flex aspect-square flex-col rounded-[20px] bg-white p-4 text-ink no-underline shadow-[0_4px_16px_rgba(0,0,0,0.1)] max-[600px]:p-2.5" href="{{ url('/product-detail?name=' . rawurlencode($product->name)) }}">
    <img class="min-h-0 w-full flex-1 object-contain" src="{{ asset('uploads/product/' . $product->image) }}" alt="{{ $product->name }}">
    <div class="shrink-0 text-left">
        <h5 class="marquee mt-3 overflow-hidden whitespace-nowrap text-[15px] font-bold leading-[1.3] max-[600px]:text-[13px]"><span class="marquee-text inline-block" data-text="{{ $product->name }}">{{ $product->name }}</span></h5>
        <h4 class="mt-1 text-base leading-[1.22] font-bold text-accent max-[600px]:text-sm">Rp{{ $product->price }}</h4>
    </div>
</a>
<button type="button" class="wish-btn absolute top-3 right-3 z-10 grid h-10 w-10 cursor-pointer place-items-center rounded-full border-0 bg-white text-lg shadow-[0_2px_8px_rgba(0,0,0,0.12)] transition-transform duration-300 hover:scale-110 {{ isset($wishlisted[$product->id]) ? 'text-[#ef3636]' : 'text-ink' }}"
        aria-pressed="{{ isset($wishlisted[$product->id]) ? 'true' : 'false' }}"
        aria-label="Tambahkan {{ $product->name }} ke wishlist"
        data-product-id="{{ $product->id }}"
        data-wish-url="{{ route('wishlist.toggle') }}"
        data-login-url="{{ route('login') }}">
    <i class="{{ isset($wishlisted[$product->id]) ? 'fa-solid' : 'fa-regular' }} fa-heart" aria-hidden="true"></i>
</button>
{{-- Keranjang: ukuran wajib dipilih dulu (aturan CartController), jumlah selalu 1 --}}
<button type="button" class="card-cart absolute top-[60px] right-3 z-10 grid h-10 w-10 cursor-pointer place-items-center rounded-full border-0 bg-white text-lg text-ink shadow-[0_2px_8px_rgba(0,0,0,0.12)] transition-transform duration-300 hover:scale-110"
        aria-label="Tambahkan {{ $product->name }} ke keranjang"
        data-product-id="{{ $product->id }}"
        data-add-url="{{ route('cart.add') }}"
        data-login-url="{{ route('login') }}">
    <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
</button>
<div class="size-pop absolute inset-x-2 bottom-2 z-20 rounded-2xl bg-white p-3 shadow-[0_4px_16px_rgba(0,0,0,0.18)]" hidden>
    <p class="size-msg m-0 mb-2 text-center text-[13px] font-bold">Pilih ukuran</p>
    <div class="flex justify-center gap-1.5">
        @foreach (range(40, 44) as $size)
            <button type="button" class="size-pick h-8 min-w-8 cursor-pointer rounded-lg border-0 bg-[#d9d9d9] px-1 text-[13px] font-bold text-ink hover:bg-accent hover:text-white" data-size="{{ $size }}">{{ $size }}</button>
        @endforeach
    </div>
</div>
</div>
