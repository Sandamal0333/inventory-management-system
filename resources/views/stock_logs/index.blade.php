@extends('layouts.app')

@section('content')

<h2>Stock History</h2>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>User</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach($logs as $log)
        <tr>
            <td>{{ $log->id }}</td>
            <td>{{ $log->product->name }}</td>
            <td>
                @if($log->type == 'IN')
                    <span class="badge bg-success">IN</span>
                @else
                    <span class="badge bg-danger">OUT</span>
                @endif
            </td>
            <td>{{ $log->quantity }}</td>
            <td>{{ $log->user->name }}</td>
            <td>{{ $log->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $logs->links() }}

@endsection