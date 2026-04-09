@extends('reckon_product.layout')

@section('title', $blog->title . ' - GreyOrange')

@section('content')
<div class="container py-5" data-aos="fade-up">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <div class="text-center mb-4">
        <h1 class="fw-bold">{{ $blog->title }}</h1>
        <p class="text-muted">By {{ $blog->author }} • {{ $blog->created_at->format('F d, Y') }}</p>
      </div>

      @if($blog->image)
        <img src="{{ asset('uploads/blogs/' . $blog->image) }}" class="img-fluid rounded-4 mb-4" alt="{{ $blog->title }}">
      @endif

      <p class="lead">{{ $blog->short_description }}</p>
      <div class="mt-4">
        {!! nl2br(e($blog->full_text)) !!}
      </div>

      <div class="mt-5 text-center">
        <a href="{{ route('reckon_product.blogs') }}" class="btn btn-outline-dark">← Back to Blogs</a>
      </div>

    </div>
  </div>
</div>
@endsection
