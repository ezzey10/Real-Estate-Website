<?php global $user; if (!$offers): ?>
    <?php component('empty-state',$empty ?? ['heading'=>'No matching properties','message'=>'Try a higher budget or another area.','label'=>'Clear filters','href'=>'/properties']) ?>
<?php else: ?>
<div class="cards">
    <?php foreach ($offers as $item): ?>
        <article class="offer" data-offer="<?= e($item['id']) ?>">
            <a href="/properties/<?= e($item['slug']) ?>">
                <?php component('scene',['item'=>$item]) ?>
                <div class="details">
                    <strong><?= e(Listing::price($item)) ?></strong>
                    <h3><?= e($item['title']) ?></h3>
                    <small><?= icon('map-pin') ?> <?= e($item['neighbourhood']) ?>, Delta</small>
                    <?php if ($item['purpose']==='rent'): ?>
                        <p><?= e(naira(Listing::moveIn($item))) ?> move-in</p>
                    <?php else: ?><p>Offered by <?= e($item['advertiser_role']) ?></p><?php endif ?>
                </div>
            </a>
            <?php component('save',['id'=>$item['id'],'user'=>$user]) ?>
        </article>
    <?php endforeach ?>
</div>
<?php endif ?>
