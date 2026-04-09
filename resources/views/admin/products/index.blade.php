@extends('admin.layouts.master')

@section('title', 'Products')



@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert" style="margin: 0 15px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="d-flex justify-content-between mb-3 align-items-center">
    <h4>Product Categories</h4>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search products...">
            <button type="submit" class="btn btn-primary ms-2">Search</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-success">+ Add Product</a>
    </div>
</div>

@if(request('search'))
    <p><strong>Search results for:</strong> "{{ request('search') }}"</p>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Slug</th>
            <th>Image</th>
            <th>PDF</th>
            <th>Summary</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->category_name }}</td>
            <td>{{ $product->slug }}</td>
            <td>
                @if($product->image)
                    <img src="{{ asset('reckon_product/images/products/' . $product->image) }}" width="80">
                @endif
            </td>
            <td>
                @if($product->pdf)
                    <a href="{{ asset('reckon_product/pdfs/' . $product->pdf) }}" target="_blank">View PDF</a>
                @endif
            </td>
            <td>{{ Str::limit($product->summary, 60) }}</td>
           <td>
    <!-- Edit Category -->
    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>

    <!-- NEW: View Sub Products -->
    <a href="{{ route('admin.products.subproducts', $product->id) }}" 
       class="btn btn-sm btn-info">
        View Sub Products
    </a>

    <!-- Delete Category -->
    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this?')">Delete</button>
    </form>
</td>

        </tr>
        @empty
        <tr><td colspan="7" class="text-center">No Products Found</td></tr>
        @endforelse
    </tbody>
</table>

{{ $products->links() }}
@endsection
