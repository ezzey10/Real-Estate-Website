<section class="wrap narrow">
    <p class="eyebrow"><?= e($code) ?></p>
    <h1><?= e($title) ?></h1>
    <p><?= $code === 503 && $development ? 'Start MySQL in XAMPP and check the database.' : 'Return home to continue browsing.' ?></p>
    <?php if ($code === 503 && $development): ?><a class="btn" href="setup">Set up accounts</a><?php endif ?>
    <a href="./" class="btn">Go home</a>
</section>
