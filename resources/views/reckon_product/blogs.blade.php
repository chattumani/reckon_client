@extends('reckon_product.layout')

@section('title', __('messages.blogs_publications_title'))

@section('content')
<div class="container py-5">

  <!-- 🔸 Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">{{ __('messages.blogs_heading') }}</h1>
    <p class="lead text-muted">{{ __('messages.blogs_description') }}</p>
  </div>

  <!-- 🔸 Blogs List -->
  <section class="my-5">
    <div class="row g-4">
      @forelse ($blogs as $i => $blog)
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $i * 150 }}">
          <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
            <img 
              src="{{ asset('uploads/blogs/' . $blog->image) }}" 
              class="card-img-top" 
              alt="{{ $blog->title }}" 
              style="height: 240px; object-fit: cover;">

            <div class="card-body">
              <h5 class="fw-bold">{{ $blog->title }}</h5>

              <p class="text-muted small">
                {{ __('messages.blog_by') }} {{ $blog->author }} • 
                {{ $blog->created_at->format('M d, Y') }}
              </p>

              <p class="text-muted">{{ Str::limit($blog->short_description, 120) }}</p>

              <a href="{{ route('reckon_product.blog_detail', $blog->blog_id) }}" 
                 class="btn btn-sm btn-accent">
                {{ __('messages.read_more') }}
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center">
          <p class="text-muted">{{ __('messages.no_blogs_available') }}</p>
        </div>
      @endforelse
    </div>
  </section>

</div>
@endsection
