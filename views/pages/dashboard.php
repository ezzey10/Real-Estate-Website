<h1>Welcome, <?= e($user['display_name']) ?></h1>
<section class="panel">
    <h3>My account</h3>
    <p><?= e(implode(' · ', $user['roles'])) ?></p>
    <a href="account" class="btn alt">Edit profile</a>
    <?php if (hasRole('admin')): ?>
        <a href="admin/listings" class="btn">Review listings</a>
    <?php elseif (hasRole('agent') || hasRole('owner') || hasRole('company')): ?>
        <a href="dashboard/listings" class="btn">Manage listings</a>
    <?php elseif ($applications): ?>
        <a href="account/verification" class="btn">View application</a>
    <?php else: ?>
        <a href="properties" class="btn">Browse properties</a>
    <?php endif ?>
</section>
<h2>My updates</h2>
<?php require ROOT.'/views/components/updates.php' ?>
