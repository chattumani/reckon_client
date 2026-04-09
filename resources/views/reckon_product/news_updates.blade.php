@extends('reckon_product.layout')

@section('title', "News & Updates - GreyOrange")

@section('content')
<div class="container py-5">

  <!-- 🔸 Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">News & Updates</h1>
    <p class="lead text-muted">Stay informed about the latest announcements, product launches, and milestones.</p>
  </div>

  <!-- 🔸 News Cards -->
  <section class="my-5">
    <div class="row g-4">
      @php
        $news = [
          [
            'title' => 'New Product Launch – SmartFleet Controller',
            'image' => 'reckon_product/images/news/news1.png',
            'desc' => 'Our latest SmartFleet Controller is now available — empowering logistics businesses with AI-driven automation and efficiency.',
            'date' => 'Nov 2025',
            'is_new' => true,
          ],
          [
            'title' => 'GreyOrange Recognized at Tech Innovation Summit',
            'image' => 'reckon_product/images/news/news2.png',
            'desc' => 'We proudly received the “Innovation Excellence Award 2025” for our contributions to intelligent automation technology.',
            'date' => 'Oct 2025',
            'is_new' => false,
          ],
          [
            'title' => 'MD’s Note – Vision for 2026',
            'image' => 'reckon_product/images/news/news3.png',
            'desc' => 'Our Managing Director shares the roadmap for upcoming projects, enhanced R&D, and client-centric initiatives.',
            'date' => 'Sep 2025',
            'is_new' => false,
          ],
        ];
      @endphp

      @foreach ($news as $i => $n)
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $i * 150 }}">
          <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4">
            <div class="position-relative">
              <img src="{{ asset($n['image']) }}" class="card-img-top" alt="{{ $n['title'] }}">
              @if($n['is_new'])
                <span class="badge bg-danger position-absolute top-0 end-0 m-2">New</span>
              @endif
            </div>
            <div class="card-body">
              <h5 class="fw-bold">{{ $n['title'] }}</h5>
              <p class="text-muted small">{{ $n['date'] }}</p>
              <p class="text-muted">{{ $n['desc'] }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>

</div>
@endsection
