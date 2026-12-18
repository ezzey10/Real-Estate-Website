<header class="top">
<div class="wrap top-inner">
    <a href="/" class="brand" aria-label="<?= e($site['name']) ?> home">
        <?php component('brand-mark') ?><?= e($site['name']) ?>
    </a>
    <nav class="main-menu" id="navigation">
        <?php foreach ($site['menu'] as $label=>$item): ?>
            <?php if (is_array($item)): ?>
            <details><summary><?= e($label) ?> <?= icon('chevron-down') ?></summary><div class="flyout">
                <?php foreach ($item as $text=>$url): ?><a href="<?= e($url) ?>"><?= e($text) ?></a><?php endforeach ?>
            </div></details>
            <?php else: ?><a href="<?= e($item) ?>"><?= e($label) ?></a><?php endif ?>
        <?php endforeach ?>
        <?php if ($user && !empty($site['mobile'])): ?><a href="/saved">Saved</a><a href="/messages">Messages</a><?php endif ?>
        <?php if (hasRole('admin')): ?><a href="/admin">Admin</a><?php endif ?>
    </nav>
    <div class="tools">
        <button class="round" id="theme" aria-label="Switch colour theme"><?= icon('moon') ?><?= icon('sun') ?></button>
        <?php if ($user): ?>
            <a href="/account" aria-label="My account"><?php component('avatar',['person'=>$user]) ?></a>
        <?php else: ?><a href="/login">Sign in</a><?php endif ?>
        <?php if (!empty($site['post'])): ?><a class="btn post" href="<?= hasRole('admin') ? '/admin/company/new' : '/dashboard/listings/new' ?>"><?= icon('plus') ?> <?= hasRole('admin') ? 'Company posts' : 'Post property' ?></a><?php endif ?>
        <button class="round" id="menu" aria-label="Menu" aria-controls="navigation" aria-expanded="false"><?= icon('menu') ?></button>
    </div>
</div>
</header>
