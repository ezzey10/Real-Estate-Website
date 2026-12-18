<?php if (!empty($invalid)): ?>
    <h1>Request a new link</h1>
    <p>This link is invalid, has expired or has already been used.</p>
    <div class="stack">
        <a class="btn" href="/forgot-password">Get another link</a>
    </div>
<?php else: ?>
    <h1>Choose a new password</h1>
    <p>Use a sample password for this preview. Your sign-in details will stay the same.</p>
    <form method="post" action="/reset-password" class="stack">
        <?= csrf() ?>
        <input type="hidden" name="key" value="<?= e($key) ?>">
        <?php component('field', [
            'name'=>'password', 'label'=>'New password (10 to 72 characters)',
            'type'=>'password', 'autocomplete'=>'new-password', 'errors'=>$errors,
        ]) ?>
        <?php component('field', [
            'name'=>'confirmation', 'label'=>'Confirm new password',
            'type'=>'password', 'autocomplete'=>'new-password', 'errors'=>$errors,
        ]) ?>
        <?php component('button', ['label'=>'Finish preview', 'busy'=>'Checking…']) ?>
    </form>
<?php endif ?>
<a class="link" href="/login">Back to sign in</a>
