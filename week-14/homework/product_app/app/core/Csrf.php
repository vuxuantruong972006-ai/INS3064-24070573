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
        $received = $_POST['csrf_token'] ?? null;
        if (!is_string($expected) || !is_string($received) || !hash_equals($expected, $received)) {
            http_response_code(403);
            exit('403 Forbidden: Invalid or missing CSRF token. Reload the form and try again.');
        }
        self::$validated = true;
    }
    public static function protectPost(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') self::validate();
    }
}
