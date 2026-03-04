@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Stock Entry</h1>
    <form action="{{ route('stock_entries.update', $stockEntry) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="product_id" class="form-label">Product</label>
            <select name="product_id" class="form-control" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ $stockEntry->product_id == $product->id ? 'selected' : '' }}>{{ $product->product_name }}</option>
                @endforeach
            </select>
            @error('product_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="supplier_id" class="form-label">Supplier</label>
            <select name="supplier_id" class="form-control" required>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ $stockEntry->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->supplier_name }}</option>
                @endforeach
            </select>
            @error('supplier_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" required value="{{ old('quantity', $stockEntry->quantity) }}">
            @error('quantity')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="delivery_reference" class="form-label">Delivery Reference</label>
            <input type="text" name="delivery_reference" class="form-control" required value="{{ old('delivery_reference', $stockEntry->delivery_reference) }}">
            @error('delivery_reference')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('stock_entries.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
