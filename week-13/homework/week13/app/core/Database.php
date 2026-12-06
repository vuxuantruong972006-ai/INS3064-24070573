<?php
namespace App\Core;
use PDO;
final class Database {
    private static ?Database $instance = null;
    private PDO $connection;
    private function __construct() {
        $c = require dirname(__DIR__, 2) . '/config/database.php';
        $this->connection = new PDO('mysql:host='.$c['host'].';port='.$c['port'].';dbname='.$c['dbname'].';charset=utf8mb4', $c['user'], $c['pass'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    }
    private function __clone() {}
    public static function getInstance(): self { return self::$instance ??= new self(); }
    public function getConnection(): PDO { return $this->connection; }
}
