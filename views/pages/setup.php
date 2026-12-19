<section class="wrap narrow">
    <h1>Local setup</h1>
    <p>PHP version <?= e(PHP_VERSION) ?></p>
    <?php if (isset($message)): ?><p class="error" role="alert"><?= e($message) ?></p><?php endif ?>
    <form method="post" class="panel stack">
        <?= csrf() ?>
        <?php if (!isset($errors)): ?>
            <p>Start MySQL in XAMPP. This creates missing tables and updates old column names. Existing accounts keep their passwords.</p>
            <p>Upgrading an existing database? Export a backup in phpMyAdmin first.</p>
            <button class="btn">Prepare database</button>
        <?php else: ?>
            <?php if (!$admin): ?>
                <h2>First administrator</h2>
                <?php
                component('field', ['name'=>'name', 'label'=>'Full name', 'errors'=>$errors]);
                component('field', ['name'=>'email', 'type'=>'email', 'label'=>'Email', 'errors'=>$errors]);
                component('field', ['name'=>'phone', 'type'=>'tel', 'label'=>'Nigerian mobile', 'errors'=>$errors]);
                component('field', ['name'=>'password', 'type'=>'password', 'label'=>'Admin password (10 to 72 characters)', 'errors'=>$errors]);
                ?>
            <?php endif ?>
            <?php if ($samples): ?>
                <?php component('field', ['name'=>'sample', 'type'=>'password', 'label'=>'Separate sample password (10 to 72 characters)', 'errors'=>$errors]) ?>
            <?php endif ?>
            <button class="btn" name="save" value="1">Finish setup</button>
        <?php endif ?>
    </form>
</section>
