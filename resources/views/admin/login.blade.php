<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | Reckon Computers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    body {
      background: linear-gradient(135deg, #212529, #343a40, #f97316);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      border: none;
      border-radius: 1rem;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      animation: fadeInUp 0.8s ease;
    }

    .login-header {
      background: #212529;
      color: #fff;
      text-align: center;
      padding: 1.5rem 0;
    }

    .login-header h4 {
      font-weight: bold;
      letter-spacing: 1px;
    }

    .login-body {
      padding: 2rem;
    }

    .btn-primary {
      background: #f97316;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: #d65f0e;
      transform: translateY(-2px);
    }

    .form-control:focus {
      border-color: #f97316;
      box-shadow: 0 0 0 0.2rem rgba(249,115,22,0.25);
    }

    .footer-text {
      margin-top: 1.5rem;
      font-size: 0.9rem;
      color: #6c757d;
      text-align: center;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>

  <div class="login-card">
    <div class="login-header">
      <h4><i class="bi bi-shield-lock-fill me-2"></i>Admin Login</h4>
    </div>
    <div class="login-body">
      @if($errors->any())
        <div class="alert alert-danger text-center mb-3">
          <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('admin.doLogin') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label fw-semibold">Email Address</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-envelope-fill"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Password</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="remember">
            <label class="form-check-label small text-muted" for="remember">Remember me</label>
          </div>
          <a href="{{ route('admin.forgot.password') }}" class="small text-decoration-none text-muted">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
          <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
      </form>

      <p class="footer-text">
        © 2025 <span class="text-dark fw-semibold">Reckon Computers</span>. All Rights Reserved.
      </p>
    </div>
  </div>

</body>
</html>
