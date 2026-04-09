@extends('admin.layouts.master')

@section('title', 'Add Team Member')

@section('content')
<h4>Add Team Member</h4>

<form method="POST" action="{{ route('admin.management.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Designation</label>
        <input type="text" name="designation" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>LinkedIn URL</label>
        <input type="url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/in/username">
    </div>

    <div class="mb-3">
        <label>Instagram URL</label>
        <input type="url" name="instagram_url" class="form-control" placeholder="https://instagram.com/username">
    </div>

    <div class="mb-3">
        <label>Upload Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">Save Member</button>
</form>
@endsection
