<footer class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-10 px-[80px] py-[60px] bg-[#f7f7f7] text-sm">
    <div>
        <img src="{{ asset('img/shoe-logo.svg') }}" alt="SHOE" class="w-[150px] h-auto">
    </div>

    <div>
        <h4 class="mb-4 text-base font-semibold">Contact</h4>
        <p class="mb-2"><strong>Address:</strong> Jl. Contoh No. 123, Jakarta</p>
        <p class="mb-2"><strong>Phone:</strong> +62 812-3456-7890 (contoh)</p>
        <p class="mb-2"><strong>Hours:</strong> 10:00 - 20:00, Senin - Sabtu</p>

        <h4 class="mt-6 mb-3 text-base font-semibold">Follow Us</h4>
        <div class="flex gap-4 text-xl">
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-twitter"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-tiktok"></i>
            <i class="fa-brands fa-discord"></i>
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <h4 class="mb-2 text-base font-semibold">About</h4>
        <a href="#" class="hover:text-accent">About Us</a>
        <a href="#" class="hover:text-accent">Delivery Information</a>
        <a href="#" class="hover:text-accent">Privacy Policy</a>
        <a href="#" class="hover:text-accent">Terms &amp; Conditions</a>
        <a href="{{ url('/contact') }}" class="hover:text-accent">Contact Us</a>
    </div>

    <div>
        <h4 class="mb-4 text-base font-semibold">Coming Soon In Mobile</h4>
        <p class="mb-3">From App Store or Google Play</p>
        <div class="mb-4 flex gap-3">
            <img src="{{ asset('img/pay/app.jpg') }}" alt="App Store" class="h-10 w-auto">
            <img src="{{ asset('img/pay/play.jpg') }}" alt="Google Play" class="h-10 w-auto">
        </div>
        <p class="mb-3">Secured Payment Gateways</p>
        <img src="{{ asset('img/pay/pay.png') }}" alt="" class="max-w-[260px]">
    </div>

    <div class="col-span-full mt-4 text-center text-xs text-muted">
        <p>®️ 2023, Tech etc - Shoe Ecommerce</p>
    </div>
</footer>
