<h1>Listing reviews</h1>
<?php $pending = array_filter(records('listings'), function ($item) { return $item['status'] === 'pending'; }) ?>
<?php if (!$pending) component('empty-state',['heading'=>'No listings awaiting review','message'=>'New submissions will appear here.']) ?>
<?php foreach ($pending as $item): ?>
    <a class="panel split" href="admin/listings/<?= e($item['id']) ?>">
        <strong><?= e($item['title']) ?> · <?= e($item['neighbourhood']) ?></strong>
        <?php component('badge',['status'=>$item['status']]) ?>
    </a>
<?php endforeach ?>
