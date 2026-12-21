<?php global $user; if (!$offers): ?>
    <?php component('empty-state',$empty ?? ['heading'=>'No matching properties','message'=>'Try a higher budget or another area.','label'=>'Clear filters','href'=>'/properties']) ?>
<?php else: ?>
<div class="cards">
    <?php foreach ($offers as $item): ?>
        <article class="offer" data-offer="<?= e($item['id']) ?>">
            <a href="properties/<?= e($item['slug']) ?>">
                <?php component('scene',['item'=>$item]) ?>
                <div class="details">
                    <h3><?= e($item['title']) ?></h3>
                    <small><?= e($item['neighbourhood']) ?>, Delta State</small>
                    <strong><?= e(Listing::price($item)) ?></strong>
                    <p class="facts">
                        <?= !empty($item['bedrooms']) ? e($item['bedrooms']).' bedrooms · ' : '' ?>
                        <?= $item['purpose']==='rent' ? e(naira(Listing::moveIn($item))).' move-in' : 'Listed by '.e($item['advertiser_role']) ?>
                    </p>
                    <span class="btn">Request details <?= icon('arrow-up-right') ?></span>
                </div>
            </a>
            <?php component('save',['id'=>$item['id'],'user'=>$user]) ?>
        </article>
    <?php endforeach ?>
</div>
<?php endif ?>
