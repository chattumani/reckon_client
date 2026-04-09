@extends('admin.layouts.master')

@section('title', 'Edit Sub Product')

@section('content')
<h4>Edit Sub Product</h4>

<form action="{{ route('admin.subproducts.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Select Category</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" 
                    {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->category_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="product_name" 
               class="form-control" required
               value="{{ $product->product_name }}">
    </div>

    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summary" class="form-control">{{ $product->summary }}</textarea>
    </div>

    <div class="mb-3">
        <label>Current Image</label><br>
        @if($product->image)
            <img src="{{ asset('reckon_product/images/products/' . $product->image) }}" 
                 width="120" class="mb-2">
        @endif
        <input type="file" name="image" class="form-control mt-2" accept="image/*">
    </div>

    <div class="mb-3">
        <label>Current PDF</label><br>
        @if($product->pdf)
            <a href="{{ asset('reckon_product/pdfs/' . $product->pdf) }}" 
               target="_blank">View PDF</a>
        @endif
        <input type="file" name="pdf" class="form-control mt-2" accept="application/pdf">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <button class="btn btn-success">Update Sub Product</button>
    <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
</form>
@endsection
