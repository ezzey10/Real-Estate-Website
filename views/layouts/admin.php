<div class="wrap workspace">
    <?php $links = $site['admin'] ?? ['/admin'=>'Overview','/admin/users/new'=>'Create admin']; require ROOT.'/views/partials/sidebar.php' ?>
    <section class="work"><?php require $content ?></section>
</div>
