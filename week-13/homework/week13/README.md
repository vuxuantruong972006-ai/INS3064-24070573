# INS3064 – Homework 12: Product Management System

Student: Vu Xuan Truong | Student ID: 24070573

## Setup

1. Extract `product_app` into `C:/xampp/htdocs/INS3064/`.
2. Start Apache and MySQL in XAMPP. Import `sql/schema.sql` using phpMyAdmin at server level. The database is `product_app_hw12`.
3. Check `config/database.php` (default XAMPP root user, no password, port 3306). Enable PDO MySQL and fileinfo. Ensure uploads directory is writable. PHP upload_max_filesize should be at least 2M and post_max_size larger than 2M.
4. Open `http://localhost/INS3064/product_app/` (redirects to public/index.php).

## MVC architecture

The front controller autoloads classes and dispatches requests via Router. CategoryModel and ProductModel use prepared PDO statements. Controllers validate input and handle redirects. Views share a layout and stylesheet. The database singleton reuses one connection per request. Successful writes follow POST-Redirect-GET and flash messages. CSRF tokens protect mutations. ImageUpload checks actual MIME, extension, image headers and size; random names prevent filename manipulation. Apache rules restrict access to private folders and non-image uploads. For production, point the document root at public/ and configure access restrictions at server level.

## Demo checklist

- Create a category and product with a JPEG, PNG or GIF under 2 MB.
- Open product details and edit the product, optionally replacing the image.
- Use page 2, search by name, and combine with a category filter.
- Delete the demo product. Delete a category with products to verify ON DELETE SET NULL.
- Submit invalid name/price or a non-image file to verify validation.

The SQL seeds 15 products and four categories. Prices are in USD for demonstration. Upload your own sample image during testing. This is a local learning project, not an authenticated production service.
