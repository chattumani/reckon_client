@extends('admin.layouts.master')

@section('content')
<div class="container">
  <h3>Add Career Opening</h3>
  <form action="{{ route('admin.career.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Location</label>
      <input type="text" name="location" class="form-control">
    </div>
	
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
    </div>
    <button class="btn btn-success">Save</button>
  </form>
</div>
@endsection
