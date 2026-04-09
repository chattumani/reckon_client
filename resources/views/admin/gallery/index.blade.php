@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2>Gallery List</h2>

    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary mb-3">+ Add New Image</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($gallery as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td><img src="{{ asset('uploads/gallery/'.$item->image) }}" width="80"></td>
                <td>{{ $item->title }}</td>
                <td>
                    @if($item->status)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.gallery.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.gallery.delete', $item->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
