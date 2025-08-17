<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Login • MyApp</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
  <div class="container" style="max-width: 430px;">
    <div class="card shadow p-4">
      <h2 class="text-center mb-4">Login</h2>

      @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <!-- remember me -->
        <div class="mb-3 form-check">
          <input type="checkbox" name="remember" class="form-check-input" id="remember">
          <label class="form-check-label" for="remember">Remember me</label>
        </div>

        <button class="btn btn-primary w-100">Login</button>
      </form>

      <!-- forget password -->
      <p class="text-center text-muted mt-3">
        <a href="{{ route('password.request') }}">Forgot your password?</a>
      </p>

      <p class="text-center text-muted mt-3">
        Don't have an account? <a href="{{ route('register') }}">Register</a>
      </p>
    </div>
  </div>
</body>

</html>