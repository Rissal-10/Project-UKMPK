@extends('layouts.admin')

@section('title', 'Artikel')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <p class="text-gray-600">Mengelola artikel {{ auth()->user()->isEditor() ? 'Anda' : 'sistem' }}</p>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        ➕ Buat Artikel Baru
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Judul</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Kategori</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Penulis</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Tanggal</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($articles as $article)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm">
                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium">
                        {{ Str::limit($article->title, 40) }}
                    </a>
                </td>
                <td class="px-6 py-4 text-sm">{{ $article->category->name }}</td>
                <td class="px-6 py-4 text-sm">{{ $article->user->name }}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-3 py-1 text-xs font-medium rounded-full {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($article->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $article->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4 text-sm space-x-2">
                    <a href="{{ route('admin.articles.edit', $article) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline" data-confirm-delete data-item-type="artikel" data-item-name="{{ $article->title }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada artikel</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $articles->links() }}
</div>
@endsection
