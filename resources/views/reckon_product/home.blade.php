@extends('reckon_product.layout')

@section('title', 'Home - Reckon Computers and Consultants')

@section('content')
<div class="container-fluid py-5" style="background-color: #f7f6f4;">
  <div class="container py-5">
    <div class="row align-items-center justify-content-between">

      <!-- Left Section -->
      <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
        <h1 class="fw-bold mb-3" style="font-size: 2.8rem; line-height: 1.2;">
  {!! __('messages.home_heading') !!}
</h1>

<p class="text-muted mb-4 fs-5">
  {{ __('messages.home_description') }}
</p>

<a href="{{ route('reckon_product.products') }}" class="btn btn-warning fw-semibold px-4 py-2">
  {{ __('messages.explore_products') }}
</a>

      </div>

      <!-- Right Section with Slider -->
     <div class="col-lg-5" data-aos="fade-left">
  <div class="card shadow-lg border-0 rounded-4 p-4" style="background-color: #fff;">
   <h3 class="fw-bold mb-3">
    {!! __('messages.section_heading') !!}
</h3>

<p class="text-muted mb-4">
    {{ __('messages.section_description') }}
</p>


    <!-- ✅ Bootstrap Carousel Slider with Dummy Images -->
    <div id="designCarousel" class="carousel slide carousel-fade mb-4" data-bs-ride="carousel">
      <div class="carousel-inner rounded-3">

        <!-- Slide 1 -->
        <div class="carousel-item active">
          <img src="{{ asset('reckon_product/images/products/product1.jpg') }}" class="d-block w-100" alt="Dummy Image 1">
          <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
            <h5 class="text-white">Creative Dashboard</h5>
            <p class="text-light mb-2">A sleek and minimal dashboard design with powerful UX features.</p>
           
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <img src="{{ asset('reckon_product/images/products/product2.jpg') }}" class="d-block w-100" alt="Dummy Image 2">
          <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
            <h5 class="text-white">E-Commerce Template</h5>
            <p class="text-light mb-2">Modern, responsive, and built for seamless shopping experiences.</p>
           
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <img src="{{ asset('reckon_product/images/products/product3.jpg') }}" class="d-block w-100" alt="Dummy Image 3">
          <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
            <h5 class="text-white">Landing Page Concept</h5>
            <p class="text-light mb-2">A clean and bold hero layout ideal for startups and agencies.</p>
          
          </div>
        </div>

      </div>

      <!-- Carousel Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#designCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#designCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <a href="{{ route('reckon_product.products') }}" class="btn btn-warning fw-semibold px-4 py-2">
      {{ __('messages.explore_products') }}
    </a>
  </div>
</div>

    </div>
  </div>
</div>

<!-- ✅ NEW SECTION: Featured Designs (Modern Multi-Item Carousel) -->
<div class="container py-5" data-aos="fade-up">
 <h2 class="fw-bold text-center mb-5">
    {{ __('messages.featured_products') }}
</h2>


  <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      @foreach($products->chunk(3) as $index => $productChunk)
        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
          <div class="row justify-content-center">
            @foreach($productChunk as $product)
              <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">

                  <!-- ✅ Image clickable link -->
                  <a href="{{ route('reckon_product.category', ['slug' => $product->slug]) }}">
                    <img 
                      src="{{ asset('reckon_product/images/products/' . $product->image) }}" 
                      class="card-img-top rounded-top-4" 
                      alt="{{ $product->category_name }}"
                      style="height: 220px; object-fit: cover;"
                    >
                  </a>

                  <div class="card-body d-flex flex-column">
                    <h5 class="fw-semibold text-dark">{{ $product->category_name }}</h5>
                    <p class="text-muted small mb-3">{{ Str::limit($product->summary, 80) }}</p>

                    <div class="mt-auto">
                      @if(!empty($product->pdf))
     <a href="javascript:void(0)"
   class="btn btn-sm btn-outline-warning w-100 mb-2 openPdfModal"
   data-pdf="{{ $product->pdf }}"
   data-slug="{{ $product->slug }}">
   <i class="bi bi-file-earmark-pdf"></i> {{ __('messages.view_pdf') }}

</a>


                      @endif

                      <!-- ✅ Correct route for specific category -->
                      <a href="{{ route('reckon_product.category', ['slug' => $product->slug]) }}" 
                         class="btn btn-sm btn-warning w-100">
                        {{ __('messages.explore_products') }}
                      </a>

                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach

    </div>

    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <div class="text-center mt-4">
    <a href="{{ route('reckon_product.products') }}" class="btn btn-warning fw-semibold px-4 py-2">
       {{ __('messages.explore_more_designs') }}
    </a>
  </div>
</div>
@endsection
<div class="modal fade" id="pdfModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      
<form method="POST" id="pdfForm"
            action="{{ route('reckon_product.download_pdf') }}"
            target="_blank">
        @csrf
       <input type="hidden" name="pdf" id="modal_pdf">
<input type="hidden" name="slug" id="modal_slug">


        <div class="modal-header">
          <h5 class="modal-title">{{ __('messages.download_pdf') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label>{{ __('messages.name') }} *</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>{{ __('messages.email') }} *</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>{{ __('messages.mobile') }} *</label>
            <input type="text" name="mobile" class="form-control" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-warning w-100">
            {{ __('messages.submit_view_pdf') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

