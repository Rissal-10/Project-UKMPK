@extends('layouts.guest')

@section('title', 'Masuk Admin / Editor')

@section('content')
<div class="w-full max-w-md">
    <div class="border border-neutral-200 bg-white p-8 shadow-lg">
        <div class="mb-8 flex flex-col items-center text-center">
            <x-ukmpk-logo size="lg" class="mb-4" />
            <h1 class="text-sm font-bold uppercase tracking-widest text-ink-900">Masuk Redaksi</h1>
            <p class="mt-2 max-w-xs text-sm text-ink-500">Admin dan editor mengelola artikel, kategori, serta komentar.</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="username" class="mb-1 block text-xs font-bold uppercase tracking-wide text-ink-500">Username</label>
                <input type="text" id="username" name="username" required autofocus value="{{ old('username') }}"
                       class="input-field @error('username') border-brand-500 @enderror">
                @error('username')<p class="mt-1 text-sm text-brand-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-xs font-bold uppercase tracking-wide text-ink-500">Password</label>
                <input type="password" id="password" name="password" required class="input-field">
                @error('password')<p class="mt-1 text-sm text-brand-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary w-full py-3">Masuk</button>
        </form>

        @if(app()->environment('local'))
        <div class="mt-6 border-l-2 border-brand-600 bg-neutral-50 p-4 text-xs text-ink-600">
            <p class="font-bold uppercase tracking-wide text-ink-900">Lingkungan lokal</p>
            <p class="mt-2">Akun demo dari seeder: <strong>admin</strong> / <strong>editor</strong> (lihat <code class="text-xs">DatabaseSeeder</code>).</p>
        </div>
        @endif
    </div>
</div>
@endsection
