<?php
// Vu Xuan Truong | 24070573 | Homework 10 | 2026-12-06
require __DIR__ . '/config.php';
$id = contactId();
if (!$id || !($contact = getContact($pdo,$id))) notFound();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    try {
        $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute(['id'=>$id]);
        if ($stmt->rowCount()) flash('Contact deleted successfully!');
        else flash('Contact was already removed.','warning');
    } catch (PDOException $e) { flash('Unable to delete the contact.','error'); }
    redirectHome();
}
pageHeader('Delete contact');
?>
<div class="panel form"><div class="flash warning">Are you sure you want to delete this contact?</div><dl><dt>Name</dt><dd><?= h($contact['name']) ?></dd><dt>Email</dt><dd><?= h($contact['email']) ?></dd><dt>Phone</dt><dd><?= h($contact['phone']) ?></dd><dt>Group</dt><dd><?= h($contact['group_name']) ?></dd><dt>Notes</dt><dd><?= h($contact['notes']) ?></dd></dl><form method="post"><input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>"><div class="actions"><button class="danger" type="submit">Confirm Delete</button><a class="button secondary" href="index.php">Cancel</a></div></form></div>
<?php pageFooter(); ?>
