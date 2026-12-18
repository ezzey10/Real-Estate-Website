<section class="wrap narrow">
    <p class="eyebrow"><?= e($code) ?></p>
    <h1><?= e($title) ?></h1>
    <p><?= $code === 503 && $development ? 'Check the local database setup and sample files in the project README.' : 'Return home to continue browsing.' ?></p>
    <a href="/" class="btn">Go home</a>
</section>
