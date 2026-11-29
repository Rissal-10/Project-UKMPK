@extends('layouts.admin')

@section('title', 'Moderasi Komentar')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Nama</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Komentar</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Artikel</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($comments as $comment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium">{{ $comment->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $comment->email }}</td>
                    <td class="px-6 py-4 text-sm">{{ Str::limit($comment->body, 40) }}</td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('articles.show', $comment->article->slug) }}" target="_blank"
                           class="text-blue-600 hover:text-blue-800">
                            {{ Str::limit($comment->article->title, 20) }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $comment->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $comment->is_approved ? 'Disetujui' : 'Pending' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex gap-2">
                            @if($comment->is_approved)
                                <form action="{{ route('admin.comments.reject', $comment) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-orange-600 hover:text-orange-800 text-xs" title="Tolak">Tolak</button>
                                </form>
                            @else
                                <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800 text-xs" title="Setujui">Setujui</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline" data-confirm-delete data-item-type="komentar" data-item-name="{{ Str::limit($comment->body, 80) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs" title="Hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada komentar</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $comments->links() }}
</div>
@endsection
