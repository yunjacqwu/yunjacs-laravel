<header class="site-header">
    <a href="{{ url('/') }}">
        <img class="site-logo" src="{{ asset('img/shoe-logo.svg') }}" alt="SHOE">
    </a>

    <div>
        <ul id="navbar">
            <li><a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
            <li><a class="{{ request()->is('shop') ? 'active' : '' }}" href="{{ url('/shop') }}">Shop</a></li>
            <li class="dropdown">
                <a href="#" id="categoryBtn">Category</a>
                <div class="dropdown-content" id="categoryDropdown">
                    @forelse ($categories as $name)
                        <a href="#">{{ $name }}</a>
                    @empty
                        <a href="#">No Categories Found!</a>
                    @endforelse
                </div>
            </li>
            <li><a class="{{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a></li>
            <li><a class="{{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a></li>
            <li class="search-item">
                <form class="search-form" id="search-form" action="{{ url('/shop') }}" method="GET" role="search" data-suggest-url="{{ route('search.suggest') }}">
                    <input type="search" name="q" id="search-input" value="{{ request('q') }}" placeholder="Search sneakers" aria-label="Search products" maxlength="100" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="search-suggest" aria-autocomplete="list">
                    <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                <ul class="search-suggest" id="search-suggest" role="listbox" hidden></ul>
            </li>
            @auth
                <li id="lg-wish"><a class="{{ request()->is('wishlist') ? 'active' : '' }}" href="{{ url('/wishlist') }}" aria-label="Wishlist"><i class="fa-solid fa-heart"></i></a></li>
                <li id="lg-bag"><a class="{{ request()->is('cart') ? 'active' : '' }}" href="{{ url('/cart') }}" aria-label="Cart"><i class="fa-solid fa-bag-shopping"></i>@if ($cartCount > 0)<span class="cart-badge">{{ $cartCount }}</span>@endif</a></li>
            @endauth
            @auth
                <li id="profile-link"><a class="{{ request()->is('profile') ? 'active' : '' }}" href="{{ url('/profile') }}" aria-label="Profile"><i class="bi bi-person-circle"></i></a></li>
            @else
                <li class="auth-group">
                    <a class="auth-btn auth-login hover-btn" href="{{ route('login') }}">Login</a>
                    <a class="auth-btn auth-register hover-btn" href="{{ route('register') }}">Register</a>
                </li>
            @endauth
            <a href="#" id="close" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></a>
        </ul>
    </div>

    <div id="mobile">
        @auth
            <a href="{{ url('/cart') }}" aria-label="Cart"><i class="fa-solid fa-bag-shopping"></i>@if ($cartCount > 0)<span class="cart-badge">{{ $cartCount }}</span>@endif</a>
        @endauth
        <i id="bar" class="fa-solid fa-bars" role="button" aria-label="Open menu"></i>
    </div>
</header>
