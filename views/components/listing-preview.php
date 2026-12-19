<div class="preview">
    <div>
        <?php component('scene',['item'=>$offer, 'large'=>true]) ?>
        <p class="eyebrow"><?= e($offer['neighbourhood']) ?> · Delta State</p>
        <h1><?= e($offer['title']) ?></h1>
        <p><?= e($offer['description']) ?></p>
        <?php if ($offer['bedrooms']): ?><p><?= icon('bed-double') ?> <?= e($offer['bedrooms']) ?> bedrooms</p><?php endif ?>
    </div>
    <section class="panel">
        <h3><?= e(Listing::price($offer)) ?></h3>
        <?php if ($offer['purpose']==='rent'): ?>
            <?php foreach (['agency_naira'=>'Agency','agreement_naira'=>'Agreement','refundable_deposit_naira'=>'Refundable deposit'] as $field=>$label): ?>
                <p class="split"><span><?= $label ?></span><?= e(naira($offer[$field])) ?></p>
            <?php endforeach ?>
            <strong class="split"><span>Move-in total</span><?= e(naira(Listing::moveIn($offer))) ?></strong>
            <p>Inspection · <?= e(naira($offer['inspection_naira'])) ?>
            <?= $offer['inspection_credited']?'credited towards move-in':'separate' ?></p>
        <?php endif ?>
        <hr>
        <p><?= e(ucfirst($offer['advertiser_role'])) ?> · <?= e(Listing::advertiser($offer)) ?></p>
        <?php if (isset($messageUrl)): ?>
            <a class="btn inline-message" href="<?= url($messageUrl) ?>"><?= icon('message-circle') ?> Message advertiser</a>
        <?php endif ?>
    </section>
</div>
