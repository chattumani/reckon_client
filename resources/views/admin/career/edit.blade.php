@extends('reckon_product.layout')

@section('content')
<div class="container">
  <h3>Edit Career Opening</h3>
  <form action="{{ route('admin.career.update', $career->id) }}" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label">Job Title</label>
      <input type="text" name="title" value="{{ $career->title }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Location</label>
      <input type="text" name="location" value="{{ $career->location }}" class="form-control">
    </div>

   

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" rows="4" class="form-control">{{ $career->description }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="Active" {{ $career->status == 'Active' ? 'selected' : '' }}>Active</option>
        <option value="Inactive" {{ $career->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('admin.career.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
