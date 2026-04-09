@extends('admin.layouts.master')

@section('title', 'Edit Product')

@section('content')
<h4>Edit Product</h4>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Category Name</label>
        <input type="text" name="category_name" value="{{ $product->category_name }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summary" class="form-control" rows="3">{{ $product->summary }}</textarea>
    </div>

    <div class="mb-3">
        <label>Current Image</label><br>
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" width="100">
        @endif
    </div>

    <div class="mb-3">
        <label>Change Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label>Current PDF</label><br>
        @if($product->pdf)
            <a href="{{ asset('storage/' . $product->pdf) }}" target="_blank">View PDF</a>
        @endif
    </div>

    <div class="mb-3">
        <label>Change PDF</label>
        <input type="file" name="pdf" class="form-control" accept="application/pdf">
    </div>

    <button class="btn btn-primary">Update Product</button>
</form>
@endsection
