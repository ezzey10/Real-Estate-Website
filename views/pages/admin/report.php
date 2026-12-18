<h1>Report details</h1>
<p><?= e($report['reason']) ?></p>
<?php if ($thread): ?>
    <?php component('thread', ['thread'=>$thread, 'review'=>true]) ?>
<?php else: ?>
    <p>Listing · <?= e(record('listings',$report['listing_id'])['title']) ?></p>
<?php endif ?>
