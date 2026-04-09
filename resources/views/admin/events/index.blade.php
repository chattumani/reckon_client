@extends('admin.layouts.master')

@section('title', 'Upcoming Events')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-between mb-3">
    <h4>Upcoming Events</h4>
    <a href="{{ route('admin.events.create') }}" class="btn btn-success">+ Add Event</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Date</th>
            <th>Image</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($events as $event)
        <tr class="{{ $event->status == 0 ? 'opacity-50' : '' }}">
            <td>{{ $event->id }}</td>
            <td>{{ $event->title }}</td>
            <td>{{ $event->event_date }}</td>
            <td>
                @if($event->image)
                <img src="{{ asset('reckon_product/images/events/'.$event->image) }}" width="80">
                @endif
            </td>
            <td>
                <span class="badge {{ $event->status ? 'bg-success' : 'bg-danger' }}">
                    {{ $event->status ? 'Active' : 'Inactive' }}
                </span>
            </td>

            <td>
                <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-info btn-sm">Edit</a>

                <form action="{{ route('admin.events.delete', $event->id) }}" method="POST"
                      style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
