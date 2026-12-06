<?php
// Vu Xuan Truong | 24070573 | Homework 11 | 2026-12-06
namespace App\Models;
class ContactModel extends Model {
    public function all(string $search, string $sort, string $dir): array {
        // SQL identifiers cannot be bound: select only trusted column names.
        $columns = ['name'=>'name','email'=>'email','phone'=>'phone','group'=>'group_name','created'=>'created_at'];
        $column = $columns[$sort] ?? 'name';
        $direction = $dir === 'DESC' ? 'DESC' : 'ASC';
        $stmt = $this->db->prepare('SELECT id,name,email,phone,group_name,created_at FROM contacts WHERE name LIKE :n OR email LIKE :e ORDER BY '.$column.' '.$direction.', id ASC');
        $stmt->execute(['n'=>'%'.$search.'%', 'e'=>'%'.$search.'%']);
        return $stmt->fetchAll();
    }
    public function count(): int {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM contacts');
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
    public function find(int $id) {
        $stmt = $this->db->prepare('SELECT id,name,email,phone,group_name,notes,created_at FROM contacts WHERE id=:id');
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch();
    }
    public function emailExists(string $email, int $id = 0): bool {
        $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email=:email AND id<>:id');
        $stmt->execute(['email'=>$email,'id'=>$id]);
        return (bool)$stmt->fetch();
    }
    public function create(array $data): void {
        $stmt = $this->db->prepare('INSERT INTO contacts (name,email,phone,group_name,notes) VALUES (:name,:email,:phone,:group_name,:notes)');
        $stmt->execute($data);
    }
    public function update(int $id, array $data): void {
        $stmt = $this->db->prepare('UPDATE contacts SET name=:name,email=:email,phone=:phone,group_name=:group_name,notes=:notes WHERE id=:id');
        $stmt->execute($data + ['id'=>$id]);
    }
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id=:id');
        $stmt->execute(['id'=>$id]);
        return $stmt->rowCount() > 0;
    }
}
