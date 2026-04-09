@extends('reckon_product.layout')

@section('title', __('messages.upcoming_events_title'))

@section('content')
<div class="container py-5">

  <!-- 🔸 Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">{{ __('messages.upcoming_events_heading') }}</h1>
    <p class="lead text-muted">
      {{ __('messages.upcoming_events_description') }}
    </p>
  </div>

  <!-- 🔸 Events List -->
  <section class="my-5">
    <div class="row g-4">

      @forelse($events as $i => $e)
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $i * 150 }}">
          <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">

            <img src="{{ asset('reckon_product/images/events/' . $e->image) }}"
                 class="card-img-top"
                 alt="{{ $e->title }}">

            <div class="card-body">
              <h5 class="fw-bold">{{ $e->title }}</h5>

              <p class="text-muted small mb-1">
                <i class="bi bi-calendar-event"></i>
                {{ date('F d, Y', strtotime($e->event_date)) }}
              </p>

              <p class="text-muted">{{ $e->description }}</p>

              <a href="{{ url('reckon-product/contact') }}" class="btn btn-sm btn-primary">
                {{ __('messages.register_now') }}
              </a>

            </div>
          </div>
        </div>

      @empty
        <div class="text-center py-5">
            <h5 class="text-muted">{{ __('messages.no_upcoming_events') }}</h5>
        </div>
      @endforelse

    </div>
  </section>

</div>
@endsection
