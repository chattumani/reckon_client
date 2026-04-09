@extends('reckon_product.layout')

@section('title', 'About Us - Reckon Computers and Consultants')

@section('content')
<div class="container py-5">

  <!-- ===========================
       About Section
  ============================ -->
  <div class="text-center mb-5" data-aos="fade-down">
    <h1 class="fw-bold">
    {{ __('messages.about_page_heading') }}
</h1>

<p class="lead text-muted" data-aos="fade-up" data-aos-delay="100">
    {{ __('messages.about_page_description') }}
</p>

  </div>

  <div class="row align-items-center mb-5">
    <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-right">
      <img src="{{ asset('reckon_product/images/about/ISO_Certification.png') }}" 
           alt="About Us" 
           class="img-fluid rounded shadow-sm">
    </div>

    <div class="col-md-6" data-aos="fade-left" data-aos-delay="100">
     <h3 class="mb-3">
    {{ __('messages.who_we_are') }}
</h3>

<p>
    {{ __('messages.who_we_are_description') }}
</p>


      <div data-aos="fade-up" data-aos-delay="200">
      <h3 class="mt-4 mb-3">
    {{ __('messages.our_vision') }}
</h3>

<p>
    {{ __('messages.our_vision_description') }}
</p>

      </div>

      <div data-aos="fade-up" data-aos-delay="300">
        <h3 class="mt-4 mb-3">
    {{ __('messages.our_mission') }}
</h3>

<p>
    {{ __('messages.our_mission_description') }}
</p>

      </div>
    </div>
  </div>

  <!-- Divider -->
  <hr class="my-5">

  <!-- ===========================
       Management Team Section
  ============================ -->
  <div class="text-center mb-5" data-aos="fade-down">
    <h1 class="fw-bold mb-3">
    {{ __('messages.management_team_heading') }}
</h1>

<p class="lead text-muted mx-auto" style="max-width: 720px;">
    {{ __('messages.management_team_description') }}
</p>

  </div>

  <!-- Team Grid -->
  <div class="row g-4 justify-content-center mb-5">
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

  <!-- Divider -->
  <hr class="my-5">

 <!-- ===========================
     Voice of Customer Section
=========================== -->
<div class="text-center mb-5" data-aos="fade-up">
  <h1 class="fw-bold">
    {{ __('messages.voice_of_customers_heading') }}
</h1>

<p class="lead text-muted">
    {{ __('messages.voice_of_customers_description') }}
</p>

</div>

<section class="my-5 container">
  <div class="row g-4 justify-content-center">
    @php
      $testimonials = [
        [
          'client' => 'TechNova Industries',
          'image' => 'rollover1.jpg',
          'feedback' => 'GreyOrange’s automation solutions streamlined our entire logistics workflow. Their attention to detail and post-deployment support exceeded expectations.'
        ],
        [
          'client' => 'AlphaSmart Solutions',
          'image' => 'rollover2.jpg',
          'feedback' => 'Professional, innovative, and always proactive. Their products truly reflect world-class quality.'
        ],
        [
          'client' => 'OmniRetail Group',
          'image' => 'rollover3.jpg',
          'feedback' => 'The team at GreyOrange delivered our project ahead of schedule and transformed how we manage warehouse operations.'
        ]
      ];

      $placeholder = 'https://via.placeholder.com/400x220?text=No+Image';
    @endphp

    @foreach ($testimonials as $index => $t)
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 150 }}">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          
          <!-- ✅ Image (same structure as your product cards) -->
          <img 
            src="{{ asset('reckon_product/images/clients/' . $t['image']) }}" 
            onerror="this.onerror=null;this.src='{{ $placeholder }}';"
            class="card-img-top rounded-top-4"
            alt="{{ $t['client'] }}"
            style="height: 220px; object-fit: cover;"
          >

          <div class="card-body text-center p-4">
            <p class="text-muted fst-italic small mb-3">“{{ $t['feedback'] }}”</p>
            <h6 class="fw-bold text-primary">{{ $t['client'] }}</h6>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>


  <!-- Divider -->
  <hr class="my-5">

  <!-- ===========================
       Achievements Section
  ============================ -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">{{ __('messages.achievements_heading') }}</h1>
    <p class="lead text-muted">
        {{ __('messages.achievements_description') }}
    </p>
</div>

<section class="my-5">
    <h2 class="text-center fw-bold mb-4" data-aos="fade-up">
        {{ __('messages.key_milestones') }}
    </h2>

    <div class="row g-4">

        @php
            $achievements = [
                [
                    __('messages.milestone_projects'),
                    __('messages.milestone_projects_desc')
                ],
                [
                    __('messages.milestone_awards'),
                    __('messages.milestone_awards_desc')
                ],
                [
                    __('messages.milestone_media'),
                    __('messages.milestone_media_desc')
                ],
                [
                    __('messages.milestone_certifications'),
                    __('messages.milestone_certifications_desc')
                ],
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


  <!-- Media Mentions -->
<section class="my-5" data-aos="fade-up">
    <div class="text-center">
        <h3 class="fw-bold mb-3">
            {{ __('messages.featured_in_media') }}
        </h3>

        <p class="text-muted">
            {{ __('messages.featured_in_media_description') }}
        </p>
    </div>
</section>


</div>
@endsection
