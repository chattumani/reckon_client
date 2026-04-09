@extends('reckon_product.layout')

@section('title', "Our Achievements - GreyOrange")

@section('content')
<div class="container py-5">

  <!-- 🔸 Header Section -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">Our Achievements</h1>
    <p class="lead text-muted">
      Successfully delivering excellence across industries and being recognized for innovation and impact.
    </p>
  </div>

  <!-- 🔸 Key Milestones -->
  <section class="my-5">
    <h2 class="text-center fw-bold mb-4" data-aos="fade-up">Key Milestones</h2>
    <div class="row g-4">
      @php
        $achievements = [
          ['Projects Delivered', 'Over 150+ successful implementations across diverse industries.'],
          ['Industry Awards', 'Recognized for excellence in innovation, technology, and service delivery.'],
          ['Media Features', 'Our leadership team featured in top publications and tech interviews.'],
          ['Certifications', 'ISO, GDPR, and other global compliance certifications attained.'],
        ];
      @endphp

      @foreach ($achievements as $i => $ach)
        <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="{{ $i * 150 }}">
          <div class="card border-0 shadow-sm text-center p-4 h-100 rounded-4">
            <i class="bi bi-award display-5 text-warning mb-3"></i>
            <h5 class="fw-bold">{{ $ach[0] }}</h5>
            <p class="text-muted">{{ $ach[1] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- 🔸 Media Mentions -->
  <section class="my-5" data-aos="fade-up">
    <div class="text-center">
      <h3 class="fw-bold mb-3">Featured in Media</h3>
      <p class="text-muted">
        Management interviews, thought leadership articles, and industry recognition will be showcased here.
      </p>
    </div>
  </section>

</div>
@endsection
