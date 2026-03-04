@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Product Details</h1>
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $product->product_name }}</h5>
            <p class="card-text"><strong>Code:</strong> {{ $product->product_code }}</p>
            <p class="card-text"><strong>Price:</strong> ₱{{ number_format($product->price, 2) }}</p>
            <p class="card-text"><strong>Current Stock:</strong> {{ $product->current_stock }}</p>
        </div>
    </div>
    <h3>Suppliers & Stock History</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Supplier</th>
                <th>Quantity Delivered</th>
                <th>Delivery Reference</th>
            </tr>
        </thead>
        <tbody>
            @foreach($product->suppliers as $supplier)
            <tr>
                <td>{{ $supplier->supplier_name }}</td>
                <td>{{ $supplier->pivot->quantity }}</td>
                <td>{{ $supplier->pivot->delivery_reference }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to Products</a>
</div>
@endsection
