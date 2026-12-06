@extends('layouts.guest')

@section('title', 'Login')
@section('heading', 'Log in account')
@section('body-class', 'leaving')
@section('head')
    <meta http-equiv="refresh" content="2.4;url={{ $target }}">
@endsection

@section('form')
    {{-- Spinner first, then the button turns green with the check (timing in login-submit.is-success) --}}
    <div class="login-field">
        <button class="login-submit is-success" type="button" disabled>
            <span class="login-loading" role="status"><span class="login-spinner" aria-hidden="true"></span> Memproses...</span>
            <span class="login-done"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Login berhasil</span>
        </button>
    </div>
@endsection
