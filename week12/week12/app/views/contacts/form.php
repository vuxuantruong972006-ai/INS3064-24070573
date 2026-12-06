<form action="<?= h($action) ?>" method="post" class="panel form" novalidate>
<input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
<?php if (isset($errors['general'])) { ?><div class="flash error"><?= h($errors['general']) ?></div><?php } ?>
<label for="name">Name *</label><input id="name" name="name" required maxlength="100" value="<?= h($contactData['name']) ?>"><?php fieldError($errors,'name'); ?>
<label for="email">Email *</label><input id="email" name="email" type="email" required maxlength="150" value="<?= h($contactData['email']) ?>"><?php fieldError($errors,'email'); ?>
<label for="phone">Phone</label><input id="phone" name="phone" type="tel" maxlength="20" value="<?= h($contactData['phone']) ?>"><?php fieldError($errors,'phone'); ?>
<label for="group_name">Group</label><select id="group_name" name="group_name"><?php foreach (GROUPS as $group) { ?><option value="<?= h($group) ?>" <?= $contactData['group_name']===$group?'selected':'' ?>><?= h($group) ?></option><?php } ?></select><?php fieldError($errors,'group_name'); ?>
<label for="notes">Notes</label><textarea id="notes" name="notes" rows="4"><?= h($contactData['notes']) ?></textarea><?php fieldError($errors,'notes'); ?>
<div class="actions"><button type="submit"><?= h($button) ?></button><a class="button secondary" href="<?= h(url()) ?>">Cancel</a></div>
</form>
