@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
    @include('admin.categories._form', ['category' => $category, 'action' => route('admin.categories.update', $category->id), 'method' => 'PUT', 'submit' => 'Update'])
@endsection
