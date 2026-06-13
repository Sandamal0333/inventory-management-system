@extends('layouts.app')

@section('content')

<h2>Add Stock - {{ $product->name }}</h2>

<form method="POST">
    @csrf

    <input type="number" name="quantity" class="form-control mb-3" placeholder="Enter quantity">

    <button class="btn btn-success">Add Stock</button>
</form>

@endsection