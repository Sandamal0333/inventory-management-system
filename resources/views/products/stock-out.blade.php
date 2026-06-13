@extends('layouts.app')

@section('content')

<h2>Remove Stock - {{ $product->name }}</h2>

<form method="POST">
    @csrf

    <input type="number" name="quantity" class="form-control mb-3" placeholder="Enter quantity">

    <button class="btn btn-danger">Remove Stock</button>
</form>

@endsection