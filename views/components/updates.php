<?php $updates = mine('notifications'); ?>
<?php if (!$updates) component('empty-state',['heading'=>'You’re up to date','message'=>'New alerts will appear here.']) ?>
<?php foreach ($updates as $update): ?>
    <p class="panel"><?= icon('bell') ?> <?= e($update['text']) ?></p>
<?php endforeach ?>
