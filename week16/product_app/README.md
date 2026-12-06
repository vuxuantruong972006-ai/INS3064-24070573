# INS3064 – Homework 15: AJAX Product Management System

Student: Vu Xuan Truong | Student ID: 24070573

## Setup
1. Rename the previous `product_app` folder to `product_app_hw14` to preserve Homework 14.
2. Extract the new `product_app` folder into `C:/xampp/htdocs/INS3064/`.
3. Start Apache and MySQL. Import `sql/schema.sql` at the server level in phpMyAdmin. This creates the separate `product_app_hw15` database (4 categories, 15 products and an empty users table), without overwriting older homework databases.
4. PHP 8+, PDO MySQL, fileinfo, writable uploads and rate-limit directories, and Apache .htaccess support are required. Adjust `config/database.php` if needed. Internet access is required for the jQuery 3.7.1 CDN.
5. Open `http://localhost/INS3064/product_app/`, register a new demo account and sign in.

## Architecture and API
MVC and Homework 14 security measures are retained. `public/js/app.js` uses jQuery AJAX and updates product rows without full document reloads. `ApiController.php` sends consistent JSON (`success`, `data`, `message`, `errors`). The query-string router avoids Apache rewrite requirements:

| Method | URL (relative to public/) | Behavior |
|---|---|---|
| GET | index.php?route=api/products | Products, total, page and pages; search, category_id and page supported |
| POST | index.php?route=api/products | Create product with multipart FormData |
| DELETE | index.php?route=api/products/ID | Delete product by ID |
| GET | index.php?route=api/categories | List categories |

All API endpoints require login. POST and DELETE validate the CSRF header or form token. JSON errors use appropriate HTTP status codes. Category CRUD, product editing/details, authentication and non-JavaScript forms remain server-rendered. Product search uses a 300 ms debounce; pagination and category filtering remain active. If JavaScript or the CDN is unavailable, the ordinary product list, search, pagination and create/delete forms still work.

## Test and video checklist
- Open the product list; open DevTools (F12) → Network → Fetch/XHR, and reload once.
- Type `mouse` quickly, then pause. Observe one search request after the 300 ms pause and a table update without document reload. Clear the search to restore all products. Combine category filter and pagination.
- Open an `api/products` request in Network and select Response to inspect the JSON.
- Add a demo product (name, price, category and a JPEG/PNG/GIF under 2 MiB) in the modal. Confirm the table updates and image appears. Test missing name, invalid price and invalid image. Delete the demo product and observe fade-out.
- Check `public/js/app.js` (loadProducts, render, productRow), `ApiController.php` and the Router.
- Verify security headers, CSRF rejection and login rate limiting using SECURITY_CHECKLIST.md.
- Do not upload ZIP files, videos, private data, or rate-limit logs to GitHub.

## Verification limitations
PHP and JavaScript syntax and anonymous HTTP/API behavior can be checked without MySQL. The authenticated database-backed flows, browser AJAX rendering and upload permissions must be verified on the target XAMPP installation. This is a local learning project, not a production security certification.
