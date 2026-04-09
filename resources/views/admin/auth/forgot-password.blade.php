<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow" style="max-width: 420px; width:100%;">
        <div class="card-body">
            <h4 class="text-center mb-3">Forgot Password</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.forgot.password.email') }}">
                @csrf

                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Enter admin email"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Send Reset Link
                </button>

                <div class="text-center mt-3">
                    <a href="{{ route('admin.login') }}">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
