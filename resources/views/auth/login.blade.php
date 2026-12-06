@extends('layouts.guest')

@section('title', 'Login')
@section('heading', 'Log in account')

@section('form')
    <form method="post" action="{{ route('login') }}" class="flex flex-col gap-6">
        @csrf
        <input class="w-full border-0 border-b border-[#bdbdbd] bg-transparent py-3 text-base text-ink outline-none focus:border-accent" type="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" autocomplete="email" required>
        <input class="w-full border-0 border-b border-[#bdbdbd] bg-transparent py-3 text-base text-ink outline-none focus:border-accent" type="password" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password" required>

        <button class="h-12 rounded-lg bg-accent text-base font-bold text-white transition-colors duration-300 hover:bg-accent-dark" type="submit">Login</button>

        <p class="text-center text-sm">Create new account? <a class="font-bold text-ink hover:text-accent" href="{{ route('register') }}">Register here</a></p>
    </form>
@endsection
