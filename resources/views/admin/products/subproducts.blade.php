@extends('admin.layouts.master')

@section('title', 'Sub Products')

@section('content')

<h4>Sub Products of {{ $category->category_name }}</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Summary</th>
            <th>Image</th>
            <th>PDF</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($category->products as $product)
            <tr class="{{ $product->status == 0 ? 'inactive-row' : '' }}">
                <td>{{ $product->id }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->summary }}</td>

                <td>
                    @if($product->image)
                        <img src="{{ asset('reckon_product/images/products/' . $product->image) }}" width="60">
                    @endif
                </td>

                <td>
                    @if($product->pdf)
                        <a href="{{ asset('reckon_product/pdfs/' . $product->pdf) }}" target="_blank">PDF</a>
                    @endif
                </td>

                <td>
                    @if($product->status == 1)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.subproducts.edit', $product->id) }}" class="btn btn-sm btn-info">Edit</a>

                    <form action="{{ route('admin.subproducts.delete', $product->id) }}"
                          method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this subproduct?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
