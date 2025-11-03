<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

echo "=== DANH SÁCH USERS ===\n";
$users = App\Models\User::all(['id', 'name', 'email', 'is_admin']);
foreach($users as $user) {
    echo "ID: {$user->id} - Name: {$user->name} - Email: {$user->email} - Admin: " . ($user->is_admin ? 'Yes' : 'No') . "\n";
}

// Set user có email admin thành admin
$adminUser = App\Models\User::where('email', 'like', '%admin%')->first();
if($adminUser && !$adminUser->is_admin) {
    $adminUser->is_admin = true;
    $adminUser->save();
    echo "\n✅ Đã set user '{$adminUser->name}' ({$adminUser->email}) thành admin!\n";
} else if($adminUser) {
    echo "\n✅ User '{$adminUser->name}' đã là admin rồi!\n";
}
