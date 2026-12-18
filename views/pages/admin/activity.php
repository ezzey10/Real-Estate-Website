<h1>Evidence access</h1>
<?php if (!$visits) component('empty-state', [
    'heading'=>'No views yet',
    'message'=>'When a reviewer opens a reported conversation, their visit will appear here.',
]) ?>
<?php foreach ($visits as $row): ?>
    <p><?= e($row['viewed_at']) ?> · <?= e($row['report_key']) ?> · Reviewer <?= e($row['reviewer_id']) ?></p>
<?php endforeach ?>
