<?php
namespace App\Core;
use PDO;
abstract class Model {
    protected PDO $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }
    protected function query(string $sql, array $params = []): \PDOStatement {
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key=>$value) {
            $stmt->bindValue(is_int($key)?$key+1:$key, $value, is_int($value)?PDO::PARAM_INT:($value===null?PDO::PARAM_NULL:PDO::PARAM_STR));
        }
        $stmt->execute();
        return $stmt;
    }
}
