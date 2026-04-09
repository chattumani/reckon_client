@extends('admin.layouts.master')

@section('title', 'Add Sub Product')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<h4>Add Product Under Category</h4>

<form action="{{ route('admin.subproducts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Select Category</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="product_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summary" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Upload Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label>Upload PDF</label>
        <input type="file" name="pdf" class="form-control" accept="application/pdf">
    </div>

    <button class="btn btn-success">Save Product</button>
</form>
@endsection
