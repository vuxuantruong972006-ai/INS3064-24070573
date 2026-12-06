<section id="product-dashboard" data-page="<?= h($page) ?>">
<div id="ajax-notice" role="status" hidden></div>
<div class="toolbar"><p id="product-count"><?= h($total) ?> products found</p><a id="add-product-link" class="button" href="<?= h(url('products/create')) ?>">+ Add product</a></div>
<form id="product-filters" class="panel filters" method="post" action="<?= h(url('products/search')) ?>"><?= csrfField() ?><label>Search by name<input id="search-input" name="search" placeholder="Search products..." value="<?= h($search) ?>"></label><label>Category<select id="category-filter" name="category"><option value="0">All categories</option><?php foreach($categories as $c): ?><option value="<?= h($c['id']) ?>" <?= $category===(int)$c['id']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></label><button type="submit">Search</button><a class="muted" href="<?= h(url()) ?>">Reset</a></form>
<div class="panel table-scroll"><table><thead><tr><th>Image</th><th>Product</th><th>Category</th><th>Price (USD)</th><th>Actions</th></tr></thead><tbody id="product-rows">
<?php foreach ($products as $p): require __DIR__.'/_product_row.php'; endforeach; ?>
<?php if (!$products): ?><tr><td colspan="5">No matching products.</td></tr><?php endif; ?></tbody></table></div>
<?php $params=['search'=>$search,'category'=>$category]; ?>
<div id="product-pagination" class="pagination"><span>Page <?= h($page) ?> of <?= h($pages) ?></span><?php if ($page>1): ?><a href="<?= h(url('products',$params+['page'=>$page-1])) ?>">Previous</a><?php else: ?><span>Previous</span><?php endif; ?>
<?php for($i=1;$i<=$pages;$i++): ?><a class="<?= $i===$page?'current':'' ?>" href="<?= h(url('products',$params+['page'=>$i])) ?>" <?= $i===$page?'aria-current="page"':'' ?>><?= h($i) ?></a><?php endfor; ?>
<?php if ($page<$pages): ?><a href="<?= h(url('products',$params+['page'=>$page+1])) ?>">Next</a><?php else: ?><span>Next</span><?php endif; ?></div>

</section>
<div id="product-modal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="modal-title">
<div class="modal-card"><h2 id="modal-title">Add product</h2>
<form id="ajax-product-form" class="form" method="post" enctype="multipart/form-data" action="<?= h(url('products/store')) ?>" novalidate>
<?= csrfField() ?>
<div id="product-errors" class="error" role="alert" hidden></div>
<label for="ajax-name">Product name</label><input id="ajax-name" name="name" maxlength="200" required>
<label for="ajax-description">Description</label><textarea id="ajax-description" name="description" rows="3"></textarea>
<label for="ajax-price">Price (USD)</label><input id="ajax-price" name="price" type="number" min="0.01" step="0.01" required>
<label for="ajax-category">Category</label><select id="ajax-category" name="category_id"><option value="">Uncategorized</option><?php foreach($categories as $c): ?><option value="<?= h($c['id']) ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select>
<label for="ajax-image">Image (JPEG, PNG, GIF; max 2 MB)</label><input id="ajax-image" type="file" name="image" accept="image/jpeg,image/png,image/gif">
<div class="actions"><button type="submit">Save product</button><button type="button" id="close-product-modal" class="secondary">Cancel</button></div></form></div></div>
