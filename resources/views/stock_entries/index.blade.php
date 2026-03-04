@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="mb-4">Stock Entries</h1>
    <a href="{{ route('stock_entries.create') }}" class="btn btn-primary mb-3">Add Stock Entry</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Product</th>
                <th>Supplier</th>
                <th>Quantity</th>
                <th>Delivery Reference</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockEntries as $entry)
            <tr>
                <td>{{ $entry->product->product_name }}</td>
                <td>{{ $entry->supplier->supplier_name }}</td>
                <td>{{ $entry->quantity }}</td>
                <td>{{ $entry->delivery_reference }}</td>
                <td>
                    <a href="{{ route('stock_entries.show', $entry) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('stock_entries.edit', $entry) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('stock_entries.destroy', $entry) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this entry?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
