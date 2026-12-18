<section class="account-form">
    <div class="account-tools">
        <a href="/" class="account-mark" aria-label="<?= e($site['name']) ?> home">
            <?php component('brand-mark') ?>
        </a>
        <button class="round" id="theme" aria-label="Switch colour theme"><?= icon('moon') ?><?= icon('sun') ?></button>
        <a class="round" href="/properties" aria-label="Back to properties"><?= icon('x') ?></a>
    </div>
    <?php require $content ?>
    <nav class="account-policies" aria-label="Policies">
        <a href="/terms">Terms of use</a>
        <a href="/privacy">Privacy policy</a>
    </nav>
</section>
