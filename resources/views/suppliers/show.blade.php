@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Supplier Profile</h1>
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $supplier->supplier_name }}</h5>
            <p class="card-text"><strong>Code:</strong> {{ $supplier->supplier_code }}</p>
            <p class="card-text"><strong>Email:</strong> {{ $supplier->contact_email }}</p>
            <p class="card-text"><strong>Contact Number:</strong> {{ $supplier->contact_number }}</p>
        </div>
    </div>
    <h3>Products Supplied</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity Delivered</th>
                <th>Delivery Reference</th>
            </tr>
        </thead>
        <tbody>
            @foreach($supplier->products as $product)
            <tr>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->pivot->quantity }}</td>
                <td>{{ $product->pivot->delivery_reference }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Back to Suppliers</a>
</div>
@endsection
