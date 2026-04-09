<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Admin Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow" style="max-width: 450px; width:100%;">
        <div class="card-body">
            <h4 class="text-center mb-3">Reset Password</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.reset.password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter new password"
                           required>
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Confirm password"
                           required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Reset Password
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
