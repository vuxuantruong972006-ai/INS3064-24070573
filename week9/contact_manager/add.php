<?php
// Vu Xuan Truong | 24070573 | Homework 10 | 2026-12-06
require __DIR__ . '/config.php';
$data = ['name'=>'','email'=>'','phone'=>'','group_name'=>'General','notes'=>''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf(); $data = formData(); $errors = validateContact($pdo,$data);
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO contacts (name,email,phone,group_name,notes) VALUES (:name,:email,:phone,:group_name,:notes)');
            $stmt->execute($data);
            flash('Contact added successfully!'); redirectHome();
        } catch (PDOException $e) {
            if ($e->getCode()==='23000') $errors['email']='This email is already in use.';
            else $errors['general']='Unable to save the contact. Please try again.';
        }
    }
}
pageHeader('Add new contact'); contactForm($data,$errors,'Add Contact'); pageFooter();
