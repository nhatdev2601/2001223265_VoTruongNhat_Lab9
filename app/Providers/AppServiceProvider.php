<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Đảm bảo thư mục storage được tạo khi khởi động ứng dụng
        $this->ensureStorageLinked();
    }
    
    /**
     * Ensure storage is properly linked
     */
    private function ensureStorageLinked(): void
    {
        $publicStorage = public_path('storage');
        $storagePublic = storage_path('app/public');
        
        if (!file_exists($publicStorage) && is_dir($storagePublic)) {
            // Thử tạo symbolic link trước
            if (function_exists('symlink') && @symlink($storagePublic, $publicStorage)) {
                return;
            }
            
            // Nếu không tạo được symlink, copy thư mục
            $this->copyDirectory($storagePublic, $publicStorage);
        }
    }
    
    /**
     * Copy directory recursively
     */
    private function copyDirectory($source, $destination): void
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        $dir = opendir($source);
        while (($file = readdir($dir)) !== false) {
            if ($file != '.' && $file != '..') {
                $srcFile = $source . DIRECTORY_SEPARATOR . $file;
                $destFile = $destination . DIRECTORY_SEPARATOR . $file;
                
                if (is_dir($srcFile)) {
                    $this->copyDirectory($srcFile, $destFile);
                } else {
                    copy($srcFile, $destFile);
                }
            }
        }
        closedir($dir);
    }
}
