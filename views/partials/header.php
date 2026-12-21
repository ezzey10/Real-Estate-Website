<header class="top">
<div class="wrap top-inner">
    <a href="./" class="brand" aria-label="<?= e($site['name']) ?> home">
        <?php component('brand-mark') ?><?= e($site['name']) ?>
    </a>
    <nav class="main-menu" id="navigation">
        <?php foreach ($site['menu'] as $label=>$item): ?>
            <?php if (is_array($item)): ?>
            <details><summary><?= e($label) ?> <?= icon('chevron-down') ?></summary><div class="flyout">
                <?php foreach ($item as $text=>$url): ?><a href="<?= url($url) ?>"><?= e($text) ?></a><?php endforeach ?>
            </div></details>
            <?php else: ?><a href="<?= url($item) ?>"><?= e($label) ?></a><?php endif ?>
        <?php endforeach ?>
        <?php if (!empty($site['post'])): ?>
            <a href="<?= hasRole('admin') ? 'admin/company/new' : 'dashboard/listings/new' ?>"><?= hasRole('admin') ? 'Company posts' : 'Post property' ?></a>
        <?php endif ?>
        <?php if (!$user): ?><a class="mobile-login" href="login">Sign in</a><?php endif ?>
        <?php if ($user && !empty($site['mobile'])): ?><a href="saved">Saved</a><a href="messages">Messages</a><?php endif ?>
        <?php if (hasRole('admin')): ?><a href="admin">Admin</a><?php endif ?>
    </nav>
    <div class="tools">
        <button class="round" id="theme" aria-label="Switch colour theme"><?= icon('moon') ?><?= icon('sun') ?></button>
        <?php if ($user): ?>
            <a href="account" aria-label="My account"><?php component('avatar',['person'=>$user]) ?></a>
        <?php else: ?><a class="login" href="login">Sign in</a><?php endif ?>
        <a class="btn contact" href="contact">Contact <?= icon('arrow-up-right') ?></a>
        <button class="round" id="menu" aria-label="Menu" aria-controls="navigation" aria-expanded="false"><?= icon('menu') ?></button>
    </div>
</div>
</header>
