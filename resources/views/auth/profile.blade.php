<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Edit Profile • MyApp</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">


  <div class="container py-5" style="max-width: 600px;">
    <div class="card shadow p-4">
      <h2 class="mb-4">Edit Profile</h2>

      @if (session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        <div class="mb-3">
          <label>Name</label>
          <input type="text" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
        </div>

        <div class="mb-3">
          <label>New Password (leave blank to keep current)</label>
          <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
          <label>Confirm New Password</label>
          <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button class="btn btn-primary w-100">Save Changes</button>
      </form>

      <!-- button to home -->
      <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary mt-5">Back to Dashboard</a>

    </div>
  </div>

</body>

</html>