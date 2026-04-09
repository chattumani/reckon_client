@extends('reckon_product.layout')

@section('title', __('messages.csr_initiatives_title'))

@section('content')
<div class="container py-5">

  <!-- 🔸 Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">{{ __('messages.csr_heading') }}</h1>
    <p class="lead text-muted">
      {{ __('messages.csr_description') }}
    </p>
  </div>

  <!-- 🔸 CSR Focus Areas -->
  <section class="my-5">
    <h2 class="text-center fw-bold mb-4" data-aos="fade-up">
      {{ __('messages.csr_focus_areas') }}
    </h2>

    @php
      $csrAreas = [
        [ __('messages.csr_education'), __('messages.csr_education_desc') ],
        [ __('messages.csr_environment'), __('messages.csr_environment_desc') ],
        [ __('messages.csr_health'), __('messages.csr_health_desc') ],
        [ __('messages.csr_digital_inclusion'), __('messages.csr_digital_inclusion_desc') ],
      ];
    @endphp

    <div class="row g-4">
      @foreach ($csrAreas as $i => $area)
        <div class="col-md-3 col-sm-6" data-aos="zoom-in-up" data-aos-delay="{{ $i * 150 }}">
          <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4">
            <i class="bi bi-globe2 display-5 text-info mb-3"></i>
            <h5 class="fw-bold">{{ $area[0] }}</h5>
            <p class="text-muted">{{ $area[1] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- 🔸 Future Updates -->
  <div class="text-center mt-5" data-aos="fade-up">
    <p class="text-muted">
      {{ __('messages.csr_future_updates') }}
    </p>
  </div>

</div>
@endsection
