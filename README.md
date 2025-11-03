# 🚀 Laravel Validation & Authentication Lab

Dự án Laravel thực hành 5 bài tập về **Validation**, **Authentication** và **Authorization** từ cơ bản đến nâng cao.

## 📋 Tổng quan bài tập

| Bài tập | Chức năng chính               | Công nghệ                            |
| ------- | ----------------------------- | ------------------------------------ |
| **BT1** | Form Request Validation       | StoreArticleRequest, Custom Messages |
| **BT2** | Custom Rules & File Upload    | NoForbiddenWords Rule, File Storage  |
| **BT3** | Middleware & Admin            | CheckAdmin Middleware, Rate Limiting |
| **BT4** | Laravel Breeze Authentication | Login/Register UI, Auth Routes       |
| **BT5** | Authorization với Policy      | ArticlePolicy, Ownership Check       |

---

## ⚡ Khởi động nhanh

### 1. Cài đặt & Chạy

```bash
# Cài đặt dependencies
composer install
npm install && npm run build

# Cấu hình
cp .env.example .env
php artisan key:generate

# Database & Migration
php artisan migrate
php artisan db:seed

# Setup storage (chọn 1 trong 2 cách)
# Cách 1: Trên Linux/Mac
php artisan storage:link

# Cách 2: Trên Windows (nếu lỗi symbolic link)
# Chạy file setup-storage.bat hoặc copy thủ công:
# xcopy "storage\app\public" "public\storage" /E /I /Y

# Khởi động server
php artisan serve
```

### 2. Truy cập ứng dụng

-   **Trang chủ**: `http://127.0.0.1:8000`
-   **Đăng ký**: `http://127.0.0.1:8000/register`
-   **Đăng nhập**: `http://127.0.0.1:8000/login`

### 3. Tài khoản test có sẵn

```
👤 Admin User
Email: admin@example.com
Password: password
Quyền: Admin (is_admin = true)

👤 Regular User
Email: user@example.com
Password: password
Quyền: User thường (is_admin = false)

👤 Demo User
Email: demo@huit.edu.vn
Password: password123
Quyền: User thường
```

> **💡 Lưu ý phân quyền:**
>
> -   **Admin** khi đăng nhập sẽ thấy thêm menu **"Quản trị"** (`/admin/articles`)
> -   **User thường** chỉ thấy menu cơ bản, không có quyền truy cập admin area
> -   Đây là minh chứng cho **Middleware CheckAdmin** hoạt động đúng (BT3)

### 4. Kiểm tra các tính năng

```bash
# Test throttle API (60 requests/phút)
curl http://127.0.0.1:8000/api/public-info

# Xem logs
tail -f storage/logs/laravel.log

# Reset database khi cần
php artisan migrate:fresh --seed
```

---

## 📝 BT1: Form Request Validation

### 🎯 Mục tiêu

Tạo validation chuyên nghiệp cho form tạo/sửa bài viết

### ✨ Tính năng

-   ✅ **Title validation**: required, max:255, unique
-   ✅ **Body validation**: required, min:10
-   ✅ **Custom error messages** tiếng Việt
-   ✅ **Field attributes** localization

### 🧪 Test case

1. **Truy cập**: `/articles/create`
2. **Test trường hợp**:
    - Submit form trống → Xem error messages
    - Title > 255 ký tự → Validation message
    - Body < 10 ký tự → Validation message
    - Title trùng lặp → Unique validation

### 📂 Files quan trọng

```
app/Http/Requests/StoreArticleRequest.php   # Form Request chính
app/Http/Controllers/ArticleController.php  # Controller sử dụng Request
resources/views/articles/create.blade.php   # Form view
```

---

## 📝 BT2: Custom Rules & File Upload

### 🎯 Mục tiêu

Tạo Custom Rule và xử lý file upload an toàn

### ✨ Tính năng

-   ✅ **Custom Rule**: `NoForbiddenWords` (chặn: spam, hack, virus)
-   ✅ **File validation**: image, mimes:jpg,jpeg,png, max:2MB
-   ✅ **Storage**: Lưu vào `storage/app/public/articles/`
-   ✅ **Display**: Hiển thị ảnh trong article view

### 🧪 Test case

1. **Custom Rule Test**:

    - Nhập title chứa từ cấm: "test", "spam", "xxx", "bad", "fake", "phishing"
    - Submit → Xem custom error message

2. **File Upload Test**:

    - Upload file .txt/.pdf → Validation error
    - Upload ảnh > 2MB → Size validation
    - Upload ảnh hợp lệ → Lưu thành công + hiển thị

3. **Storage Test**:
    - Windows: File tự động sync từ `storage/app/public` → `public/storage`
    - Linux/Mac: Symbolic link hoạt động bình thường

### 📂 Files quan trọng

```
app/Rules/NoForbiddenWords.php              # Custom Rule
app/Http/Requests/StoreArticleRequest.php   # Sử dụng Custom Rule
storage/app/public/articles/                # Thư mục lưu ảnh
```

---

## 📝 BT3: Middleware & Admin System

### 🎯 Mục tiêu

Tạo hệ thống phân quyền và bảo mật với Middleware

### ✨ Tính năng

-   ✅ **CheckAdmin Middleware**: Kiểm tra quyền admin
-   ✅ **Admin Routes**: Protected với middleware `auth` + `admin`
-   ✅ **Rate Limiting**: API throttling, login protection
-   ✅ **Admin Area**: Quản lý riêng biệt cho admin

### 🧪 Test case

1. **Authentication Test**:

    - Truy cập `/articles/create` (chưa login) → Redirect login
    - Login user thường → Không thấy menu "Quản trị"

2. **Admin Middleware Test**:
    - Login admin → Thấy menu "Quản trị"
    - Truy cập `/admin/articles` → Admin area
    - Login user thường, truy cập admin URL → Access denied

### 📂 Files quan trọng

```
app/Http/Middleware/CheckAdmin.php          # Admin Middleware
routes/web.php                             # Admin routes group
resources/views/layouts/navigation.blade.php # Admin menu
```

---

3. **Rate Limiting Test:**
    - Truy cập: `http://127.0.0.1:8000/api/public-info`
    - Refresh nhanh >60 lần/phút → Xem throttle response 429
    - Test script:
    ```bash
    for i in {1..65}; do curl http://127.0.0.1:8000/api/public-info; echo; done
    ```

### Files liên quan

-   `app/Http/Middleware/CheckAdmin.php`
-   `bootstrap/app.php` (middleware registration)
-   `routes/web.php` (protected routes)
-   `database/seeders/DemoUserSeeder.php`

---

## 📝 Bài tập 4: Laravel Breeze Integration & Route Protection

### Mục tiêu

Tích hợp Laravel Breeze và bảo vệ routes với authentication.

### Features

-   ✅ Laravel Breeze authentication scaffolding
-   ✅ Login/Register/Dashboard pages
-   ✅ Protected routes với middleware `auth`
-   ✅ User profile management
-   ✅ Responsive UI với Tailwind CSS

### Tài khoản test

```
## 📝 BT4: Laravel Breeze Authentication

### 🎯 Mục tiêu
Tích hợp hệ thống authentication hoàn chỉnh với Laravel Breeze

### ✨ Tính năng
- ✅ **Complete Auth System**: Login, Register, Password Reset
- ✅ **Responsive UI**: Tailwind CSS, Mobile-friendly
- ✅ **Session Management**: Remember me, logout all devices
- ✅ **Protected Routes**: Middleware auth integration
- ✅ **User Dashboard**: Post-login landing page

### 🧪 Test case
1. **Registration Flow**:
   - Truy cập `/register` → Tạo tài khoản mới
   - Validation form fields → Error handling

2. **Login/Logout Flow**:
   - Truy cập `/login` → Đăng nhập
   - Visit `/dashboard` → Welcome screen
   - Test "Remember me" → Session persistence
   - Logout → Clear session

3. **Route Protection**:
   - Access `/articles/create` (not logged in) → Redirect login
   - Login → Access granted

4. **UI/UX Test**:
   - Navigation responsive → Mobile/desktop
   - User dropdown menu → Profile/logout options

### 📂 Files quan trọng
```

resources/views/auth/ # Auth forms (login, register)
resources/views/layouts/app.blade.php # Main layout with navigation
resources/views/dashboard.blade.php # User dashboard
routes/auth.php # Breeze auth routes

```

---

## 📝 BT5: Authorization với Policy

### 🎯 Mục tiêu
Triển khai authorization: **"Chỉ tác giả được sửa/xóa bài viết"**

### ✨ Tính năng
- ✅ **ArticlePolicy**: viewAny, view, create, update, delete methods
- ✅ **Ownership Check**: `$article->user_id === $user->id`
- ✅ **Controller Authorization**: `$this->authorize()`
- ✅ **Route Protection**: middleware `can:`
- ✅ **Blade Directives**: `@can/@cannot` for UI control
- ✅ **Database**: `user_id` foreign key trong articles table

### 🧪 Test case
1. **Ownership Test**:
   - Login user A → Tạo bài viết → User A thấy nút Edit/Delete
   - Login user B → Xem bài viết của A → Không thấy nút Edit/Delete

2. **Policy Enforcement**:
   - User B truy cập trực tiếp `/articles/{id}/edit` (bài viết của A)
   - Kết quả: 403 Forbidden hoặc redirect + error message

3. **Admin Override** (optional):
   - Admin có thể edit/delete tất cả bài viết
   - Test với admin account

4. **UI Consistency**:
   - Nút Edit/Delete chỉ hiện với owner
   - Navigation menu theo đúng permissions

### 📂 Files quan trọng
```

app/Policies/ArticlePolicy.php # Policy logic
app/Http/Controllers/ArticleController.php # authorize() calls  
database/migrations/\*\_add_user_id_to_articles_table.php
resources/views/articles/ # @can/@cannot directives

````

---

## 🗄️ Database Schema

### Tables
```sql
-- Users table (Laravel Breeze default)
users: id, name, email, password, is_admin, created_at, updated_at

-- Articles table
articles: id, title, body, image, user_id, created_at, updated_at

-- Relationships
articles.user_id → users.id (foreign key)
````

### Sample Data

```
👤 Admin User (ID: 1)
├── Email: admin@example.com
├── Password: password
├── is_admin: true
└── Articles: Own articles 8, 9

👤 Regular User (ID: 2)
├── Email: user@example.com
├── Password: password
├── is_admin: false
└── Articles: Own other articles
```

---

---

## 🔧 **Technical Implementation Summary**

### 🏗️ **Architecture Overview**

```
┌─ Form Request Validation (BT1)
├─ Custom Rules + File Upload (BT2)
├─ Middleware + Admin System (BT3)
├─ Laravel Breeze Auth (BT4)
└─ Policy Authorization (BT5)
```

### 📊 **Features Matrix**

| Feature            | Implementation              | Status      |
| ------------------ | --------------------------- | ----------- |
| **Validation**     | StoreArticleRequest         | ✅ Complete |
| **Custom Rules**   | NoForbiddenWords            | ✅ Complete |
| **File Upload**    | Storage + Sync              | ✅ Complete |
| **Admin System**   | CheckAdmin Middleware       | ✅ Complete |
| **Rate Limiting**  | Throttle API                | ✅ Complete |
| **Authentication** | Laravel Breeze              | ✅ Complete |
| **Authorization**  | ArticlePolicy               | ✅ Complete |
| **UI/UX**          | Responsive Blade + Tailwind | ✅ Complete |

### 🛡️ **Security Features**

-   ✅ CSRF Protection (forms)
-   ✅ SQL Injection Protection (Eloquent ORM)
-   ✅ File Upload Validation
-   ✅ Rate Limiting (DoS protection)
-   ✅ Authorization Policies
-   ✅ Input Sanitization

---

## 🧪 Testing Scenarios

### Complete Workflow Test

1. **Register** new account → Login
2. **Create article** with image → Validate form + file upload
3. **Try forbidden words** → Custom rule validation
4. **Edit own article** → Success
5. **Try edit other's article** → Policy denied
6. **Login as admin** → Can manage all articles
7. **Logout** → Access restricted areas → Redirect login

### Expected Results

```
✅ Form validation working (BT1)
✅ Custom rules + file upload working (BT2)
✅ Admin middleware + throttle working (BT3)
✅ Authentication UI working (BT4)
✅ Policy authorization working (BT5)
```

---

## 🚀 **Production Readiness Checklist**

### Environment Setup

-   [ ] Set `APP_ENV=production` in `.env`
-   [ ] Set `APP_DEBUG=false` in `.env`
-   [ ] Configure proper database (MySQL/PostgreSQL)
-   [ ] Set up Redis for cache/sessions
-   [ ] Configure email driver (SMTP/SES)
-   [ ] Set up file storage (S3/CDN)

### Security Hardening

-   [ ] Enable HTTPS/SSL
-   [ ] Configure CSP headers
-   [ ] Set up rate limiting
-   [ ] Enable query logging
-   [ ] Configure backup strategy

### Performance Optimization

-   [ ] Enable OPcache
-   [ ] Set up application cache
-   [ ] Configure CDN for assets
-   [ ] Optimize database queries
-   [ ] Enable Gzip compression

---

```

### Test bài tập 4

1. **Test Registration:**

    - Truy cập: `http://127.0.0.1:8000/register`
    - Tạo tài khoản mới

2. **Test Login/Logout:**

    - Truy cập: `http://127.0.0.1:8000/login`
    - Login với tài khoản admin hoặc user
    - Kiểm tra dashboard: `http://127.0.0.1:8000/dashboard`

3. **Test Protected Routes:**

    - Login và truy cập: `http://127.0.0.1:8000/articles/create`
    - Logout và truy cập cùng URL → Redirect về login

4. **Test Admin Features:**

    - Login với admin account
    - Truy cập: `http://127.0.0.1:8000/articles/8/edit`
    - Test upload ảnh và update bài viết

5. **Test UI Navigation:**
    - Kiểm tra navigation bar
    - Test responsive design
    - Kiểm tra user dropdown menu

### Files liên quan

-   `resources/views/layouts/app.blade.php`
-   `resources/views/auth/` (login, register views)
-   `resources/views/dashboard.blade.php`
-   `routes/auth.php` (Breeze auth routes)

---

## � Bài tập 5: Authorization bằng Policy - "Chỉ tác giả được sửa/xóa"

### Mục tiêu

Thực hiện ràng buộc "chỉ tác giả (owner) được update/delete bài viết" bằng Laravel Policy.

### Features

-   ✅ Policy `ArticlePolicy` với các phương thức: viewAny, view, create, update, delete
-   ✅ Ownership check: `$article->user_id === $user->id`
-   ✅ Ràng buộc quyền ở Controller với `$this->authorize()`
-   ✅ Ràng buộc quyền ở Route với middleware `can:`
-   ✅ Ràng buộc quyền ở Blade với `@can/@cannot`
-   ✅ Cột `user_id` trong bảng articles (foreign key tới users)
-   ✅ Gán `user_id = auth()->user()->id` khi tạo bài viết

### Tài khoản test

```

Admin (tác giả bài viết 8, 9):
Email: admin@example.com
Password: password
user_id: 2

Demo User:
Email: demo@huit.edu.vn
Password: password123
user_id: 3

````

### Test bài tập 5

1. **Test Ownership Authorization:**

    - Login admin → Thấy nút Sửa/Xóa cho bài viết 8, 9
    - Login demo user → Không thấy nút Sửa/Xóa cho bài viết 8, 9
    - Thông báo "Bạn không phải tác giả..." xuất hiện đúng

2. **Test Direct Access:**

    - Login demo user, truy cập: `http://127.0.0.1:8000/articles/8/edit`
    - Kết quả: 403 Forbidden

3. **Test Author Functions:**

    - Login admin, tạo bài viết mới → Chỉ admin thấy nút Sửa/Xóa cho bài đó
    - Login demo user, tạo bài viết mới → Chỉ demo user thấy nút Sửa/Xóa cho bài đó

4. **Test View Authorization:**
    - Ai cũng có thể xem danh sách và chi tiết bài viết (public)
    - Chỉ đăng nhập mới tạo được bài viết
    - Chỉ tác giả mới sửa/xóa được bài viết của mình

### Files liên quan

-   `app/Policies/ArticlePolicy.php` (Policy logic)
-   `app/Models/Article.php` (relation user(), fillable user_id)
-   `app/Http/Controllers/ArticleController.php` (authorize checks)
-   `database/migrations/*_add_user_id_to_articles_table.php`
-   `routes/web.php` (middleware can:)
-   `resources/views/articles/` (@can/@cannot directives)

---

## �🔧 Debug & Troubleshooting

### Debug Authentication Status

Truy cập: `http://127.0.0.1:8000/check-auth` để xem trạng thái đăng nhập hiện tại.

### Kiểm tra Routes

```bash
php artisan route:list
php artisan route:list --name=articles
````

### Logs

```bash
# Xem Laravel logs
tail -f storage/logs/laravel.log

# Clear logs
echo "" > storage/logs/laravel.log
```

### Database

```bash
# Reset database
php artisan migrate:fresh --seed

# Tinker console
php artisan tinker
```

---

## 📁 Cấu trúc Project

```

```

app/
├── Http/
│ ├── Controllers/
│ │ └── ArticleController.php
│ ├── Middleware/
│ │ └── CheckAdmin.php
│ └── Requests/
│ └── StoreArticleRequest.php
├── Models/
│ ├── Article.php
│ └── User.php
├── Policies/
│ └── ArticlePolicy.php
└── Rules/
└── NoForbiddenWords.php

database/
├── migrations/
├── seeders/
│ └── DemoUserSeeder.php
└── database.sqlite

resources/views/
├── articles/
│ ├── index.blade.php
│ ├── create.blade.php
│ ├── edit.blade.php
│ └── show.blade.php
├── auth/ (Breeze views)
└── layouts/ (Breeze layouts)

storage/app/public/articles/ (uploaded images)

```

---

## ✅ Checklist hoàn thành

- [x] **BT1**: Form Request Validation
- [x] **BT2**: Custom Rules & File Upload
- [x] **BT3**: Middleware & Authentication
- [x] **BT4**: Laravel Breeze Integration
- [x] **BT5**: Authorization bằng Policy

Tất cả bài tập đã được implement và test thành công! 🎉
```

## 🛠️ Tech Stack & Architecture

### Framework & Tools

```
🚀 Laravel 12.36.1 (PHP 8.2.12)
🎨 Laravel Breeze (Authentication)
💨 Tailwind CSS (Styling)
🗄️ SQLite Database
📁 File Storage (Local Driver)
🔧 Vite (Asset Building)
```

### Key Components

```
📝 Form Requests      → StoreArticleRequest
🛡️ Custom Rules       → NoForbiddenWords
🚪 Middleware         → CheckAdmin
🔐 Policies          → ArticlePolicy
🎨 Blade Components   → Breeze UI Kit
📁 File Storage      → Local Public Disk
```

---

## 📚 Learning Outcomes

Sau khi hoàn thành 5 bài tập, bạn sẽ nắm vững:

### 🎯 Validation Mastery

-   ✅ Form Request validation pattern
-   ✅ Custom Rule development
-   ✅ File upload validation & security
-   ✅ Error message localization

### 🔐 Security & Authorization

-   ✅ Middleware for route protection
-   ✅ Policy-based authorization
-   ✅ Ownership-based permissions
-   ✅ Role-based access control

### 🎨 Modern Laravel Development

-   ✅ Laravel Breeze integration
-   ✅ Blade component usage
-   ✅ Tailwind CSS styling
-   ✅ Responsive UI development

### 🏗️ Best Practices

-   ✅ Repository pattern concepts
-   ✅ SOLID principles application
-   ✅ Laravel conventions
-   ✅ Security-first development

---

## 🚨 Troubleshooting

### Common Issues

**1. Storage symlink không hoạt động**

```bash
php artisan storage:link
# Hoặc tạo thủ công symlink
```

**2. File upload 403 Permission**

```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

**3. Admin không thấy menu "Quản trị"**

```bash
# Kiểm tra is_admin field trong database
# Hoặc tạo user admin mới qua seeder
php artisan db:seed
```

**4. Policy không hoạt động**

```bash
# Clear cache
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

---

## 📞 Support & Reference

**Laravel Documentation:**

-   [Validation](https://laravel.com/docs/validation) - BT1, BT2
-   [Middleware](https://laravel.com/docs/middleware) - BT3
-   [Authentication](https://laravel.com/docs/authentication) - BT4
-   [Authorization](https://laravel.com/docs/authorization) - BT5
-   [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze)

**Project Structure:**

```
📁 Key Directories
├── app/Http/Requests/           # BT1: Form validation
├── app/Rules/                   # BT2: Custom rules
├── app/Http/Middleware/         # BT3: Admin middleware
├── app/Policies/                # BT5: Authorization
├── resources/views/auth/        # BT4: Breeze views
└── storage/app/public/articles/ # BT2: File uploads
```

---

## ✅ Final Status

### All 5 Assignments Completed Successfully! 🎉

-   ✅ **BT1**: Form Request Validation _(StoreArticleRequest)_
-   ✅ **BT2**: Custom Rules & File Upload _(NoForbiddenWords + Image Storage)_
-   ✅ **BT3**: Middleware & Admin System _(CheckAdmin Protection)_
-   ✅ **BT4**: Laravel Breeze Authentication _(Login/Register UI)_
-   ✅ **BT5**: Policy Authorization _(Ownership-based Permissions)_

### Ready for Production! 🚀

_Laravel Learning Lab - HUIT 2025_
