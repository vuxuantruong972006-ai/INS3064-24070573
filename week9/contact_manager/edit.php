<?php
// Vu Xuan Truong | 24070573 | Homework 10 | 2026-12-06
require __DIR__ . '/config.php';
$id = contactId();
if (!$id || !($contact = getContact($pdo,$id))) notFound();
$data = array_intersect_key($contact, array_flip(['name','email','phone','group_name','notes']));
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf(); $data = formData(); $errors = validateContact($pdo,$data,$id);
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('UPDATE contacts SET name=:name,email=:email,phone=:phone,group_name=:group_name,notes=:notes WHERE id=:id');
            $stmt->execute($data + ['id'=>$id]);
            if (!$stmt->rowCount() && !getContact($pdo,$id)) notFound();
            flash('Contact updated successfully!'); redirectHome();
        } catch (PDOException $e) {
            if ($e->getCode()==='23000') $errors['email']='This email is already in use.';
            else $errors['general']='Unable to update the contact. Please try again.';
        }
    }
}
pageHeader('Edit contact'); contactForm($data,$errors,'Save Changes'); pageFooter();
