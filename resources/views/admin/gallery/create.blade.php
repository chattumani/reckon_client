@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2 class="mb-4">Add New Gallery Image</h2>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Image <span class="text-danger">*</span></label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Title (optional)</label>
            <input type="text" name="title" class="form-control">
        </div>

        <button class="btn btn-success">Save Image</button>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
