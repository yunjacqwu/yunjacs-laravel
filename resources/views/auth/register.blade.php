@extends('layouts.guest')

@section('title', 'Register')
@section('heading', 'Register account')

@section('form')
    <form method="post" action="{{ route('register') }}">
        @csrf
        <div class="login-field">
            <input class="login-input" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="username" required>
            <label for="name">Username</label>
        </div>
        <div class="login-field">
            <input class="login-input" type="text" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
            <label for="phone">Phone Number</label>
        </div>
        <div class="login-field">
            <input class="login-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            <label for="email">Email</label>
        </div>
        <div class="login-field">
            <input class="login-input" type="password" id="password" name="password" autocomplete="new-password" required>
            <label for="password">Password (min. 8 characters)</label>
        </div>
        <div class="login-field">
            <input class="login-input" type="password" id="cpassword" name="cpassword" autocomplete="new-password" required>
            <label for="cpassword">Confirm Password</label>
        </div>
        <div class="login-field">
            <button class="login-submit" type="submit">Register</button>
        </div>
        <div class="login-signin">
            <span>Already have an account? <a href="{{ route('login') }}">Log in here</a></span>
        </div>
    </form>
@endsection
