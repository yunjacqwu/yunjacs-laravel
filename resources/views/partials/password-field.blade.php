{{-- Password input with a show/hide button. Needs $name (also the id) and $autocomplete. --}}
<div class="relative">
    <input class="h-12 w-full rounded-md border border-[#d6d6d6] bg-white pr-13 pl-4 text-[15px] text-[#555] placeholder:text-[#9a9a9a] focus:border-accent focus:outline-none focus:ring-3 focus:ring-accent/25" id="{{ $name }}" name="{{ $name }}" type="password" placeholder="Password" required autocomplete="{{ $autocomplete }}">
    <button class="absolute top-0 right-0 flex h-12 w-12 items-center justify-center text-base text-ink transition-colors duration-300 hover:text-accent" type="button" data-pw-toggle="{{ $name }}" aria-label="Show password" aria-pressed="false">
        <i class="fa-regular fa-eye" aria-hidden="true"></i>
    </button>
</div>
