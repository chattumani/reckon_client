@extends('reckon_product.layout')

@section('title', $category->category_name)

@section('content')
<div class="container py-5">

    <h1 class="text-center fw-bold mb-4" data-aos="fade-down">
        {{ $category->category_name }}
    </h1>

    <p class="text-center text-muted mb-4" data-aos="fade-down" data-aos-delay="150">
        {{ $category->summary }}
    </p>

    <!-- 🔍 Search Bar -->
    <form action="{{ route('reckon_product.category', $category->slug) }}" method="GET" class="mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6" data-aos="fade-right">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $search ?? '' }}" 
                    class="form-control form-control-lg" 
                    placeholder="{{ __('messages.search_product') }}"
                >
            </div>
            <div class="col-md-2" data-aos="fade-left">
                <button class="btn btn-primary btn-lg w-100">{{ __('messages.search') }}</button>
            </div>
        </div>
    </form>

    <!-- LIST ALL SUB PRODUCTS -->
    <div class="row g-4 justify-content-center">

        @forelse($products as $index => $product)

            <!-- ⭐ AOS Added Here -->
            <div class="col-lg-4 col-md-6" 
                 data-aos="zoom-in" 
                 data-aos-delay="{{ $index * 150 }}">

                <div class="card shadow-sm border-0 h-100 text-center rounded-4">

                    <img 
                        src="{{ asset('reckon_product/images/products/' . $product->image) }}" 
                        class="img-fluid rounded-top" 
                        style="height: 250px; object-fit: cover;"
                    >

                    <div class="card-body">
                        <h5 class="fw-bold">{{ $product->product_name }}</h5>
                        <p class="text-muted small">{{ Str::limit($product->summary, 100) }}</p>

                        @if($product->pdf)
                            <a href="{{ asset('reckon_product/pdfs/' . $product->pdf) }}" 
                               target="_blank" 
                               class="btn btn-warning btn-sm fw-semibold">
                                <i class="bi bi-file-earmark-pdf-fill"></i> {{ __('messages.view_datasheet') }}
                            </a>
                        @endif
                    </div>

                </div>
            </div>

        @empty
            <p class="text-center text-muted" data-aos="fade-up">{{ __('messages.no_products_found') }}.</p>
        @endforelse

    </div>

    <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="300">
        <a href="{{ url('reckon-product/products') }}" class="btn btn-secondary">
            ← {{ __('messages.back_to_products') }}
        </a>
    </div>

</div>
@endsection

