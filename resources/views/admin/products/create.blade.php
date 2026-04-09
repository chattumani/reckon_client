@extends('admin.layouts.master')

@section('title', 'Add Product')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@section('content')
<h4>Add New Product</h4>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Category Name</label>
        <input type="text" name="category_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summary" class="form-control" rows="3"></textarea>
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
