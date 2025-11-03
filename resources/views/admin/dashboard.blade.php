<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trang Quản Trị Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-green-600 mb-4">🎉 Chào mừng Admin!</h3>
                        <p class="text-gray-600">Đây là trang dành riêng cho Admin. Chỉ user có <code class="bg-gray-100 px-2 py-1 rounded">is_admin = true</code> mới có thể truy cập.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Thống kê -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h4 class="font-semibold text-blue-800 mb-2">📊 Thống kê hệ thống</h4>
                            <div class="space-y-2 text-sm">
                                <p>Tổng số bài viết: <span class="font-medium">{{ \App\Models\Article::count() }}</span></p>
                                <p>Tổng số người dùng: <span class="font-medium">{{ \App\Models\User::count() }}</span></p>
                                <p>Admin users: <span class="font-medium">{{ \App\Models\User::where('is_admin', true)->count() }}</span></p>
                            </div>
                        </div>

                        <!-- Quản lý bài viết -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <h4 class="font-semibold text-green-800 mb-2">📝 Quản lý bài viết</h4>
                            <div class="space-y-2">
                                <a href="{{ route('admin.articles.index') }}" 
                                   class="block bg-green-600 text-white text-center py-2 px-4 rounded hover:bg-green-700 transition">
                                    Xem tất cả bài viết
                                </a>
                                <a href="{{ route('articles.create') }}" 
                                   class="block bg-blue-600 text-white text-center py-2 px-4 rounded hover:bg-blue-700 transition">
                                    Tạo bài viết mới
                                </a>
                            </div>
                        </div>

                        <!-- Test Middleware -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-semibold text-yellow-800 mb-2">🔒 Test Middleware</h4>
                            <p class="text-sm text-gray-600 mb-3">Trang này sử dụng middleware <code class="bg-gray-100 px-1 rounded">CheckAdmin</code></p>
                            <div class="text-sm">
                                <p><strong>User hiện tại:</strong> {{ auth()->user()->name }}</p>
                                <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                                <p><strong>Is Admin:</strong> 
                                    <span class="font-medium {{ (auth()->user()->is_admin ?? false) ? 'text-green-600' : 'text-red-600' }}">
                                        {{ (auth()->user()->is_admin ?? false) ? 'Yes ✅' : 'No ❌' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800 mb-2">ℹ️ Hướng dẫn test:</h4>
                        <ul class="text-sm text-gray-600 space-y-1 list-disc list-inside">
                            <li>Trang này chỉ admin mới vào được (middleware CheckAdmin)</li>
                            <li>User thường sẽ bị redirect về trang chủ với thông báo lỗi</li>
                            <li>Link "Quản trị" chỉ hiện khi user có is_admin = true</li>
                            <li>Admin có thể xem/quản lý tất cả bài viết của mọi user</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
