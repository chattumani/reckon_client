@extends('admin.layouts.master')

@section('content')
<div class="container">
  <h2 class="mb-4">➕ Add New Blog</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
      <label class="form-label fw-bold">Title</label>
      <input type="text" name="title" class="form-control" placeholder="Enter blog title" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Author</label>
      <input type="text" name="author" class="form-control" placeholder="Enter author name" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
      <img id="imagePreview" class="mt-3 rounded" style="max-width: 250px; display: none;">
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Short Description</label>
      <textarea name="short_description" class="form-control" rows="3" placeholder="Enter short description" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Full Text</label>
      <textarea name="full_text" class="form-control" rows="6" placeholder="Enter full blog text" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Status</label>
      <select name="status" class="form-select" required>
        <option value="Active" selected>Active</option>
        <option value="Inactive">Inactive</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">Save Blog</button>
    <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<script>
function previewImage(event) {
  const image = document.getElementById('imagePreview');
  image.src = URL.createObjectURL(event.target.files[0]);
  image.style.display = 'block';
}
</script>
@endsection
