<?php if ($key): ?>
    <h1>Your sample link is ready</h1>
    <p>Open it in this browser within 15 minutes. This preview skips email delivery.</p>
    <div class="stack">
        <a class="btn" href="/reset-password?key=<?= e($key) ?>">Open reset link <?= icon('arrow-right') ?></a>
        <a class="link" href="/forgot-password">Try another email</a>
    </div>
<?php else: ?>
    <h1>Forgot your password?</h1>
    <p>Enter an email to preview the reset process. No email will be sent.</p>
    <form method="post" action="/forgot-password" class="stack">
        <?= csrf() ?>
        <?php component('field', [
            'name'=>'email', 'label'=>'Email address', 'type'=>'email',
            'autocomplete'=>'email', 'errors'=>$errors,
        ]) ?>
        <?php component('button', ['label'=>'Create sample link', 'busy'=>'Creating link…']) ?>
    </form>
<?php endif ?>
<a class="link" href="/login">Back to sign in</a>
