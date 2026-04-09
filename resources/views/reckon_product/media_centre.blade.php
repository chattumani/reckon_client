@extends('reckon_product.layout')

@section('title', __('messages.media_centre_title'))

@section('content')
<div class="container py-5">

  <!-- 🔸 Page Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">{{ __('messages.media_centre_heading') }}</h1>
    <p class="lead text-muted">
      {{ __('messages.media_centre_description') }}
    </p>
  </div>

  <!-- 🔹 Media Coverage Section -->
  <section class="my-5">
     <h2 class="text-center fw-bold mb-4" data-aos="fade-up">
      {{ __('messages.media_highlights') }}
    </h2>
    <div class="row g-4">

      @foreach ($media as $i => $m)
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $i * 150 }}">
          <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4">

            {{-- Dynamic Image --}}
            <img src="{{ asset('reckon_product/images/media/' . $m->image) }}" class="card-img-top" alt="{{ $m->title }}">

            <div class="card-body">
              
              <h5 class="fw-bold">{{ $m->title }}</h5>

              {{-- Published Date --}}
              <p class="text-muted small mb-1">
                <i class="bi bi-calendar"></i>
                {{ \Carbon\Carbon::parse($m->published_date)->format('M d, Y') }}
              </p>

              {{-- Author --}}
              @if($m->author)
                <p class="text-muted small"><i class="bi bi-person"></i> {{ $m->author }}</p>
              @endif

              {{-- Short Description --}}
              <p class="text-muted">{{ $m->short_description }}</p>

              {{-- External Link --}}
              @if($m->url)
                <a href="{{ $m->url }}" target="_blank" class="btn btn-sm btn-primary"> {{ __('messages.view_details') }}</a>
              @endif

            </div>
          </div>
        </div>
      @endforeach

      @if($media->isEmpty())
        <p class="text-center text-muted">{{ __('messages.no_media_published') }}.</p>
      @endif

    </div>
  </section>

  <hr class="my-5">

</div>
@endsection
