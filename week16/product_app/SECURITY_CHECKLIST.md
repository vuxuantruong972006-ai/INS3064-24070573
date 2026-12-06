# Security Checklist — Homework 15

Student: Vu Xuan Truong | Student ID: 24070573

Scope: the Homework 14 Product Management System, including authentication, product and category CRUD, uploads and account settings. Checked boxes indicate implementation and source review, not a guarantee of production security.

## 1. CSRF Protection
- [x] A random 32-byte token is generated per session by `app/core/Csrf.php`.
- [x] `csrfField()` inserts an escaped hidden `csrf_token` field in every form, including logout, delete and search (search now uses POST followed by GET).
- [x] `Csrf::protectPost()` validates POST, DELETE, PUT and PATCH requests before authentication and routing; missing, malformed or mismatched tokens return HTTP 403. Uses `hash_equals()`.
- [x] Login regenerates the session and clears the previous token.
- Before (Homework 13): each controller action called `checkPost()`. After: the front controller checks every POST before any dispatch, avoiding accidental omissions in future actions.

## 2. XSS Prevention
- [x] `h()` wraps dynamic data in `htmlspecialchars()` with `ENT_QUOTES | ENT_SUBSTITUTE` and UTF-8. URL parameters are encoded and escaped; image filenames are URL-encoded.
- [x] Views reviewed: `layout.php`, `errors.php`, `not_found.php`, `auth/{login,register}.php`, `user/{profile,change-password}.php`, `categories/{index,create,edit,form}.php`, `products/{index,create,edit,form,show}.php`.
- [x] Static conditional attributes and the trusted HTML returned by `csrfField()` are not double-escaped; the token inside that field is escaped.

## 3. SQL Injection Prevention
- [x] `Model::query()` prepares statements and binds typed values, including integer pagination parameters.
- [x] `Database.php` sets `PDO::ATTR_EMULATE_PREPARES` to false.
- [x] Models reviewed: `CategoryModel`, `ProductModel`, `UserModel`. Product search uses fixed SQL with distinct placeholders and bound search/filter parameters. No user data is interpolated into SQL.

## 4. Security Headers
- [x] X-Content-Type-Options: nosniff
- [x] X-Frame-Options: DENY
- [x] X-XSS-Protection: 1; mode=block (legacy compatibility; CSP provides the modern defense)
- [x] Referrer-Policy: strict-origin-when-cross-origin
- [x] Content-Security-Policy: self-only CSS and images; scripts allowed from self and code.jquery.com for the required jQuery CDN; no objects, frames or external form targets. No inline scripts.
- [x] `Security::configure()` is called before application responses, including redirects and CSRF failures. Delete confirmation uses local `public/js/app.js` rather than inline JavaScript.

## 5. Rate Limiting
- [x] Five failed attempts per IP in a rolling 900-second window; the fifth failure triggers lockout and subsequent attempts are blocked before credential verification.
- [x] HTTP 429, Retry-After and remaining minutes shown during lockout.
- [x] A successful permitted login resets the counter.
- [x] File storage uses hashed IP filenames and exclusive file locking; expired timestamps are discarded on each access. `storage/.htaccess` denies web access under Apache.
- [ ] Deployment maintenance: periodically remove inactive rate-limit files during maintenance. Behind a proxy, configure trusted IP handling deliberately.

## 6. File Upload Security
- [x] JPEG/PNG/GIF extension allowlist, 2 MiB limit, actual upload check.
- [x] MIME checked with `finfo_file()` and matched to the extension.
- [x] `getimagesize()` verifies image type; random 128-bit filenames avoid traversal and collisions.
- [x] `public/uploads/.htaccess` denies other names, disables CGI and sets no script handler for accepted image names.
- [ ] Verify Apache honors `.htaccess` on the target XAMPP setup. For production prefer isolated non-executable storage outside the document root and re-encode images.

## 7. Authentication Security
- [x] `password_hash(PASSWORD_DEFAULT)` and `password_verify()`; session ID regenerated on login.
- [x] Sessions use strict mode, cookie-only identifiers, HttpOnly, SameSite=Lax and Secure on HTTPS.
- [x] A 30-minute inactivity check invalidates an existing authenticated session and its remember token. Persistent login tokens expire after 30 days.
- [x] Remember-me token hashes stored in DB, compared with `hash_equals()`, rotated on auto-login and cleared at logout or password change.
- [x] Product and category routes require authentication; anonymous login/register remain available.

## 8. Additional Measures
- [x] Generic error messages; detailed exceptions written to server log. `display_errors` disabled at entry points.
- [x] Database credentials in `config/database.php`; app/config/sql/storage denied by Apache access rules.
- [x] Separate Homework 15 database protects prior homework data.
- [ ] Production: use HTTPS, dedicated least-privilege DB credentials and `public/` as document root; configure headers for static responses at web-server level.

## Verification status
- PHP syntax, HTTP CSRF rejection, required HTTP headers, anonymous protected-route redirect, output-escaping helper and standalone rate-limit behavior checked in the development environment.
- MySQL-backed login, CRUD, image uploads and Apache access rules must be verified on the target XAMPP installation; PHP in the development environment has no PDO MySQL driver.

## 9. AJAX Security
- [x] API routes require authentication; unauthorized requests return JSON HTTP 401.
- [x] CSRF token is sent in the X-CSRF-Token header, validated centrally on POST and DELETE, and invalid requests receive JSON HTTP 403.
- [x] Product rows are constructed with jQuery text() and safe URL attributes, not untrusted HTML.
- [x] API uses existing prepared-statement models and image validator.
- [x] CDN origin is explicitly allowed by CSP; the browser retains server-rendered fallback if jQuery fails.
- [ ] Verify authenticated AJAX operations and Apache upload protections on XAMPP.
