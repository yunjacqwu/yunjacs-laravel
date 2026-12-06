@extends('layouts.admin')

@section('title', 'Add Category')

@section('content')
    @include('admin.categories._form', ['category' => null, 'action' => route('admin.categories.store'), 'method' => 'POST', 'submit' => 'Save'])
@endsection
