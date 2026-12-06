<?php
namespace App\Core;

final class Csrf {
    private static bool $validated = false;
    public static function token(): string {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }
    public static function validate(): void {
        if (self::$validated) return;
        $expected = $_SESSION['csrf_token'] ?? null;
        $received = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
        if (!is_string($expected) || !is_string($received) || !hash_equals($expected, $received)) {
            http_response_code(403);
            if (isApi()) { jsonResponse(false, null, 'Invalid or missing CSRF token. Reload the page.', 403); }
            exit('403 Forbidden: Invalid or missing CSRF token. Reload the form and try again.');
        }
        self::$validated = true;
    }
    public static function protectPost(): void {
        if (in_array($_SERVER['REQUEST_METHOD'] ?? '', ['POST','DELETE','PUT','PATCH'], true)) self::validate();
    }
}
