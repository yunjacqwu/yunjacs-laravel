@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
    @include('admin.products._form', ['product' => $product, 'action' => route('admin.products.update', $product->id), 'method' => 'PUT', 'submit' => 'Update'])
@endsection
