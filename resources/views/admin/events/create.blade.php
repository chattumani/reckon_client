@extends('admin.layouts.master')

@section('title', 'Add Event')

@section('content')

<h4>Add Upcoming Event</h4>

<form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Event Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Event Date</label>
        <input type="date" name="event_date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Event Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-success">Save Event</button>
</form>
@endsection
