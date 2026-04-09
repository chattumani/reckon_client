@extends('reckon_product.layout')

@section('title', 'Newsletter Subscription - GreyOrange')

@section('content')
<div class="container py-5">

  <!-- 🔸 Header -->
  <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">Newsletter & Publications</h1>
    <p class="lead text-muted">Stay informed with our latest insights, product updates, and success stories.</p>
  </div>

  <!-- 🔸 Sample Newsletter -->
  <section class="my-5" data-aos="fade-up">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Sample Newsletter – Q4 2025</h5>
        <p class="text-muted">
          This issue highlights our latest product launches, automation trends, and case studies from global partners.
          Subscribe below to receive future editions directly in your inbox.
        </p>
        <a href="#" class="btn btn-accent btn-sm">Download Sample</a>
      </div>
    </div>
  </section>

  <!-- 🔸 Subscription Form -->
  <section id="subscribe" class="mt-5" data-aos="zoom-in">
    <div class="card border-0 shadow-sm p-4 rounded-4">
      <h5 class="fw-bold mb-3 text-center">Subscribe to Our Newsletter</h5>
      <form action="#" method="post" class="text-center">
        <input type="email" class="form-control mb-3 w-50 mx-auto" placeholder="Enter your email address" required>
        <button type="submit" class="btn btn-primary">Subscribe</button>
        <p class="text-muted small mt-2">You can unsubscribe anytime.</p>
      </form>
    </div>
  </section>

</div>
@endsection
