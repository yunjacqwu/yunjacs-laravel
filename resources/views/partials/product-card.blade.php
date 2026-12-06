{{-- Kartu produk untuk halaman shop dan detail (produk unggulan). Butuh $product: id, name, price, image. --}}
<a class="block rounded-[20px] bg-white p-4 text-ink no-underline shadow-[0_4px_16px_rgba(0,0,0,0.1)] max-[600px]:p-2.5" href="{{ url('/product-detail?name=' . rawurlencode($product->name)) }}">
    <img class="h-[200px] w-full object-contain max-[600px]:h-[130px]" src="{{ asset('uploads/product/' . $product->image) }}" alt="{{ $product->name }}">
    <div class="text-left">
        <h5 class="mt-2 mb-1 text-[15px] font-bold leading-[1.3] max-[600px]:text-[13px]">{{ $product->name }}</h5>
        <h4 class="m-0 text-base font-bold text-accent max-[600px]:text-sm">Rp{{ $product->price }}</h4>
    </div>
</a>
