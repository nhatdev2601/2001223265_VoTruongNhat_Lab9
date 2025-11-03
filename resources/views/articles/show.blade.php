<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Chi tiết bài viết') }}
            </h2>
            <a href="{{ route('articles.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Về danh sách
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <article>
                        <header class="mb-6">
                            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>
                            <div class="text-sm text-gray-500 border-b border-gray-200 pb-4">
                                <p><strong>Tác giả:</strong> {{ $article->user->name ?? 'Không xác định' }}</p>
                                <p><strong>Ngày tạo:</strong> {{ $article->created_at->format('d/m/Y H:i') }}</p>
                                @if($article->updated_at && $article->updated_at != $article->created_at)
                                    <p><strong>Cập nhật:</strong> {{ $article->updated_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </div>
                        </header>

                        @if($article->image_path)
                            <div class="mb-6">
                                <img src="{{ url('storage/' . $article->image_path) }}" 
                                     alt="Ảnh minh hoạ cho {{ $article->title }}" 
                                     class="max-w-full h-auto rounded-lg shadow-lg"
                                     onerror="this.style.display='none'">
                            </div>
                        @endif

                        <div class="prose prose-lg max-w-none mb-8">
                            {{ $article->body }}
                        </div>

                        <footer class="border-t border-gray-200 pt-6">
                            <div class="flex justify-between items-center">
                                <div class="space-x-4">
                                    @can('update', $article)
                                        <a href="{{ route('articles.edit', $article) }}" 
                                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Sửa bài viết
                                        </a>
                                    @endcan

                                    @can('delete', $article)
                                        <form action="{{ route('articles.destroy', $article) }}" 
                                              method="POST" 
                                              class="inline" 
                                              onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                                Xóa bài viết
                                            </button>
                                        </form>
                                    @endcan
                                </div>

                                @cannot('update', $article)
                                    @auth
                                        <div class="bg-blue-100 border border-blue-300 rounded p-3">
                                            <p class="text-blue-700 text-sm">
                                                <i class="fas fa-info-circle"></i>
                                                Bạn không phải tác giả của bài viết này nên không thể chỉnh sửa.
                                            </p>
                                        </div>
                                    @endauth
                                @endcannot
                            </div>
                        </footer>
                    </article>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
