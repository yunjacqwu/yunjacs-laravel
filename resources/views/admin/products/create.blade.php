@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
    @include('admin.products._form', ['product' => null, 'action' => route('admin.products.store'), 'method' => 'POST', 'submit' => 'Save'])
@endsection
