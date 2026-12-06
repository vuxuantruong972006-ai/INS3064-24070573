<?php
namespace App\Models;
use App\Core\Model;
class ProductModel extends Model {
    private function filters(string $search,int $category): array {
        $where=[]; $params=[];
        if ($search!=='') { $where[]='p.name LIKE :search'; $params[':search']='%'.$search.'%'; }
        if ($category>0) { $where[]='p.category_id=:category'; $params[':category']=$category; }
        return [$where?' WHERE '.implode(' AND ',$where):'', $params];
    }
    public function count(string $search,int $category): int {
        [$where,$params]=$this->filters($search,$category);
        return (int)$this->query('SELECT COUNT(*) FROM products p'.$where,$params)->fetchColumn();
    }
    public function page(string $search,int $category,int $page,int $size): array {
        [$where,$params]=$this->filters($search,$category);
        return $this->query('SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id'.$where.' ORDER BY p.id DESC LIMIT :size OFFSET :offset',$params+[':size'=>$size,':offset'=>($page-1)*$size])->fetchAll();
    }
    public function find(int $id) { return $this->query('SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,p.updated_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=:id',[':id'=>$id])->fetch(); }
    public function create(array $d): void { $this->query('INSERT INTO products (name,description,price,category_id,image) VALUES (:name,:description,:price,:category_id,:image)',$d); }
    public function update(int $id,array $d): void { $this->query('UPDATE products SET name=:name,description=:description,price=:price,category_id=:category_id,image=:image WHERE id=:id',$d+[':id'=>$id]); }
    public function delete(int $id): void { $this->query('DELETE FROM products WHERE id=:id',[':id'=>$id]); }
}
