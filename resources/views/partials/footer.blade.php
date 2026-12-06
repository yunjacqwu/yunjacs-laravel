<footer class="site-footer">
    <div class="col">
        <img class="logo" src="{{ asset('img/shoe-logo.svg') }}" alt="SHOE">
    </div>

    <div class="col">
        <h4>Contact</h4>
        <p><strong>Address:</strong> Jl. Contoh No. 123, Jakarta</p>
        <p><strong>Phone:</strong> +62 812-3456-7890 (contoh)</p>
        <p><strong>Hours:</strong> 10:00 - 20:00, Senin - Sabtu</p>
        <div class="follow">
            <h4>Follow Us</h4>
            <div>
                <i class="fa-brands fa-facebook"></i>
                <i class="fa-brands fa-twitter"></i>
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-tiktok"></i>
                <i class="fa-brands fa-discord"></i>
            </div>
        </div>
    </div>

    <div class="col">
        <h4>About</h4>
        <a href="#">About Us</a>
        <a href="#">Delivery Information</a>
        <a href="#">Privacy Policy</a>
        <a href="#">Terms &amp; Conditions</a>
        <a href="{{ url('/contact') }}">Contact Us</a>
    </div>

    <div class="col install">
        <h4>Coming Soon In Mobile</h4>
        <p>From App Store or Google Play</p>
        <div class="row">
            <img src="{{ asset('img/pay/app.jpg') }}" alt="App Store">
            <img src="{{ asset('img/pay/play.jpg') }}" alt="Google Play">
        </div>
        <p>Secured Payment Gateways</p>
        <img src="{{ asset('img/pay/pay.png') }}" alt="">
    </div>

    <div class="copyright">
        <p style="margin-top: 13px;">®️ 2023, Tech etc - Shoe Ecommerce</p>
    </div>
</footer>
