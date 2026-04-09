@extends('admin.layouts.master')

@section('title', 'Add New Media')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">➕ Add New Media</h3>
        <a href="{{ route('admin.media.index') }}" class="btn btn-secondary">⬅ Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" value="{{ old('author') }}">
                    </div>
                </div>

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">URL</label>
                        <input type="text" name="url" class="form-control" value="{{ old('url') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Published Date</label>
                        <input type="date" name="published_date" class="form-control" value="{{ old('published_date') }}">
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" rows="4" class="form-control">{{ old('short_description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button class="btn btn-primary px-4">💾 Save Media</button>

            </form>

        </div>
    </div>

</div>

@endsection
