<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Danh sách bài viết') }}
            </h2>
            @auth
                <a href="{{ route('articles.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Tạo bài viết mới
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($articles->count() > 0)
                        <div class="space-y-6">
                            @foreach($articles as $article)
                                <div class="border-b border-gray-200 pb-6 last:border-b-0">
                                    <div class="flex gap-4">
                        @if($article->image_path)
                            <div class="flex-shrink-0">
                                <img src="{{ url('storage/' . $article->image_path) }}" 
                                     alt="Ảnh minh hoạ cho {{ $article->title }}" 
                                     class="w-32 h-20 object-cover rounded-lg"
                                     onerror="this.style.display='none'">
                            </div>
                        @endif                                        <div class="flex-1">
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                                <a href="{{ route('articles.show', $article) }}" class="hover:text-blue-600">
                                                    {{ $article->title }}
                                                </a>
                                            </h3>
                                            <p class="text-gray-600 mb-3">{{ Str::limit($article->body, 150) }}</p>
                                            <p class="text-sm text-gray-500">
                                                Tác giả: {{ $article->user->name ?? 'Không xác định' }} | 
                                                Tạo lúc: {{ $article->created_at->format('d/m/Y H:i') }}
                                            </p>
                                            
                                            <div class="mt-3 space-x-2">
                                                <a href="{{ route('articles.show', $article) }}" 
                                                   class="text-gray-600 hover:text-gray-800 text-sm">Xem chi tiết</a>
                                                
                                                @can('update', $article)
                                                    <a href="{{ route('articles.edit', $article) }}" 
                                                       class="text-blue-600 hover:text-blue-800 text-sm">Sửa</a>
                                                @endcan
                                                
                                                @can('delete', $article)
                                                    <form action="{{ route('articles.destroy', $article) }}" 
                                                          method="POST" 
                                                          class="inline" 
                                                          onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                                            Xóa
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">Chưa có bài viết nào.</p>
                            @auth
                                <a href="{{ route('articles.create') }}" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Tạo bài viết đầu tiên
                                </a>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Đăng nhập để tạo bài viết
                                </a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
