@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex justify-center items-center min-h-screen">
    <div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-600 mb-2">📰 Berita News</h1>
            <p class="text-gray-600">Panel Admin</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <input type="text" id="username" name="username" required autofocus
                       value="{{ old('username') }}"
                       class="w-full px-4 py-2 border @error('username') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:border-blue-500">
                @error('username')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Login
            </button>
        </form>

        <div class="mt-6 p-4 bg-blue-50 rounded-lg text-sm text-gray-600">
            <p class="font-medium mb-2">Demo Credentials:</p>
            <p><strong>Admin:</strong> username: admin | password: admin123</p>
            <p><strong>Editor:</strong> username: editor | password: editor123</p>
        </div>

        <div class="mt-4 text-center">
            <a href="/" class="text-blue-600 hover:text-blue-800 text-sm">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
