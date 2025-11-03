@extends('layouts.app')

@section('title', 'Tạo bài viết mới')

@section('content')
<h2>Tạo bài viết mới</h2>

<form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="form-group">
        <label for="title">Tiêu đề</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Nhập tiêu đề bài viết">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="body">Nội dung</label>
        <textarea id="body" name="body" rows="6" placeholder="Nhập nội dung bài viết (tối thiểu 10 ký tự)">{{ old('body') }}</textarea>
        @error('body')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="image">Ảnh minh hoạ (tùy chọn)</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png">
        <small style="color: #666; display: block; margin-top: 5px;">
            Chấp nhận file: jpg, jpeg, png. Kích thước tối đa: 2MB
        </small>
        @error('image')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <button type="submit">Lưu</button>
        <a href="{{ route('articles.index') }}" style="text-decoration: none;">
            <button type="button" class="btn-secondary">Hủy</button>
        </a>
    </div>
</form>
@endsection
