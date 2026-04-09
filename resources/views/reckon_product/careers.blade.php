@extends('reckon_product.layout')
@section('title', __('messages.career_openings_title'))

@section('content')
<div class="container py-5">

  <!-- 🔹 Page Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">{{ __('messages.career_opportunities') }}</h1>
    <p class="lead text-muted">{{ __('messages.career_description') }}</p>
  </div>

  <!-- 🔸 Dynamic Job Listings -->
  <section class="mb-5" data-aos="fade-up">
    <div class="row g-4">
      @forelse ($careers as $i => $job)
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $i * 150 }}">
          <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
            <h5 class="fw-bold">{{ $job->title }}</h5>

            <p class="text-muted small">
                <i class="bi bi-geo-alt"></i> 
                {{ $job->location ?? __('messages.not_specified') }}
            </p>

            <p class="text-muted small">
                <i class="bi bi-briefcase"></i> 
                {{ $job->status ?? __('messages.not_available') }}
            </p>

            <a href="#apply" class="btn btn-sm btn-primary">
                {{ __('messages.apply_now') }}
            </a>
          </div>
        </div>
      @empty
        <div class="col-12 text-center">
          <p class="text-muted">
            {{ __('messages.no_openings') }}
          </p>
        </div>
      @endforelse
    </div>
  </section>

  <!-- 🔹 Application Form -->
  <section id="apply" data-aos="fade-up">
    <div class="card border-0 shadow-sm p-4 rounded-4">
      <h4 class="fw-bold mb-3 text-center">{{ __('messages.submit_application') }}</h4>

      @if(session('success'))
        <div class="alert alert-success text-center">
          {{ __('messages.application_success') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger text-center">
          {{ __('messages.error_occurred') }}
        </div>
      @endif

      <form method="POST"
            action="{{ route('reckon_product.submit_career') }}"
            enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
          <div class="col-md-6">
            <input type="text" name="name"
                   placeholder="{{ __('messages.full_name') }}"
                   class="form-control"
                   value="{{ old('name') }}" required>
          </div>

          <div class="col-md-6">
            <input type="email" name="email"
                   placeholder="{{ __('messages.email_address') }}"
                   class="form-control"
                   value="{{ old('email') }}" required>
          </div>

          <div class="col-md-6">
            <input type="text" name="position"
                   placeholder="{{ __('messages.position_applied_for') }}"
                   class="form-control"
                   value="{{ old('position') }}" required>
          </div>

          <div class="col-md-6">
            <input type="file" name="resume"
                   class="form-control" required>
          </div>

          <div class="col-12">
            {!! NoCaptcha::renderJs() !!}
            {!! NoCaptcha::display() !!}
          </div>

          <div class="col-12 text-center">
            <button type="submit" class="btn btn-accent mt-3">
              {{ __('messages.submit_application_btn') }}
            </button>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>
@endsection
