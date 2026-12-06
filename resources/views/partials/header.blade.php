<header class="flex items-center justify-between px-5 py-3">
    <a href="{{ url('/') }}">
        <img src="{{ asset('img/shoe-logo.svg') }}" alt="SHOE" class="w-[120px] h-auto">
    </a>

    <nav>
        <ul class="flex items-center gap-8 text-[15px] font-medium">
            <li><a href="{{ url('/') }}" class="hover:text-accent">Home</a></li>
            <li><a href="{{ url('/shop') }}" class="hover:text-accent">Shop</a></li>
            <li><a href="{{ url('/about') }}" class="hover:text-accent">About</a></li>
            <li><a href="{{ url('/contact') }}" class="hover:text-accent">Contact</a></li>
            <li><a href="{{ url('/cart') }}" aria-label="Cart" class="text-lg hover:text-accent"><i class="fa-solid fa-bag-shopping"></i></a></li>
            <li><a href="{{ url('/profile') }}" aria-label="Profile" class="text-xl hover:text-accent"><i class="bi bi-person-circle"></i></a></li>
        </ul>
    </nav>
</header>
