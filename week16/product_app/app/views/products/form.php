<form class="panel form" method="post" enctype="multipart/form-data" action="<?= h(url($editing?'products/update':'products/store',$editing?['id'=>$data['id']]:[])) ?>" novalidate>
<?= csrfField() ?>
<?php if ($errors): ?><div class="error" role="alert"><?php foreach($errors as $error): ?><p><?= h($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<label for="name">Product name</label><input id="name" name="name" required maxlength="200" value="<?= h($data['name']) ?>">
<label for="description">Description</label><textarea id="description" name="description" rows="4"><?= h($data['description']) ?></textarea>
<label for="price">Price (USD)</label><input id="price" name="price" type="number" min="0.01" max="99999999.99" step="0.01" required value="<?= h($data['price']) ?>">
<label for="category_id">Category</label><select id="category_id" name="category_id"><option value="">Uncategorized</option><?php foreach($categories as $c): ?><option value="<?= h($c['id']) ?>" <?= (string)$data['category_id']===(string)$c['id']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select>
<?php if ($data['image']): ?><img class="thumb" src="<?= h(imageUrl($data['image'])) ?>" alt="Current product image"><?php endif; ?>
<label for="image">Product image (JPEG, PNG, GIF; max 2 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/gif"><small><?= $editing?'Leave empty to keep the existing image.':'Choose an optional product image.' ?></small>
<div class="actions"><button type="submit">Save product</button><a class="muted" href="<?= h(url()) ?>">Cancel</a></div></form>
