@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    @include('admin.users._form', ['user' => $user, 'action' => route('admin.users.update', $user->id), 'method' => 'PUT', 'submit' => 'Update'])
@endsection
