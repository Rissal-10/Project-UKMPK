@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <p class="text-gray-600">Mengelola kategori artikel</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        ➕ Kategori Baru
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Nama</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Slug</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Jumlah Artikel</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($categories as $category)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm font-medium">{{ $category->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $category->slug }}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded">{{ $category->articles_count }}</span>
                </td>
                <td class="px-6 py-4 text-sm space-x-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" data-confirm-delete data-item-type="kategori" data-item-name="{{ $category->name }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center text-gray-500">Tidak ada kategori</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $categories->links() }}
</div>
@endsection
