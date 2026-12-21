<h1>My account</h1>
<form method="post" enctype="multipart/form-data" class="panel stack">
    <?= csrf() ?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
    <div class="line">
        <?php component('avatar',['person'=>$user]) ?>
        <?php foreach ($user['roles'] as $status) component('badge',compact('status')) ?>
    </div>
    <label>Profile picture (up to 2 MB)<input type="file" name="picture" accept="image/jpeg,image/png,image/webp"></label>
    <?php if (!empty($user['photo'])): ?>
        <?php component('button', [
            'label'=>'Remove picture', 'secondary'=>true, 'name'=>'remove', 'value'=>'1',
            'confirm'=>'Remove your photo?', 'busy'=>'Removing…',
        ]) ?>
    <?php endif ?>
    <?php component('field',['name'=>'name','label'=>'Full name','value'=>$user['display_name']]) ?>
    <?php component('field',['name'=>'area','label'=>'Neighbourhood','required'=>false,'value'=>$user['location']['area']]) ?>
    <?php $alerts = $user['preferences']['email_new_message'] ?>
    <label>New message emails (preview)
        <select name="email_new_message">
            <option value="1" <?= $alerts ? 'selected' : '' ?>>On</option>
            <option value="0" <?= !$alerts ? 'selected' : '' ?>>Off</option>
        </select>
    </label>
    <?php component('button', ['label'=>'Save changes']) ?>
</form>
<h2>Contact details</h2>
<p><?= e($user['contact']['email']) ?> · <?= $user['contact']['email_verified']?'Confirmed':'Awaiting verification' ?></p>
<p><?= e($user['contact']['phone_masked'] ?? '•••• '.substr((string)$user['contact']['phone'],-4)) ?> · <?= $user['contact']['phone_verified']?'Confirmed':'Awaiting verification' ?></p>
<p>Member since <?= e($user['joined_on']) ?></p>
<h2>My updates</h2>
<?php component('updates') ?>
