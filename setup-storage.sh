#!/bin/bash
echo "Setting up storage link..."

# Remove existing storage link
rm -rf public/storage

# Create symbolic link
php artisan storage:link

echo "Storage setup completed!"
