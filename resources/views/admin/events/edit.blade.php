@extends('admin.layouts.master')

@section('title', 'Edit Event')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<h4>Edit Upcoming Event</h4>

<form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Event Title</label>
        <input type="text" name="title" value="{{ $event->title }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Event Date</label>
        <input type="date" name="event_date" value="{{ $event->event_date }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4">{{ $event->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Current Image</label><br>
        @if($event->image)
            <img src="{{ asset('reckon_product/images/events/' . $event->image) }}" width="150" class="rounded mb-2">
        @endif
        <input type="file" name="image" class="form-control mt-2">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1" {{ $event->status == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ $event->status == 0 ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <button class="btn btn-primary">Update Event</button>
    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Back</a>
</form>

@endsection
