@extends('layouts.guest')

@section('title', 'Register')
@section('heading', 'Register account')

@section('form')
    <form method="post" action="{{ route('register') }}" class="flex flex-col gap-5">
        @csrf
        <input class="w-full border-0 border-b border-[#bdbdbd] bg-transparent py-3 text-base text-ink outline-none focus:border-accent" type="text" name="name" value="{{ old('name') }}" placeholder="Username" aria-label="Username" autocomplete="username" required>
        <input class="w-full border-0 border-b border-[#bdbdbd] bg-transparent py-3 text-base text-ink outline-none focus:border-accent" type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone Number" aria-label="Phone Number" autocomplete="tel" required>
        <input class="w-full border-0 border-b border-[#bdbdbd] bg-transparent py-3 text-base text-ink outline-none focus:border-accent" type="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" autocomplete="email" required>
        <input class="w-full border-0 border-b border-[#bdbdbd] bg-transparent py-3 text-base text-ink outline-none focus:border-accent" type="password" name="password" placeholder="Enter your Password (min. 8 characters)" aria-label="Password" autocomplete="new-password" required>
        <input class="w-full border-0 border-b border-[#bdbdbd] bg-transparent py-3 text-base text-ink outline-none focus:border-accent" type="password" name="cpassword" placeholder="Confirm your Password" aria-label="Confirm Password" autocomplete="new-password" required>

        <button class="h-12 rounded-lg bg-accent text-base font-bold text-white transition-colors duration-300 hover:bg-accent-dark" type="submit">Register</button>

        <p class="text-center text-sm">Already have an account? <a class="font-bold text-ink hover:text-accent" href="{{ route('login') }}">Log in here</a></p>
    </form>
@endsection
