@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Stock Entry Details</h1>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Product:</strong> {{ $stockEntry->product->product_name }}</p>
            <p><strong>Supplier:</strong> {{ $stockEntry->supplier->supplier_name }}</p>
            <p><strong>Quantity:</strong> {{ $stockEntry->quantity }}</p>
            <p><strong>Delivery Reference:</strong> {{ $stockEntry->delivery_reference }}</p>
            <p><strong>Date:</strong> {{ $stockEntry->created_at->format('Y-m-d') }}</p>
        </div>
    </div>
    <a href="{{ route('stock_entries.index') }}" class="btn btn-secondary">Back to Stock Entries</a>
</div>
@endsection
