# INS3064 – Homework 13: User Authentication System

Student: Vu Xuan Truong | Student ID: 24070573

## Setup

1. Back up Homework 12 by renaming the old `product_app` folder to `product_app_hw12`.
2. Extract this `product_app` folder to `C:/xampp/htdocs/INS3064/`.
3. Start Apache and MySQL. Import `sql/schema.sql` at server level in phpMyAdmin. It creates a separate database named `product_app_hw13` with 15 sample products, four categories and an empty users table. It does not change Homework 12 data.
4. Check `config/database.php` if MySQL uses a different port or password. Requires PHP 8+, PDO MySQL and fileinfo. Ensure `public/uploads/` is writable.
5. Open `http://localhost/INS3064/product_app/` and register a new account. Use a test password, not a real account password.

## Architecture and security

Homework 12 MVC product/category CRUD, image upload, search, filtering and pagination are retained. The front controller automatically loads classes and protects all routes except login/register. Auth uses sessions, password hashes, session ID regeneration and random persistent login tokens. Only a SHA-256 token hash and expiration are stored in the database. The remember-me cookie is HttpOnly, SameSite=Lax and Secure when HTTPS is enabled. Tokens are rotated after automatic login, cleared on logout/password change, and expire after 30 days. One remember-me token is supported per user. CSRF checks protect POST actions. Password changes invalidate other sessions on their next protected request. The application is a local learning project; use HTTPS, rate limiting and a dedicated database user for deployment. Apache access rules protect internal files; use public/ as the document root in production. Products are shared among authenticated users, as the assignment does not require per-user ownership.

## Test checklist

- Register with a unique username/email; test a duplicate and a mismatched password.
- Login using username or email; try an incorrect password.
- Visit products and categories, use CRUD, search, pagination and upload.
- Update email and change password in Profile.
- Logout; open `public/index.php?route=products` and verify the redirect.
- Login with Remember me; in browser developer tools delete only the `HW13SESSION` cookie (keep `hw13_remember_me`), then reload and check automatic login. Logout and check that the token is cleared.
- Inspect the users table to confirm password and token hashes rather than raw values.
