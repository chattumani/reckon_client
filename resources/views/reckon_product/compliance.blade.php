@extends('reckon_product.layout')

@section('title', 'Compliance - GreyOrange')

@section('content')
<div class="container py-5">

  <!-- 🔸 Header Section -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">Compliance & Audit Readiness</h1>
    <p class="lead text-muted">
      Ensuring trust, transparency, and accountability through industry-standard compliance frameworks.
    </p>
  </div>

  <!-- 🔸 Key Compliance Areas -->
  <section class="my-5">
    <h2 class="text-center fw-bold mb-4" data-aos="fade-up">Key Compliance Areas</h2>
    <div class="row g-4">
      @php
        $compliances = [
          ['ISO 27001 – Information Security Management', 'Ensures secure handling and protection of information assets.'],
          ['Data Privacy & GDPR Compliance', 'Protecting customer data and maintaining privacy standards.'],
          ['Regular Internal & External Audits', 'Maintaining transparency and continual improvement.'],
          ['Risk Management Framework', 'Systematic risk assessment and mitigation processes.'],
          ['Trust & Transparency Policies', 'Building long-term client confidence through openness.'],
        ];
      @endphp

      @foreach ($compliances as $index => $item)
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
          <div class="card h-100 border-0 shadow-sm text-center p-4 rounded-4">
            <div class="mb-3">
              <i class="bi bi-shield-check display-5 text-primary"></i>
            </div>
            <h5 class="fw-bold">{{ $item[0] }}</h5>
            <p class="text-muted">{{ $item[1] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- 🔸 Footer Text -->
  <div class="text-center mt-5" data-aos="fade-up">
    <p class="text-muted">
      Our well-documented compliance policies and periodic audits ensure we meet the highest industry standards, fostering trust and sustainable growth.
    </p>
  </div>

</div>
@endsection
