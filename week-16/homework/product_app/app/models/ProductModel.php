<?php
namespace App\Models;
use App\Core\Model;
class ProductModel extends Model {
    private function filters(string $search,int $category): array {
        return [':search_empty'=>$search, ':search'=>'%'.$search.'%', ':all_categories'=>$category, ':category'=>$category];
    }
    public function count(string $search,int $category): int {
        return (int)$this->query("SELECT COUNT(*) FROM products p WHERE (:search_empty = '' OR p.name LIKE :search) AND (:all_categories = 0 OR p.category_id = :category)",$this->filters($search,$category))->fetchColumn();
    }
    public function page(string $search,int $category,int $page,int $size): array {
        return $this->query("SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE (:search_empty = '' OR p.name LIKE :search) AND (:all_categories = 0 OR p.category_id = :category) ORDER BY p.id DESC LIMIT :size OFFSET :offset",$this->filters($search,$category)+[':size'=>$size,':offset'=>($page-1)*$size])->fetchAll();
    }
    public function find(int $id) { return $this->query('SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,p.updated_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=:id',[':id'=>$id])->fetch(); }
    public function create(array $d): int { $this->query('INSERT INTO products (name,description,price,category_id,image) VALUES (:name,:description,:price,:category_id,:image)',$d); return (int)$this->db->lastInsertId(); }
    public function update(int $id,array $d): void { $this->query('UPDATE products SET name=:name,description=:description,price=:price,category_id=:category_id,image=:image WHERE id=:id',$d+[':id'=>$id]); }
    public function delete(int $id): void { $this->query('DELETE FROM products WHERE id=:id',[':id'=>$id]); }
}
