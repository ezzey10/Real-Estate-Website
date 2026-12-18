<nav class="phone-bar" aria-label="Quick links">
    <?php if (isset($messageUrl)): ?><a class="btn" href="<?= e($messageUrl) ?>">Message advertiser</a>
    <?php else: foreach ($site['mobile'] as $url=>[$name,$text]): ?>
        <?php if ($url === '/dashboard/listings/new' && hasRole('admin')) {
            $url = '/admin/company/new';
            $text = 'Company';
        } ?>
        <a href="<?= e($url) ?>" <?= $path===$url?'aria-current="page"':'' ?>><?= icon($name) ?><?= e($text) ?></a>
    <?php endforeach; endif ?>
</nav>
