@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-md mx-auto">
    <h2 class="text-xl font-bold mb-4">Forgot Password?</h2>

    @if (session('status'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label class="block font-medium">Email</label>
            <input type="email" name="email" class="w-full border rounded p-2" required>
            @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Send Reset Link
        </button>
    </form>
</div>
@endsection
