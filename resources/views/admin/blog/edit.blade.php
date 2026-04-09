@extends('admin.layouts.master')

@section('content')
<div class="container">
  <h2 class="mb-4">✏️ Edit Blog</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.blog.update', $blog->blog_id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
      <label class="form-label fw-bold">Title</label>
      <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Author</label>
      <input type="text" name="author" class="form-control" value="{{ old('author', $blog->author) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
      @if ($blog->image)
        <img id="imagePreview" src="{{ asset('uploads/blogs/' . $blog->image) }}" class="mt-3 rounded" style="max-width: 250px;">
      @else
        <img id="imagePreview" class="mt-3 rounded" style="max-width: 250px; display: none;">
      @endif
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Short Description</label>
      <textarea name="short_description" class="form-control" rows="3" required>{{ old('short_description', $blog->short_description) }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Full Text</label>
      <textarea name="full_text" class="form-control" rows="6" required>{{ old('full_text', $blog->full_text) }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Status</label>
      <select name="status" class="form-select" required>
        <option value="Active" {{ $blog->status == 'Active' ? 'selected' : '' }}>Active</option>
        <option value="Inactive" {{ $blog->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Update Blog</button>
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
