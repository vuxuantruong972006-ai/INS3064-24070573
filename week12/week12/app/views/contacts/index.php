<?php
// Vu Xuan Truong | 24070573 | Homework 11 | 2026-12-06
function sortLink($key,$label,$search,$sort,$dir) {
    $next = $key===$sort && $dir==='ASC'?'desc':'asc';
    $url = url('/', ['search'=>$search,'sort'=>$key,'dir'=>$next]);
    return '<a href="'.h($url).'">'.h($label).($key===$sort?($dir==='ASC'?' ↑':' ↓'):'').'</a>';
}
?>
<div class="toolbar"><div><strong><?= h($total) ?> total contacts</strong><p class="muted"><?= count($contacts) ?> shown</p></div><a class="button" href="<?= h(url('/create')) ?>">+ Add New Contact</a></div>
<form class="search" method="get" action="index.php"><input type="hidden" name="route" value="/"><input aria-label="Search contacts" name="search" placeholder="Search by name or email" value="<?= h($search) ?>"><input type="hidden" name="sort" value="<?= h($sort) ?>"><input type="hidden" name="dir" value="<?= h(strtolower($dir)) ?>"><button>Search</button><a class="button secondary" href="<?= h(url()) ?>">Reset</a></form>
<div class="panel table-wrap"><table><thead><tr><?php foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','group'=>'Group','created'=>'Created At'] as $key=>$label) { ?><th><?= sortLink($key,$label,$search,$sort,$dir) ?></th><?php } ?><th>Actions</th></tr></thead><tbody>
<?php foreach ($contacts as $contact) { ?><tr><td><strong><?= h($contact['name']) ?></strong></td><td><?= h($contact['email']) ?></td><td><?= h($contact['phone']) ?></td><td><span class="tag"><?= h($contact['group_name']) ?></span></td><td><?= h($contact['created_at']) ?></td><td class="row-actions"><a href="<?= h(url('/edit',['id'=>$contact['id']])) ?>">Edit</a> | <a class="danger-link" href="<?= h(url('/delete',['id'=>$contact['id']])) ?>">Delete</a></td></tr><?php } ?>
<?php if (!$contacts) { ?><tr><td colspan="6">No contacts found.</td></tr><?php } ?>
</tbody></table></div>
