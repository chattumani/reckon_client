@extends('admin.layouts.master')

@section('title', 'Edit Media')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">✏ Edit Media</h3>
        <a href="{{ route('admin.media.index') }}" class="btn btn-secondary">⬅ Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.media.update', $media->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" value="{{ $media->title }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" value="{{ $media->author }}" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">URL</label>
                        <input type="text" name="url" value="{{ $media->url }}" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Published Date</label>
                        <input type="date" name="published_date" value="{{ $media->published_date }}" class="form-control">
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" rows="4" class="form-control">{{ $media->short_description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    @if($media->image)
                        <img src="{{ asset('storage/' . $media->image) }}" width="120" class="rounded mb-2">
                    @else
                        <p class="text-muted">No image uploaded</p>
                    @endif
                    <input type="file" name="image" class="form-control mt-2">
                </div>

                <button class="btn btn-primary px-4">💾 Update Media</button>

            </form>

        </div>
    </div>

</div>

@endsection
