@extends('admin.layouts.master')

@section('title', 'Edit Member')

@section('content')
<div class="container">
    <h4>Edit Management Team Member</h4>

    <form action="{{ route('admin.management.update', $team->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $team->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Designation</label>
            <input type="text" name="designation" value="{{ $team->designation }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>LinkedIn URL</label>
            <input type="text" name="linkedin_url" value="{{ $team->linkedin_url }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Instagram URL</label>
            <input type="text" name="instagram_url" value="{{ $team->instagram_url }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Current Image</label><br>
            @if($team->image)
                <img src="{{ asset('reckon_product/images/management/' . $team->image) }}"
                     width="120" class="mb-2">
            @endif

            <br>
            <label>Change Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ $team->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $team->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.management.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
