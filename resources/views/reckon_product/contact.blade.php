@extends('reckon_product.layout')

@section('title', __('messages.contact_us_title'))

@section('content')
<div class="container py-5">

  <!-- Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">{{ __('messages.contact_us_heading') }}</h1>
    <p class="lead text-muted">{{ __('messages.contact_us_description') }}</p>
    <!-- 🔹 Add Call-to-Action Buttons -->
    <div class="mt-4">
      <a href="{{ route('reckon_product.products') }}" class="btn btn-outline-primary btn-lg me-2">
        {{ __('messages.learn_more') }}
      </a>
      <a href="#contact-form" class="btn btn-primary btn-lg">
        {{ __('messages.get_in_touch') }}
      </a>
    </div>
  </div>

  <!-- Success Message -->
  @if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
  @endif

  <!-- Contact Form -->
  <div class="row justify-content-center" data-aos="fade-up" id="contact-form">
    <div class="col-md-8">
      <div class="card border-0 shadow-sm p-4 rounded-4">
        <form method="POST" action="{{ route('reckon_product.submit_contact') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label fw-bold">{{ __('messages.full_name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">{{ __('messages.email_address') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">{{ __('messages.message') }}</label>
            <textarea name="message" class="form-control" rows="4" required>{{ old('message') }}</textarea>
          </div>
          <div class="mb-3">
            {!! NoCaptcha::renderJs() !!}
            {!! NoCaptcha::display() !!}
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-primary px-5 py-2 fs-5">{{ __('messages.send_message') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- 🌍 Google Map Section -->
  <div class="mt-5" data-aos="fade-up">
    <h3 class="text-center fw-bold mb-4">{{ __('messages.our_location') }}</h3>
    <div class="ratio ratio-16x9 rounded-4 shadow-sm">
      <iframe
        src="https://www.google.com/maps?q=351,+3rd,+CENTRUM+PLAZA,+Golf+Course+Rd,+near+Rapid+Metro+station,+IILM+Institute,+Sector+54,+Gurugram,+Haryana+122011&output=embed"
        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>

</div>
@endsection
