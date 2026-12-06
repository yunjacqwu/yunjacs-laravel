@extends('layouts.admin')

@section('title', 'Add User')

@section('content')
    @include('admin.users._form', ['user' => null, 'action' => route('admin.users.store'), 'method' => 'POST', 'submit' => 'Save'])
@endsection
