<h1>Verification requests</h1>
<?php foreach (records('verifications') as $check):
    if ($check['status'] !== 'pending') continue; ?>
    <section class="panel"><h3><?= e(record('users',$check['user_id'])['display_name']) ?> · <?= e($check['requested_role']) ?></h3>
        <p><?= e(implode(' · ',$check['evidence_labels'])) ?></p>
        <?php component('badge',['status'=>$check['status']]) ?>
    </section>
<?php endforeach ?>
