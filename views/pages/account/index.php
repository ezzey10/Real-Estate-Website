<h1>My account</h1>
<?php if ($sample || !empty($_SESSION['trial'])): ?>
    <p>Sample changes last until you reset or sign out.</p>
    <form method="post" action="/account/reset"><?= csrf() ?><button class="link" data-confirm="Discard sample changes?">Reset demo</button></form>
<?php endif ?>
<form method="post" enctype="multipart/form-data" class="panel stack">
    <?= csrf() ?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
    <div class="line">
        <?php component('avatar',['person'=>$user]) ?>
        <?php foreach ($user['roles'] as $status) component('badge',compact('status')) ?>
    </div>
    <label>Profile picture (up to 2 MB)<input type="file" name="picture" accept="image/jpeg,image/png,image/webp"></label>
    <?php if ($user['photo']): ?>
        <?php component('button', [
            'label'=>'Remove picture', 'secondary'=>true, 'name'=>'remove', 'value'=>'1',
            'confirm'=>'Remove your photo?', 'busy'=>'Removing…',
        ]) ?>
    <?php endif ?>
    <?php component('field',['name'=>'name','label'=>'Full name','value'=>$user['name']]) ?>
    <?php component('field',['name'=>'area','label'=>'Neighbourhood','required'=>false,'value'=>$user['area']]) ?>
    <?php if ($sample): ?>
        <?php $alerts = $_SESSION['trial']['email_new_message'] ?? $sample['preferences']['email_new_message'] ?>
        <label>New message emails (preview)
            <select name="email_new_message">
                <option value="1" <?= $alerts ? 'selected' : '' ?>>On</option>
                <option value="0" <?= !$alerts ? 'selected' : '' ?>>Off</option>
            </select>
        </label>
    <?php endif ?>
    <?php component('button', ['label'=>'Save changes']) ?>
</form>
<h2>Contact details</h2>
<p><?= e($user['email']) ?> · <?= $user['email_verified_at']?'Confirmed':'Awaiting verification' ?></p>
<p><?= e($sample['contact']['phone_masked'] ?? '•••• '.substr((string)$user['phone'],-4)) ?> · <?= $user['phone_verified_at']?'Confirmed':'Awaiting verification' ?></p>
<p>Member since <?= e($sample['joined_on'] ?? substr($user['created_at'],0,10)) ?></p>
<h2>My updates</h2>
<?php component('updates') ?>
