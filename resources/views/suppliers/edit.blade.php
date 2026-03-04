@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Supplier</h1>
    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="supplier_code" class="form-label">Supplier Code</label>
            <input type="text" name="supplier_code" class="form-control" required value="{{ old('supplier_code', $supplier->supplier_code) }}">
            @error('supplier_code')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="supplier_name" class="form-label">Supplier Name</label>
            <input type="text" name="supplier_name" class="form-control" required value="{{ old('supplier_name', $supplier->supplier_name) }}">
            @error('supplier_name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="contact_email" class="form-label">Contact Email</label>
            <input type="email" name="contact_email" class="form-control" required value="{{ old('contact_email', $supplier->contact_email) }}">
            @error('contact_email')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="contact_number" class="form-label">Contact Number</label>
            <input type="text" name="contact_number" class="form-control" required value="{{ old('contact_number', $supplier->contact_number) }}">
            @error('contact_number')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
