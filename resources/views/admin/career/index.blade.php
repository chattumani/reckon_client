@extends('admin.layouts.master')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Career Openings</h3>
    <a href="{{ route('admin.career.create') }}" class="btn btn-primary">+ Add Opening</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Title</th>
        <th>Location</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($careers as $career)
        <tr>
          <td>{{ $career->title }}</td>
          <td>{{ $career->location ?? 'N/A' }}</td>
          <td>{{ ucfirst($career->status) }}</td>
          <td>
            <a href="{{ route('admin.career.edit', $career->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('admin.career.destroy', $career->id) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this opening?')">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
