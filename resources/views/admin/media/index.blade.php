@extends('admin.layouts.master')
@section('title', 'Media List')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">📂 Media Library</h3>
        <a href="{{ route('admin.media.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Media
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
                        <th>Published Date</th>
                        <th>Status</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach($media as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($item->image)
                                <img src="{{ asset('reckon_product/images/media/' . $item->image) }}"
                                     width="70" height="45"
                                     class="rounded border shadow-sm object-fit-cover">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td>{{ $item->title }}</td>
                        <td>{{ $item->author }}</td>
                        <td>{{ $item->published_date }}</td>

                        <td>
                            <form method="POST" action="{{ route('admin.media.toggleStatus', $item->id) }}">
                                @csrf
                                <button class="btn btn-sm {{ $item->status ? 'btn-success' : 'btn-danger' }}">
                                    {{ $item->status ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">

                                {{-- Edit Button --}}
                                <a href="{{ route('admin.media.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning d-flex align-items-center gap-1 px-3">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                {{-- Delete Button --}}
                                <form action="{{ route('admin.media.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this media?')"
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

                    @if($media->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center text-muted">No media found.</td>
                    </tr>
                    @endif

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
