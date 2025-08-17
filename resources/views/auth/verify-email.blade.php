@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-gray-800">Verify Your Email</h1>
            <p class="mt-2 text-gray-600">
                Thanks for signing up! Before getting started, please verify your email
                address by clicking the link we just sent to you. If you didn’t receive the email,
                you can request another one below.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                A new verification link has been sent to your email address.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <button type="submit" 
                class="w-full px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                Resend Verification Email
            </button>
        </form>

        <div class="mt-6 text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 underline">
                    Logout
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
