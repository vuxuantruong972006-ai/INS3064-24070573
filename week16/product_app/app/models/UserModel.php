<?php
namespace App\Models;
use App\Core\Model;

class UserModel extends Model {
    public function find(int $id): ?array {
        return $this->query('SELECT id, username, email, password, remember_token, remember_expires, created_at FROM users WHERE id = ?', [$id])->fetch() ?: null;
    }
    public function findByUsername(string $name): ?array {
        return $this->query('SELECT id, username, email, password, remember_token, remember_expires, created_at FROM users WHERE username = ?', [$name])->fetch() ?: null;
    }
    public function findByEmail(string $email): ?array {
        return $this->query('SELECT id, username, email, password, remember_token, remember_expires, created_at FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }
    public function create(string $name, string $email, string $hash): void {
        $this->query('INSERT INTO users (username,email,password) VALUES (?,?,?)', [$name,$email,$hash]);
    }
    public function updateEmail(int $id, string $email): void {
        $this->query('UPDATE users SET email = ? WHERE id = ?', [$email,$id]);
    }
    public function updatePassword(int $id, string $hash): void {
        $this->query('UPDATE users SET password = ?, remember_token = NULL, remember_expires = NULL WHERE id = ?', [$hash,$id]);
    }
    public function setRememberToken(int $id, string $hash, string $expires): void {
        $this->query('UPDATE users SET remember_token = ?, remember_expires = ? WHERE id = ?', [$hash,$expires,$id]);
    }
    public function findByToken(string $hash): ?array {
        return $this->query('SELECT id, username, email, password, remember_token, remember_expires, created_at FROM users WHERE remember_token = ? AND remember_expires > UTC_TIMESTAMP()', [$hash])->fetch() ?: null;
    }
    public function clearRememberToken(int $id): void {
        $this->query('UPDATE users SET remember_token = NULL, remember_expires = NULL WHERE id = ?', [$id]);
    }
}
