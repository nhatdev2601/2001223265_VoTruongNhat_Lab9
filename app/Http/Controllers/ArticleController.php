<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Http\Requests\StoreArticleRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $articles = Article::latest()->get();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $this->authorize('create', Article::class);
        return view('articles.create');
    }

    public function store(StoreArticleRequest $request)
    {
        $this->authorize('create', Article::class);
        
        // Dữ liệu hợp lệ đã được validate
        $data = $request->validated();
        
        // Gán user_id cho bài viết mới
        $data['user_id'] = Auth::user()->id;
        
        // Xử lý ảnh (nếu có)
        if ($request->hasFile('image')) {
            // Lưu vào disk 'public' (đường dẫn: storage/app/public/articles/...)
            $path = $request->file('image')->store('articles', 'public');
            $data['image_path'] = $path; // lưu đường dẫn tương đối
            
            // Fix cho Windows: Copy ảnh từ storage sang public (nếu symbolic link không hoạt động)
            $this->syncStorageToPublic($path);
        }
        
        Article::create($data);
        
        return redirect()->route('articles.index')
            ->with('success', 'Tạo bài viết thành công.');
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', compact('article'));
    }

    public function update(StoreArticleRequest $request, Article $article)
    {
        $this->authorize('update', $article);
        
        $data = $request->validated();

        // Debug logs to help trace file upload issues
        logger()->info('Article update called', [
            'article_id' => $article->id,
            'has_file' => $request->hasFile('image'),
            'file_error' => $request->file('image') ? $request->file('image')->getError() : null,
            'files' => array_keys($request->files->all()),
        ]);
        
        // Xử lý ảnh (nếu có)
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            if ($article->image_path) {
                Storage::disk('public')->delete($article->image_path);
                // Xóa cả trong public/storage
                $publicPath = public_path('storage/' . $article->image_path);
                if (file_exists($publicPath)) {
                    unlink($publicPath);
                }
            }
            
            $path = $request->file('image')->store('articles', 'public');
            $data['image_path'] = $path;
            
            // Fix cho Windows: Copy ảnh từ storage sang public (nếu symbolic link không hoạt động)
            $this->syncStorageToPublic($path);
        }
        
        $article->update($data);
        
        return redirect()->route('articles.index')
            ->with('success', 'Cập nhật bài viết thành công.');
    }

    /**
     * Đồng bộ file từ storage/app/public sang public/storage
     * Fix cho Windows khi symbolic link không hoạt động
     */
    private function syncStorageToPublic($path)
    {
        $sourcePath = storage_path('app/public/' . $path);
        $publicPath = public_path('storage/' . $path);
        
        // Tạo thư mục nếu chưa có
        $publicDir = dirname($publicPath);
        if (!is_dir($publicDir)) {
            mkdir($publicDir, 0755, true);
        }
        
        // Copy file
        if (file_exists($sourcePath)) {
            copy($sourcePath, $publicPath);
        }
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        
        // Xóa ảnh nếu có
        if ($article->image_path) {
            Storage::disk('public')->delete($article->image_path);
        }
        
        $article->delete();
        
        return redirect()->route('articles.index')
            ->with('success', 'Xóa bài viết thành công.');
    }

    public function adminIndex()
    {
        $articles = Article::latest()->get();
        return view('admin.articles.index', compact('articles'));
    }
}
