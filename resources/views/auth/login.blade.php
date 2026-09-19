@extends('layout')

@section('title', 'Login - MarketNest')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            @if($errors->has('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    {{ $errors->first('error') }}
                </div>
            @endif

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 mb-4">Login</button>
        </form>

        <p class="text-center text-gray-600">
            Don't have an account? <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Register</a>
        </p>

        <div class="mt-6 pt-6 border-t border-gray-200">
            <p class="text-center text-gray-600 mb-3">Demo Credentials:</p>
            <p class="text-center text-sm text-gray-600"><strong>Email:</strong> demo@marketnest.test</p>
            <p class="text-center text-sm text-gray-600"><strong>Password:</strong> password</p>
        </div>
    </div>
</div>
@endsection
