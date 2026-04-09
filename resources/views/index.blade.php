<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GreyOrange | Product Showcase</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Custom CSS -->
  <!-- Custom CSS -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-orange" href="#">GreyOrange</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="#media">Media</a></li>
          <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="#careers">Careers</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-md-6 text-start px-5" data-aos="fade-right">
          <h1 class="fw-bold">Modern Design. <br> Fresh Perspective.</h1>
          <p>Discover innovative, user-friendly, and impactful product designs crafted for modern businesses.</p>
          <a href="#products" class="btn btn-orange">Explore Products</a>
        </div>
        <div class="col-md-6 text-center" data-aos="fade-left">
          <div class="hero-card shadow-sm text-start">
            <h2>Modern Design. <br> Fresh Perspective.</h2>
            <p>Discover innovative, user-friendly, and impactful product designs crafted for modern businesses.</p>
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" 
                 alt="Modern Product Design" class="img-fluid rounded mt-3">
            <a href="#products" class="btn btn-orange mt-3">Explore Products</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Products Section -->
 <section id="products" class="products py-5 bg-light">
    <div class="container text-center">
      <h2 class="section-title mb-5">Our Products</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="product-card p-4 shadow-sm">
            <img src="{{ asset('images/first_img.png') }}" class="img-fluid mb-3" alt="Precision Sensor">
            <h5 class="fw-bold">PRECISION SENSOR</h5>
            <p class="text-muted">High accuracy sensor systems for industrial applications.</p>
            <a href="#" class="btn btn-blue btn-sm">Download Datasheet</a>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="product-card p-4 shadow-sm">
            <img src="{{ asset('images/second_img.png') }}" class="img-fluid mb-3" alt="Smart Controller">
            <h5 class="fw-bold">SMART CONTROLLER</h5>
            <p class="text-muted">Efficient control unit designed for automation and monitoring.</p>
            <a href="#" class="btn btn-orange btn-sm">Request Quote</a>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
          <div class="product-card p-4 shadow-sm">
            <img src="{{ asset('images/third_img.png') }}" class="img-fluid mb-3" alt="Data Logger">
            <h5 class="fw-bold">DATA LOGGER</h5>
            <p class="text-muted">Advanced data recording system built for industries.</p>
            <a href="#" class="btn btn-blue btn-sm">Download Datasheet</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact" class="footer py-4">
    <div class="container text-center">
      <p class="mb-1">&copy; 2025 GreyOrange | Designed with <span style="color:#F36F21;">Passion</span> & Precision.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
  </script>
</body>
</html>
