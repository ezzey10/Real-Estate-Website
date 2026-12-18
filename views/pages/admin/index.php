<h1>Admin overview</h1>
<div class="stack">
<?php foreach (['Listing reviews'=>'listings','Verification'=>'verifications','Reports'=>'reports'] as $name=>$section): ?>
    <a class="panel split" href="/admin/<?= $section ?>"><strong><?= $name ?></strong><?= icon('arrow-right') ?></a>
<?php endforeach ?>
</div>
