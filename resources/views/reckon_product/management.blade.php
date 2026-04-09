@extends('reckon_product.layout')

@section('title', 'Management Team - GreyOrange')

@section('content')
<div class="container py-5">

  <!-- Title Section -->
  <div class="text-center mb-5" data-aos="fade-down">
    <h1 class="fw-bold mb-3">Our Management Team</h1>
    <p class="lead text-muted mx-auto" style="max-width: 720px;">
      Meet the leaders who inspire innovation, drive excellence, and shape the future of GreyOrange.
    </p>
  </div>

  <!-- Team Grid -->
<div class="row g-4 justify-content-center">
  @forelse($teamMembers as $index => $member)
    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 150 }}">
      <div class="team-card shadow-sm border-0 position-relative overflow-hidden rounded-4 h-100">
        
        <!-- Image -->
        <div class="team-img position-relative">
          <img src="{{ asset('reckon_product/images/management/' . $member->image) }}"
               alt="{{ $member->name }}"
               class="img-fluid w-100 team-image"
               style="height: 350px; object-fit: cover; border-top-left-radius: 14px; border-top-right-radius: 14px;">

          <!-- Overlay -->
          <div class="team-overlay d-flex justify-content-center align-items-center flex-column">
            <div class="social-links text-center">
              @if($member->linkedin_url)
                <a href="{{ $member->linkedin_url }}" target="_blank" class="social-icon linkedin me-3">
                  <i class="bi bi-linkedin"></i>
                </a>
              @endif
              @if($member->instagram_url)
                <a href="{{ $member->instagram_url }}" target="_blank" class="social-icon instagram me-3">
                  <i class="bi bi-instagram"></i>
                </a>
              @endif
              @if($member->twitter_url)
                <a href="{{ $member->twitter_url }}" target="_blank" class="social-icon twitter">
                  <i class="bi bi-twitter-x"></i>
                </a>
              @endif
            </div>
          </div>
        </div>

        <!-- Details -->
        <div class="card-body text-center py-4">
          <h5 class="fw-bold text-dark mb-1">{{ $member->name }}</h5>
          <p class="text-muted small mb-2">{{ $member->designation }}</p>
          @if($member->description)
            <p class="text-secondary small px-3">{{ Str::limit($member->description, 120) }}</p>
          @endif
        </div>

      </div>
    </div>
  @empty
    <div class="col-12 text-center" data-aos="fade-up">
      <p class="text-muted">No management members added yet.</p>
    </div>
  @endforelse
</div>


</div>
@endsection
