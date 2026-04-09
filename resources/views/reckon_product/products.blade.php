@extends('reckon_product.layout')

@section('title', 'Products - GreyOrange')

@section('content')
<div class="container py-5">

  <!-- Header Section -->
  <div class="text-center mb-5" data-aos="fade-down">
    <h1 class="fw-bold mb-3">Our Product Categories</h1>
    <p class="lead text-muted mx-auto" style="max-width: 720px;">
      Explore our innovative range of industrial solutions, designed with precision, reliability, and performance excellence.
    </p>
  </div>

  <!-- Product Grid -->
<div class="row g-4 justify-content-center">
  @forelse($products as $index => $product)
    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 150 }}">
      <div class="product-card shadow-sm border-0 h-100 text-center position-relative overflow-hidden rounded-4">

        <!-- ✅ Clickable Product Image -->
        <a href="{{ route('reckon_product.category', ['slug' => $product->slug]) }}" class="d-block position-relative">
          <img 
            src="{{ asset('reckon_product/images/products/' . $product->image) }}" 
            class="img-fluid product-image w-100 rounded-top-4" 
            alt="{{ $product->category_name }}"
            style="height: 260px; object-fit: cover;">
          
          <!-- Overlay for PDF Button -->
          <div class="product-overlay d-flex justify-content-center align-items-center">
            @if($product->pdf)
              <a href="{{ asset('reckon_product/pdfs/' . $product->pdf) }}" 
                 target="_blank" 
                 class="btn btn-light btn-sm fw-semibold shadow">
                <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> View Datasheet
              </a>
            @else
              <span class="text-light small opacity-75">No PDF available</span>
            @endif
          </div>
        </a>

        <!-- Product Info -->
        <div class="card-body py-4">
          <!-- ✅ Clickable Product Title -->
          <h5 class="fw-bold text-dark mb-2">
            <a href="{{ route('reckon_product.category', ['slug' => $product->slug]) }}" 
               class="text-decoration-none text-dark">
              {{ $product->category_name }}
            </a>
          </h5>
          <p class="text-muted small mb-3">{{ Str::limit($product->summary, 100) }}</p>

          <!-- ✅ “Explore Product” Button -->
          <a href="{{ route('reckon_product.category', ['slug' => $product->slug]) }}" 
             class="btn btn-sm btn-warning fw-semibold">
            Explore Product
          </a>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12 text-center" data-aos="fade-up">
      <p class="text-muted">No product categories added yet.</p>
    </div>
  @endforelse
</div>


</div>
@endsection
