<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

use Illuminate\Support\Facades\DB;

// Check if user_id column exists and update existing articles
try {
    $columns = DB::select("SHOW COLUMNS FROM articles LIKE 'user_id'");
    
    if (count($columns) > 0) {
        echo "user_id column exists. Updating existing articles...\n";
        
        // Get admin user ID
        $adminId = DB::table('users')->where('email', 'admin@example.com')->value('id');
        if (!$adminId) {
            $adminId = DB::table('users')->first()->id ?? 1;
        }
        
        // Update articles without user_id
        $updated = DB::table('articles')->whereNull('user_id')->update(['user_id' => $adminId]);
        echo "Updated {$updated} articles with user_id = {$adminId}\n";
        
        // Show current articles status
        $articles = DB::table('articles')->select('id', 'title', 'user_id')->get();
        foreach ($articles as $article) {
            echo "Article {$article->id}: {$article->title} - user_id: {$article->user_id}\n";
        }
    } else {
        echo "user_id column does not exist yet.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

$kernel->terminate($request, $response);
