@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Gallery Image</h2>

    <form action="{{ route('admin.gallery.update', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="{{ asset('uploads/gallery/' . $data->image) }}" width="150" class="mb-2" />
        </div>

        <div class="mb-3">
            <label class="form-label">Change Image (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Title (optional)</label>
            <input type="text" name="title" class="form-control" value="{{ $data->title }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
