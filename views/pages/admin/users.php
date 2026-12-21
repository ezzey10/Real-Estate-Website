<div class="split"><h1>People</h1><a href="admin/users/new" class="btn">Create admin</a></div>
<?php foreach ($people as $person): ?>
    <p class="split"><?= e($person['display_name']) ?><?php component('badge',['status'=>$person['status']]) ?></p>
<?php endforeach ?>
