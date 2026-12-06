<?php
// Vu Xuan Truong | 24070573 | Homework 11 | 2026-12-06
namespace App\Core;
use PDO;
final class Database {
    private static ?self $instance = null;
    private PDO $connection;
    private function __construct() {
        $c = require dirname(__DIR__, 2) . '/config/database.php';
        $dsn = 'mysql:host='.$c['host'].';port='.$c['port'].';dbname='.$c['dbname'].';charset=utf8mb4';
        $this->connection = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    private function __clone() {}
    public function __wakeup(): void { throw new \LogicException('Cannot unserialize singleton.'); }
    public static function getInstance(): self {
        return self::$instance ??= new self();
    }
    public function getConnection(): PDO { return $this->connection; }
}
