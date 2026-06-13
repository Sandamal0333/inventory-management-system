@extends('layouts.app')

@section('content')

<h2 class="mb-4">Inventory Dashboard</h2>

<div class="row">

    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5>Total Products</h5>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5>Total Stock</h5>
                <h2>{{ $totalStock }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5>Low Stock Items</h5>
                <h2>{{ $lowStock }}</h2>
            </div>
        </div>
    </div>

</div>

@endsection