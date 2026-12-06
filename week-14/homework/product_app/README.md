# INS3064 – Homework 14: Product Manager Security Hardening

Student: Vu Xuan Truong | Student ID: 24070573

## Setup
1. Back up the Homework 13 folder by renaming `product_app` to `product_app_hw13`.
2. Extract this `product_app` folder to `C:/xampp/htdocs/INS3064/`.
3. Start Apache and MySQL. Import `sql/schema.sql` at server level in phpMyAdmin. It creates `product_app_hw14` with categories, 15 sample products and an empty users table. It does not overwrite Homework 13.
4. Requires PHP 8+, PDO MySQL, fileinfo and Apache with `.htaccess` overrides enabled. Adjust `config/database.php` if the local port/password differs. Ensure `public/uploads/` and `storage/ratelimit/` are writable.
5. Open `http://localhost/INS3064/product_app/`. Register a fresh test account and sign in.

## Architecture
The Homework 13 MVC system is retained, with `Csrf`, `Security` and `RateLimiter` helpers. All POST routes are protected centrally, all models use prepared statements, and views escape user data. Session inactivity limit: 30 minutes. See `SECURITY_CHECKLIST.md` for details and remaining deployment checks.

## Local test and video demonstration
- Sign in and verify products, categories, CRUD, search and pagination.
- On your own local login page, open DevTools (F12), select Elements, locate the hidden input named `csrf_token`, and delete that element. Fill the login form with test values and submit: expect HTTP 403. Reload the login page to obtain a new form token.
- In DevTools Network select a document request and check the five security headers in Response Headers.
- Try five wrong passwords for a test account; expect lockout, and a sixth attempt also blocked. Wait for the displayed window to expire before another login. A permitted successful login resets the counter.
- Create a product whose name is `<script>alert('xss')</script>` and verify it appears only as literal text. Delete the test product afterwards.
- Upload a valid image and then test an invalid file/oversized file; expect rejection. Direct requests to non-image files under uploads and rate-limit files under storage should be denied by Apache.
- Do not commit real credentials, uploaded personal files, rate-limit JSON data or demo videos.

This is a local learning project, not a production security certification. MySQL integration and Apache enforcement must be tested locally.
