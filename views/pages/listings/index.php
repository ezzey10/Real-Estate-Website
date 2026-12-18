<div class="split"><h1><?= e($links['/dashboard/listings'] ?? 'My listings') ?></h1><a class="btn" href="/dashboard/listings/new">Post property</a></div>
<?php $items = mine('listings','advertiser_id'); ?>
<?php if (!$items) component('empty-state',['heading'=>'No listings yet','message'=>'Start a draft when you have a property to share.']) ?>
<div class="stack">
<?php foreach ($items as $item): ?>
    <section class="panel">
        <a class="split" href="/dashboard/listings/<?= e($item['id']) ?>/preview">
            <strong><?= e($item['title']) ?></strong>
            <?php component('badge',['status'=>$item['status']]) ?>
        </a>
        <p><?= e($item['neighbourhood']) ?> · <?= e(Listing::price($item)) ?></p>
        <?php foreach (records('reviews') as $review):
            if ($review['listing_id']===$item['id'] && $review['feedback']): ?>
            <p><?= e($review['feedback']) ?></p>
        <?php endif; endforeach ?>
        <?php if (in_array($item['status'],['draft','changes_requested'],true)): ?>
            <a class="link" href="/dashboard/listings/<?= e($item['id']) ?>/edit">Edit draft</a>
        <?php endif ?>
    </section>
<?php endforeach ?>
</div>
