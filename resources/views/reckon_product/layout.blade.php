<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Reckon Computers and Consultants')</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<!-- GLightbox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
 <!-- Custom Styles -->
  <link rel="stylesheet" href="{{ asset('reckon_product/css/style.css') }}">
</head>
<body>

  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
   <a class="navbar-brand" href="{{ route('reckon_product.home') }}">
  <img src="{{ asset('reckon_product/images/logo.png') }}" alt="GreyOrange Logo" height="40">
</a>

   <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto text-uppercase fw-semibold">

        <!-- Home -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('reckon_product.home') ? 'active' : '' }}" href="{{ route('reckon_product.home') }}">{{ __('messages.home') }}
</a>
        </li>

        <!-- About Us Dropdown -->
        <li class="nav-item">
          <a class="nav-link" href="{{ route('reckon_product.about') }}" id="aboutDropdown" >{{ __('messages.about_us') }}</a>
         
        </li>

        <!-- Products Dropdown -->
      <!-- Dynamic Products Dropdown -->
<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="productDropdown" data-bs-toggle="dropdown"> {{ __('messages.products') }}</a>
  <ul class="dropdown-menu shadow-sm">
    @foreach($categories as $category)
      <li>
 <a class="dropdown-item" href="{{ route('reckon_product.category', $category->slug) }}">
    {{ $category->category_name }}
</a>
 </li>
    @endforeach
  </ul>
</li>


        <!-- HR Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="{{ route('reckon_product.human_resource') }}" id="hrDropdown" data-bs-toggle="dropdown">{{ __('messages.hr') }}</a>
          <ul class="dropdown-menu shadow-sm">
            <li><a class="dropdown-item" href="{{ route('reckon_product.human_resource') }}"> {{ __('messages.hr') }}</a></li>
            <li><a class="dropdown-item" href="{{ route('reckon_product.careers') }}"> {{ __('messages.careers') }}</a></li>
            <li><a class="dropdown-item" href="{{ route('reckon_product.csr_initiatives') }}">{{ __('messages.csr_activities') }}</a></li>
          </ul>
        </li>

        <!-- Blogs -->
  <!-- Blogs -->
<li class="nav-item">
  <a class="nav-link" href="{{ route('reckon_product.blogs') }}">
    {{ __('messages.blogs') }}
  </a>
</li>

<!-- Media Dropdown -->
<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="{{ route('reckon_product.media_centre') }}" id="mediaDropdown" data-bs-toggle="dropdown">
    {{ __('messages.media') }}
  </a>

  <ul class="dropdown-menu shadow-sm">
    <li>
      <a class="dropdown-item" href="{{ route('reckon_product.media_centre') }}">
        {{ __('messages.media_news_updates') }}
      </a>
    </li>

    <li>
      <a class="dropdown-item" href="{{ route('reckon_product.upcoming_events') }}">
        {{ __('messages.upcoming_events') }}
      </a>
    </li>

    <li>
      <a class="dropdown-item" href="{{ route('reckon_product.gallery') }}">
        {{ __('messages.gallery') }}
      </a>
    </li>
  </ul>
</li>


        <!-- Contact Us -->
         <li class="nav-item ms-2">
    <a href="{{ route('reckon_product.contact') }}" class="btn btn-primary px-3 py-2 fw-bold">
      {{ __('messages.get_in_touch') }}
    </a>
  </li>
    <li class="nav-item ms-2">
          <a href="{{ route('admin.login') }}" class="btn btn-outline-light px-3 py-2 fw-bold">
            <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('messages.login') }}
          </a>
        </li>
<li class="nav-item dropdown ms-2">
  <a class="btn btn-outline-light dropdown-toggle" href="#" data-bs-toggle="dropdown">
    🌐 {{ strtoupper(app()->getLocale()) }}
  </a>

  <ul class="dropdown-menu dropdown-menu-end">
  <li>
  <a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">
    🇺🇸 English
  </a>
</li>
    <li>
      <a class="dropdown-item" href="{{ route('lang.switch', 'ru') }}">
        🇷🇺 Русский
      </a>
    </li>
    <li>
      <a class="dropdown-item" href="{{ route('lang.switch', 'es') }}">
        🇪🇸 Español
      </a>
    </li>
    <li>
      <a class="dropdown-item" href="{{ route('lang.switch', 'fr') }}">
        🇫🇷 Français
      </a>
    </li>
  </ul>
</li>


      </ul>
    </div>
  </div>
</nav>
<!-- Page Content -->
  <main>
    @yield('content')
  </main>

  <!-- Footer -->
 <!-- Footer -->
<footer class="footer-section text-light mt-5">
  <div class="footer-overlay py-5">
    <div class="container">
      <div class="row gy-4">
        
        <!-- Company Info -->
        <div class="col-md-4">
          <h5 class="fw-bold text-uppercase mb-3 company-title">{{ __('messages.company_name') }}</h5>
          <p class="footer-text">
            {{ __('messages.company_tagline') }}.
          </p>
          <p class="mb-0">
            © 2025 {{ __('messages.company_name') }}. {{ __('messages.all_rights_reserved') }}.
          </p>
        </div>

        <!-- Site Map -->
        <div class="col-md-4">
          <h5 class="fw-bold text-uppercase mb-3 section-title">{{ __('messages.site_map') }}</h5>
          <ul class="list-unstyled footer-links">
            <li><a href="{{ route('reckon_product.home') }}"><i class="bi bi-house-door me-2"></i>{{ __('messages.home') }}</a></li>
            <li><a href="{{ route('reckon_product.about') }}"><i class="bi bi-info-circle me-2"></i>{{ __('messages.about_us') }}</a></li>
            <li><a href="{{ route('reckon_product.products') }}"><i class="bi bi-laptop me-2"></i>{{ __('messages.products') }}</a></li>
            <li><a href="{{ route('reckon_product.human_resource') }}"><i class="bi bi-people me-2"></i>{{ __('messages.hr') }}</a></li>
            <li><a href="{{ route('reckon_product.blogs') }}"><i class="bi bi-journal-text me-2"></i>{{ __('messages.blogs') }}</a></li>
            <li><a href="{{ route('reckon_product.media_centre') }}"><i class="bi bi-camera-video me-2"></i>{{ __('messages.media') }}</a></li>
            <li><a href="{{ route('reckon_product.contact') }}"><i class="bi bi-envelope me-2"></i>{{ __('messages.contact_us') }}</a></li>
          </ul>
        </div>

        <!-- Connect -->
        <div class="col-md-4">
          <h5 class="fw-bold text-uppercase mb-3 section-title">{{ __('messages.connect_with_us') }}</h5>
          <p><i class="bi bi-geo-alt-fill me-2 text-accent"></i>{{ __('messages.address') }}</p>
          <p><i class="bi bi-telephone-fill me-2 text-accent"></i>{{ __('messages.phone') }}</p>
          <p><i class="bi bi-envelope-fill me-2 text-accent"></i>{{ __('messages.email_address') }}</p>
          <div class="social-icons mt-3">
            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          </div>
        </div>

      </div>

      <hr class="mt-5 border-secondary">
      <div class="text-center small">
  {!! __('messages.designed_with') !!}
</div>

    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<!-- GLightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
    const lightbox = GLightbox({
        selector: '.gallery-lightbox'
    });
</script>

<script>
  AOS.init({
    duration: 1000, 
    once: true,      
    offset: 100      
  });
  
</script>
<script>
document.querySelectorAll('.openPdfModal').forEach(btn => {
  btn.addEventListener('click', function () {

    document.getElementById('modal_pdf').value  = this.dataset.pdf;
    document.getElementById('modal_slug').value = this.dataset.slug;

    new bootstrap.Modal(
      document.getElementById('pdfModal')
    ).show();
  });
});
</script>
</body>
</html>
