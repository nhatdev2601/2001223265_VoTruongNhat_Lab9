<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article - Debug</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 100px; resize: vertical; }
        button { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #005a87; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
        .error { color: red; margin-top: 5px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Chỉnh sửa bài viết - DEBUG VERSION</h1>
        
        <div class="success">
            ✅ Trang edit đang hoạt động! Bạn đã đăng nhập thành công.
        </div>
        
        <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <h3>Debug Info:</h3>
            <p><strong>Article ID:</strong> {{ $article->id }}</p>
            <p><strong>Article Title:</strong> {{ $article->title }}</p>
            <p><strong>User:</strong> {{ auth()->user()->name ?? 'Unknown' }}</p>
            <p><strong>User ID:</strong> {{ auth()->user()->id ?? 'Unknown' }}</p>
            <p><strong>Is Admin:</strong> {{ (auth()->user()->is_admin ?? false) ? 'YES' : 'NO' }}</p>
        </div>

        @if($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title">Tiêu đề</label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="{{ old('title', $article->title) }}" 
                       placeholder="Nhập tiêu đề bài viết">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="body">Nội dung</label>
                <textarea id="body" 
                         name="body" 
                         placeholder="Nhập nội dung bài viết (tối thiểu 10 ký tự)">{{ old('body', $article->body) }}</textarea>
                @error('body')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Ảnh minh hoạ (tùy chọn)</label>
                
                @if($article->image_path)
                    <div style="margin-bottom: 10px;">
                        <p style="font-size: 14px; color: #666;">Ảnh hiện tại:</p>
                        <img src="{{ asset('storage/' . $article->image_path) }}" 
                             alt="Ảnh hiện tại" 
                             style="width: 120px; height: 80px; object-fit: cover; border-radius: 4px;">
                    </div>
                @endif
                
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept=".jpg,.jpeg,.png">
                <div style="font-size: 12px; color: #666; margin-top: 5px;">
                    Chấp nhận file JPG, JPEG, PNG. Kích thước tối đa: 2MB. Để trống nếu không muốn thay đổi.
                </div>
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 30px;">
                <button type="submit">Cập nhật bài viết</button>
                <a href="{{ route('articles.index') }}" style="text-decoration: none;">
                    <button type="button" class="btn-secondary" style="margin-left: 10px;">Hủy</button>
                </a>
            </div>
        </form>
    </div>
</body>
</html>
