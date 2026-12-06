<?php
namespace App\Models;
use App\Core\Model;
class CategoryModel extends Model {
    public function all(): array { return $this->query('SELECT id,name,description,created_at FROM categories ORDER BY name,id')->fetchAll(); }
    public function find(int $id) { return $this->query('SELECT id,name,description,created_at FROM categories WHERE id=:id',[':id'=>$id])->fetch(); }
    public function create(array $d): void { $this->query('INSERT INTO categories (name,description) VALUES (:name,:description)',$d); }
    public function update(int $id,array $d): void { $this->query('UPDATE categories SET name=:name,description=:description WHERE id=:id',$d+[':id'=>$id]); }
    public function delete(int $id): void { $this->query('DELETE FROM categories WHERE id=:id',[':id'=>$id]); }
}
