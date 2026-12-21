<aside class="panel stack sidebar">
    <nav class="stack" aria-label="<?= $layout === 'admin' ? 'Administration' : 'Dashboard' ?>">
        <?php foreach ($links as $url=>$text): ?>
            <?php if ($url === '/account') continue; ?>
            <a href="<?= url($url) ?>" <?= $url === $path ? 'aria-current="page"' : '' ?>><?= e($text) ?></a>
        <?php endforeach ?>
        <?php if ($layout !== 'admin' && hasRole('admin')): ?>
            <a href="admin">Administration</a>
        <?php endif ?>
    </nav>
    <div class="sidebar-account">
        <a href="account" <?= $path === '/account' ? 'aria-current="page"' : '' ?>>
            <?php component('avatar', ['person'=>$user]) ?>
            <span><strong><?= e($user['display_name']) ?></strong>View profile</span>
        </a>
        <form method="post" action="logout">
            <?= csrf() ?>
            <button type="submit">Sign out</button>
        </form>
    </div>
</aside>
