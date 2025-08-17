<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard • MyApp</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
      <span class="navbar-brand mb-0 h1">MyApp</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button>
      </form>

      <a href="{{ route('profile') }}" class="btn btn-outline-primary btn-sm">Edit Profile</a>

    </div>
  </nav>

  <div class="container py-5">
    <div class="p-5 bg-white shadow-sm rounded">
      <h1 class="h3 mb-3">Welcome, {{ auth()->user()->name }} 🎉</h1>
      <p class="text-muted mb-0">You’re signed in.</p>
    </div>
  </div>
</body>
</html>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>