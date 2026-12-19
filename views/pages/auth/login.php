<h1>Welcome to <?= e($site['name']) ?></h1>
<p>Sign in to see your saved homes and messages.</p>
<form method="post" class="stack">
    <?= csrf() ?>
    <?php component('field',['name'=>'login','label'=>'Email or phone','autocomplete'=>'username','errors'=>$errors]) ?>
    <?php component('field',['name'=>'password','label'=>'Password','type'=>'password','autocomplete'=>'current-password']) ?>
    <?php if ($development): ?>
        <a class="link" href="forgot-password">Forgot password?</a>
    <?php endif ?>
    <?php component('button', ['label'=>'Sign in', 'busy'=>'Signing in…']) ?>
</form>
<p>New to <?= e($site['name']) ?>? <a class="link" href="register">Create an account</a></p>
<?php if ($development): ?>
    <p>First time on this laptop? <a class="link" href="setup">Set up accounts</a></p>
<?php endif ?>
