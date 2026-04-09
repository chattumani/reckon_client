@extends('admin.layouts.master')

@section('title', 'Blog List')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">📝 Blog Management</h3>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Blog
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($blogs as $blog)
                    <tr>
                        <td>{{ $blog->blog_id }}</td>

                        <td>
                            @if($blog->image)
                                <img src="{{ asset('uploads/blogs/'.$blog->image) }}" 
                                     width="70" height="50" 
                                     class="rounded shadow-sm object-fit-cover">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->author }}</td>

                        <td>
                            <!-- Toggle Active/Inactive -->
                            <form action="{{ route('admin.blog.toggleStatus', $blog->blog_id) }}" 
                                  method="POST" class="m-0 p-0">
                                @csrf
                                <button type="submit" 
                                    class="btn btn-sm {{ $blog->status == 'Active' ? 'btn-success' : 'btn-danger' }}">
                                    {{ $blog->status }}
                                </button>
                            </form>
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">

                                {{-- Edit Button --}}
                                @if($blog->status == 'Active')
                                    <a href="{{ route('admin.blog.edit', $blog->blog_id) }}"
                                       class="btn btn-sm btn-warning d-flex align-items-center gap-1 px-3">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-warning px-3" disabled>
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                @endif

                                {{-- Delete Button --}}
                                <form action="{{ route('admin.blog.destroy', $blog->blog_id) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this blog?')"
                                      class="m-0 p-0">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger d-flex align-items-center gap-1 px-3">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection
