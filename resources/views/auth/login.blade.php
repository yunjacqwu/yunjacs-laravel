@extends('layouts.guest')

@section('title', 'Login')
@section('heading', 'Log in account')

@section('form')
    <form method="post" action="{{ route('login') }}">
        @csrf
        <div class="login-field">
            <input class="login-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            <label for="email">Email</label>
        </div>
        <div class="login-field">
            <input class="login-input" type="password" id="password" name="password" autocomplete="current-password" required>
            <label for="password">Password</label>
        </div>
        <div class="login-field">
            <button class="login-submit" type="submit">Login</button>
        </div>
        <div class="login-signin">
            <span>Create new account? <a href="{{ route('register') }}">Register here</a></span>
        </div>
    </form>
@endsection
