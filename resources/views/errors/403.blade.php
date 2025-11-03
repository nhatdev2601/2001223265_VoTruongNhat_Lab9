@extends('layouts.app')

@section('title', 'Truy cập bị từ chối')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg p-6 text-center">
        <div class="text-6xl text-red-500 mb-4">🚫</div>
        <h1 class="text-3xl font-bold text-red-600 mb-4">403</h1>
        <h2 class="text-xl font-semibold mb-4">Truy cập bị từ chối</h2>
        <p class="text-gray-600 mb-6">{{ $exception->getMessage() ?: 'Bạn không có quyền truy cập trang này.' }}</p>
        
        <div class="space-y-2">
            <a href="{{ route('login') }}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Đăng nhập lại
            </a>
            <br>
            <a href="{{ url('/') }}" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Về trang chủ
            </a>
        </div>
        
        @auth
        <div class="mt-4 text-sm text-gray-500">
            <p>Đăng nhập với: {{ auth()->user()->email }}</p>
            <p>Quyền admin: {{ auth()->user()->is_admin ? 'Có' : 'Không' }}</p>
        </div>
        @endauth
    </div>
</div>
@endsection
