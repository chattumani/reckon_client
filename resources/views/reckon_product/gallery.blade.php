
@extends('reckon_product.layout')
@section('title', __('messages.gallery_title'))
@section('content')

<div class="container py-5">
    <h2 class="text-center mb-4">Our Gallery</h2>

    @if($images->count() > 0)
    <div id="gallerySlider" class="carousel slide" data-bs-ride="carousel">

        <!-- Slider Indicators -->
        <div class="carousel-indicators">
            @foreach($images as $key => $img)
                <button type="button" data-bs-target="#gallerySlider" 
                        data-bs-slide-to="{{ $key }}" 
                        class="{{ $key == 0 ? 'active' : '' }}">
                </button>
            @endforeach
        </div>

        <!-- Slider Items -->
        <div class="carousel-inner">
            @foreach($images as $key => $img)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                <img src="{{ asset('uploads/gallery/'.$img->image) }}" class="d-block w-100" 
                     style="height: 500px; object-fit: cover;">
                @if($img->title)
                <div class="carousel-caption d-none d-md-block">
                    <h5>{{ $img->title }}</h5>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Prev - Next Buttons -->
        <button class="carousel-control-prev" type="button" data-bs-target="#gallerySlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#gallerySlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
    @else
        <p class="text-center text-muted">No images found in gallery.</p>
    @endif
</div>

@endsection
