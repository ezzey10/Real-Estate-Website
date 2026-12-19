<section class="empty panel">
    <?= icon('search') ?>
    <h2><?= e($heading) ?></h2>
    <p><?= e($message) ?></p>
    <?php if (!empty($href) && !empty($label)): ?><a class="btn" href="<?= url($href) ?>"><?= e($label) ?></a><?php endif ?>
</section>
