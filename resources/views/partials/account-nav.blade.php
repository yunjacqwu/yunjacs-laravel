{{-- Sidebar of the account pages (Figma "Navigation"). Set $active to 'profile', 'orders' or 'settings' before including. --}}
@php
    // Colour is added per state below: two text colour utilities on one element would clash
    $link = 'flex min-h-14 w-full items-center gap-3 border-l-[3px] border-transparent px-5 text-base no-underline transition-colors duration-300 hover:bg-[#f3f7f5]';
    $items = [
        ['key' => 'profile', 'label' => 'Dashboard', 'url' => route('profile'), 'icon' => '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 3h8v10H3zM13 3h8v6h-8zM3 15h8v6H3zM13 11h8v10h-8z"/></svg>'],
        ['key' => 'orders', 'label' => 'Order History', 'url' => route('orders'), 'icon' => '<i class="bi bi-arrow-repeat"></i>'],
        ['key' => 'wishlist', 'label' => 'Wishlist', 'url' => route('wishlist'), 'icon' => '<i class="bi bi-heart"></i>'],
        ['key' => 'settings', 'label' => 'Settings', 'url' => route('settings'), 'icon' => '<i class="bi bi-gear"></i>'],
    ];
@endphp
<nav class="self-start overflow-hidden rounded-lg border border-line bg-white" aria-label="Account">
    <h2 class="m-0 px-5 pt-[25px] pb-[17px] text-xl font-medium leading-[27px]">Navigation</h2>
    <ul class="m-0 list-none p-0 pb-3">
        @foreach ($items as $item)
            @php($on = $active === $item['key'])
            <li>
                <a class="{{ $link }} {{ $on ? 'border-accent bg-[#eaf2ee] text-ink' : 'text-muted hover:text-ink' }}" href="{{ $item['url'] }}" @if ($on) aria-current="page" @endif>
                    <span class="flex w-5 justify-center text-xl leading-none {{ $on ? 'text-ink' : 'text-[#b9b9b9]' }}" aria-hidden="true">{!! $item['icon'] !!}</span>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
        <li>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="{{ $link }} text-[#d93025]" type="submit">
                    <i class="bi bi-box-arrow-in-right w-5 text-center text-xl leading-none" aria-hidden="true"></i>
                    Log-out
                </button>
            </form>
        </li>
    </ul>
</nav>
