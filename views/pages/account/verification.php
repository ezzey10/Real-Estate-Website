<h1>Advertiser verification</h1>
<?php $checks = mine('verifications') ?>
<?php if (!$checks) component('empty-state',['heading'=>'No applications yet','message'=>'You can still prepare a property draft.','href'=>'/dashboard/listings/new','label'=>'Start a draft']) ?>
<?php foreach ($checks as $check): ?>
<section class="panel">
    <h3><?= e(ucfirst($check['requested_role'])) ?></h3>
    <?php component('badge',['status'=>$check['status']]) ?>
    <p><?= e($check['feedback']) ?></p>
</section>
<?php endforeach ?>
