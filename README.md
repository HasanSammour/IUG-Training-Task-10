<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Task Solution 

# 📸 Task 10 – Product Image Upload (Storage)

## 📋 Project Overview
Implemented a **complete image upload system** for products with secure file handling, validation, and professional UI display. Added image upload capabilities to both create and edit forms with proper storage management and clean image presentation throughout the application.

---

## ✨ Key Features

### 🗃️ **Database Enhancement**
- ✅ **Image Path Column** – Added `image_path` column to products table (nullable)
- ✅ **Optional Images** – Products can exist without images
- ✅ **Proper Storage** – Images stored in Laravel's public storage system

### 📤 **Secure File Upload**
- ✅ **Strong Validation** – Image type (jpg, png, webp, gif) and size (max 2MB) validation
- ✅ **Required Attributes** – `enctype="multipart/form-data"` on forms
- ✅ **Safe Storage** – Files stored using Laravel's storage system
- ✅ **Public Access** – `php artisan storage:link` configured
- ✅ **Styled File Input** – Beautiful, user-friendly file upload interface

### 🔄 **Safe Update Logic**
- ✅ **Old Image Deletion** – Auto-delete old images on update (only if exists)
- ✅ **No Crash Guarantee** – Graceful handling of missing files
- ✅ **No Leftover Files** – Clean storage management
- ✅ **Null Safety** – Proper handling of nullable image_path

### 🖼️ **Professional UI Display**
- ✅ **Index Page Thumbnails** – Small, consistent images (60x60) with `object-fit: cover`
- ✅ **Show Page Full Images** – Large product images (400px height)
- ✅ **Fallback Placeholder** – Default image when no product image exists
- ✅ **Live Preview** – JavaScript preview before upload
- ✅ **Styled File Browser** – Beautiful file input with file info display
- ✅ **Clear Button** – Easy way to remove selected image

### 🎯 **Implementation Details**
- ✅ **Factory Integration** – 70% of seeded products get random images, 30% get null
- ✅ **Eight Default Images** – Pre-loaded product images in storage
- ✅ **Placeholder System** – `product-placeholder.jpg` for products without images
- ✅ **Image URL Accessor** – Clean `$product->image_url` access in views
- ✅ **Separate Storage** – Factory defaults vs user uploads in different directories

---

## 🛠️ Technologies Used

- **Laravel 12** – Storage facade, file validation, migrations
- **Bootstrap 5** – Responsive image displays and form styling
- **CSS3** – `object-fit: cover`, thumbnail styling, hover effects, custom file input
- **JavaScript** – Live preview functionality and file validation
- **FontAwesome** – Consistent icon usage
- **Laravel Storage** – Public disk with symbolic links

---

## 🗂️ **UPDATED Project Structure**

```
app/
├── Http/
│   ├── Controllers/
│   │   └── ProductController.php         # UPDATED: Store, Update, Destroy methods with image handling
│   ├── Models/
│   │   └── Product.php                   # UPDATED: Added image_url accessor method
│   └── Requests/
│       ├── StoreProductRequest.php       # UPDATED: Added image validation rules
│       └── UpdateProductRequest.php      # UPDATED: Added image validation rules

database/
├── migrations/
│   └── xxxx_xx_xx_xxxxxx_add_image_path_to_products_table.php  # NEW: Added image_path column
└── factories/
    └── ProductFactory.php                # UPDATED: Random image generation (70% with factory defaults)

storage/                                  
├── app/
    └── public/
        ├── products/                     # User-uploaded product images
        └── default-products/             # NEW: Factory default images
            ├── product-01.jpg
            ├── product-02.jpg
            └── ... (up to product-08.jpg)


public/
├── images/
│   └── product-placeholder.jpg           # ONLY placeholder here
└── storage/                              # Symbolic link to storage/app/public

resources/views/
├── products/
    ├── index.blade.php                   # UPDATED: Added thumbnail column
    ├── create.blade.php                  # UPDATED: Added styled file input with live preview
    ├── edit.blade.php                    # UPDATED: Added styled file input with current image display
    └── show.blade.php                    # UPDATED: Added large image display with info
```

---

## 🚀 Installation & Setup

```bash
# 1. Clone and navigate to project
git clone https://github.com/HasanSammour/IUG-Training-Task-10.git
cd IUG-Training-Task-10

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database (update .env)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task10
DB_USERNAME=root
DB_PASSWORD=

# 5. Run migrations (includes image_path column)
php artisan migrate

# 6. Create storage link for public access
php artisan storage:link

# 7. IMPORTANT: Move default images to storage
mkdir -p storage/app/public/default-products
# Copy your default product images to storage/app/public/default-products/

# 8. Seed the database (70% products with factory default images)
php artisan db:seed

# 9. Verify default images exist in storage
ls storage/app/public/default-products/
# Should show: product-01.jpg through product-08.jpg

# 10. Start development server
php artisan serve
```

---

## 📱 **Enhanced User Experience**

### **For Regular Users:**
- **Create Products** – Upload images with beautiful styled file input and live preview
- **Edit Products** – Update images with current image display and replacement option
- **View Products** – See thumbnails in list and full images in detail
- **Image Management** – Automatic handling of image updates with clear visual feedback

### **Key Interactions:**
1. **Create Form** – Click styled "Choose File" button → See file info and live preview → Submit
2. **Edit Form** – View current image → Use styled file input for new image → Preview updates → Save
3. **Index Page** – View all product thumbnails with consistent sizing
4. **Show Page** – View large product image with detailed information
5. **File Selection** – See filename and size before upload with color-coded feedback

---

## 🔒 **Enhanced Security & Validation**

### **Form Validation:**
```php
'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048']
```

### **File Safety:**
- **MIME Type Validation** – Only image files accepted
- **Size Limitation** – Maximum 2MB per image with visual warning
- **Storage Isolation** – Files in dedicated storage directory
- **Null Safety** – Graceful handling of missing files
- **Cleanup** – Automatic deletion of old images
- **Client-side Validation** – JavaScript validation before submission

### **Database Integrity:**
- **Nullable Column** – Products can exist without images
- **Consistent Paths** – All paths relative to storage
- **Accessor Method** – Clean URL generation via model
- **Separate Storage** – Factory defaults vs user uploads properly separated

---

### **Enhanced Features:**
- **Styled File Browser** – Beautiful interface instead of default browser file input
- **File Information Display** – Shows filename and size with icons
- **Live Preview** – See selected image before upload
- **Clear Button** – Remove selected image easily
- **Color-coded Feedback** – Green/yellow/red indicators for file size
- **Hover Effects** – Smooth transitions and visual feedback

---

## 🔗 Related Tasks

| Task | Description | Repository |
|------|-------------|------------|
| **Task 03 – Part 1** | Basic Database Operations | [![GitHub](https://img.shields.io/badge/GitHub-Task_03_Part_1-blue)](https://github.com/HasanSammour/IUG-Training-Task-03) |
| **Task 03 – Part 2** | Product CRUD Operations | [![GitHub](https://img.shields.io/badge/GitHub-Task_03_Part_2-blue)](https://github.com/HasanSammour/IUG-Training-Task-03_Part02) |
| **Task 04** | Form Validation & Database Integrity | [![GitHub](https://img.shields.io/badge/GitHub-Task_04-green)](https://github.com/HasanSammour/IUG-Training-Task-04) |
| **Task 05** | Category System & Enhanced UI | [![GitHub](https://img.shields.io/badge/GitHub-Task_05-orange)](https://github.com/HasanSammour/IUG-Training-Task-05) |
| **Task 06** | Many-to-Many Relationships | [![GitHub](https://img.shields.io/badge/GitHub-Task_06-purple)](https://github.com/HasanSammour/IUG-Training-Task-06) |
| **Task 07** | Authentication & Authorization | [![GitHub](https://img.shields.io/badge/GitHub-Task_07-red)](https://github.com/HasanSammour/IUG-Training-Task-07) |
| **Task 08** | Layout & Dashboard | [![GitHub](https://img.shields.io/badge/GitHub-Task_08-teal)](https://github.com/HasanSammour/IUG-Training-Task-08) |
| **Task 09** | Products Listing Pro | [![GitHub](https://img.shields.io/badge/GitHub-Task_09-ff69b4)](https://github.com/HasanSammour/IUG-Training-Task-09) |
| **Task 10** | Product Image Upload (Storage) | [![GitHub](https://img.shields.io/badge/GitHub-Task_10-yellow)](https://github.com/HasanSammour/IUG-Training-Task-10) |

---

## 👨‍💻 Author

**Hasan Younis Sammour**  
Laravel Image Upload System Implementation  
🔗 GitHub: [https://github.com/HasanSammour](https://github.com/HasanSammour)  
📧 Email: hasansammour01@gmail.com  
🎓 University Training – Laravel {Back-End} Development

---

## ⭐ **Key Updates in This Version:**

1. **Corrected Storage Structure** – Factory defaults now in `storage/app/public/default-products/`
2. **Styled File Inputs** – Beautiful file upload interface instead of default browser input
3. **Enhanced User Experience** – File info display, live preview, clear button
4. **Proper Separation** – Factory images vs user uploads in different directories
5. **Visual Feedback** – Color-coded file size indicators
6. **Professional UI** – Consistent styling across create and edit forms
7. **Task 10 Integration** – Visual badges and updated home page

---

⭐ **Star this project if you found the enhanced image upload system implementation helpful!**

---

**Happy Coding with Professional Laravel Images! 📸🚀**
