@extends('admin.layouts.master')

@section('title', 'Management Team')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Management Team</h4>
    <a href="{{ route('admin.management.create') }}" class="btn btn-primary">+ Add Member</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Designation</th>
            <th>LinkedIn</th>
            <th>Instagram</th>
            <th>Status</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($teams as $member)
        <tr class="{{ $member->status == 0 ? 'inactive-row' : '' }}">

                <td>{{ $member->id }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->designation }}</td>

               <td>
    @if($member->status == 1 && $member->linkedin_url)
        <a href="{{ $member->linkedin_url }}" target="_blank">LinkedIn</a>
    @elseif($member->linkedin_url)
        <span class="text-muted">LinkedIn</span>
    @endif
</td>


              <td>
    @if($member->status == 1 && $member->instagram_url)
        <a href="{{ $member->instagram_url }}" target="_blank">Instagram</a>
    @elseif($member->instagram_url)
        <span class="text-muted">Instagram</span>
    @endif
</td>


                <td>
                    @if($member->status == 1)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>

                <td>
                    @if($member->image)
                        <img src="{{ asset('reckon_product/images/management/' . $member->image) }}" width="70">
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.management.edit', $member->id) }}" class="btn btn-sm btn-info">Edit</a>

                    <form action="{{ route('admin.management.delete', $member->id) }}"
                          method="POST"
                          style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">No Management Team Members Found</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
