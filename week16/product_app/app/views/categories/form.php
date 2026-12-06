<form class="panel form" method="post" action="<?= h(url($editing?'categories/update':'categories/store',$editing?['id'=>$data['id']]:[])) ?>" novalidate>
<?= csrfField() ?>
<?php if ($errors): ?><div class="error" role="alert"><?php foreach ($errors as $error): ?><p><?= h($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<label for="name">Category name</label><input id="name" name="name" maxlength="100" required value="<?= h($data['name']) ?>">
<label for="description">Description</label><textarea id="description" name="description" rows="4"><?= h($data['description']) ?></textarea>
<div class="actions"><button type="submit">Save category</button><a class="muted" href="<?= h(url('categories')) ?>">Cancel</a></div></form>
