<h1><?= e($title) ?></h1>
<form class="stack" method="post">
    <?= csrf() ?>
    <?php
    component('field',['name'=>'name','label'=>'Full name','autocomplete'=>'name','errors'=>$errors]);
    component('field',['name'=>'email','label'=>'Email','type'=>'email','autocomplete'=>'email','errors'=>$errors]);
    component('field',['name'=>'phone','label'=>'Phone number','type'=>'tel','autocomplete'=>'tel','errors'=>$errors]);
    component('field',['name'=>'password','label'=>'Password (10 to 72 characters)','type'=>'password','autocomplete'=>'new-password','errors'=>$errors]);
    ?>
    <?php component('button', ['label'=>$admin ? 'Create admin' : 'Create account', 'busy'=>'Creating…']) ?>
</form>
