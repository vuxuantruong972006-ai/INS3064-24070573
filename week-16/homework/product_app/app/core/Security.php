<?php
namespace App\Core;

final class Security {
    public static function headers(): void {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self' https://code.jquery.com; img-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
        header('Cache-Control: no-store');
    }
    public static function configure(): void {
        error_reporting(E_ALL);
        ini_set('display_errors','0');
        ini_set('log_errors','1');
        self::headers();
    }
}
