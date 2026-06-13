@extends('layouts.app')

@section('content')

<h2>Product List</h2>
@if($outOfStockCount > 0)
<div class="alert alert-danger">
    ❌ {{ $outOfStockCount }} products are OUT OF STOCK!
</div>
@endif

@if($lowStockCount > 0)
<div class="alert alert-warning">
    ⚠️ {{ $lowStockCount }} products are LOW in stock!
</div>
@endif

<div class="d-flex justify-content-between mb-3">
    <a href="/products/create" class="btn btn-success">Add Product</a>

    <form method="GET" action="/products" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Search..." value="{{ request('search') }}">
        <button class="btn btn-primary">Search</button>
    </form>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }}</td>
            <td>
                @if($product->quantity == 0)
                <span class="text-danger fw-bold">
                    Out of Stock ❌
                </span>
                @elseif($product->quantity < 5)
                    <span class="text-danger fw-bold">
                    {{ $product->quantity }} (Low Stock ⚠️)
                    </span>
                    @else
                    {{ $product->quantity }}
                    @endif
            </td>
            <td>
                <a href="/products/{{ $product->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <a href="/products/{{ $product->id }}/stock-in" class="btn btn-success btn-sm">+ Stock</a>

                <a href="/products/{{ $product->id }}/stock-out" class="btn btn-secondary btn-sm">- Stock</a>

                <form action="/products/{{ $product->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $products->withQueryString()->links() }}

@endsection