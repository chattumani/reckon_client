@extends('reckon_product.layout')

@section('title', "Voice of Customer - GreyOrange")

@section('content')
<div class="container py-5">

  <!-- 🔸 Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">Voice of Our Customers</h1>
    <p class="lead text-muted">What our valued clients say about partnering with GreyOrange.</p>
  </div>

  <!-- 🔸 Testimonials Section -->
  <section class="my-5">
    <div class="row g-4">
      @php
        $testimonials = [
          [
            'client' => 'TechNova Industries',
            'logo' => 'reckon_product/images/clients/technova.png',
            'feedback' => 'GreyOrange’s automation solutions streamlined our entire logistics workflow. Their attention to detail and post-deployment support exceeded expectations.'
          ],
          [
            'client' => 'AlphaSmart Solutions',
            'logo' => 'reckon_product/images/clients/alphasmart.png',
            'feedback' => 'Professional, innovative, and always proactive. Their products truly reflect world-class quality.'
          ],
          [
            'client' => 'OmniRetail Group',
            'logo' => 'reckon_product/images/clients/omniretail.png',
            'feedback' => 'The team at GreyOrange delivered our project ahead of schedule and transformed how we manage warehouse operations.'
          ]
        ];
      @endphp

      @foreach ($testimonials as $index => $t)
        <div class="col-md-4" data-aos="flip-up" data-aos-delay="{{ $index * 150 }}">
          <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-4">
            <img src="{{ asset($t['logo']) }}" class="img-fluid mb-3" alt="{{ $t['client'] }}" style="max-height: 60px; object-fit: contain;">
            <p class="text-muted fst-italic">“{{ $t['feedback'] }}”</p>
            <h6 class="fw-bold mt-3 text-primary">{{ $t['client'] }}</h6>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- 🔸 CTA -->
  <div class="text-center mt-5" data-aos="fade-up">
    <a href="#contact" class="btn btn-accent btn-lg">Share Your Experience</a>
  </div>

</div>
@endsection
