<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <base href="<?= e(BASE) ?>/">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e($site['name']) ?></title>
    <meta name="description" content="<?= e($description ?: $title) ?>">
    <?php if ($layout !== 'public' || $development): ?><meta name="robots" content="noindex"><?php endif ?>
    <script>try{document.documentElement.classList.toggle('dark',(localStorage.theme || (matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light'))==='dark')}catch{}</script>
    <link rel="stylesheet" href="_inc/static/assets/css/app.css">
    <?php if ($development): ?>
        <style type="text/tailwindcss">@custom-variant dark (&:where(.dark, .dark *));</style>
        <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <?php endif ?>
    <link rel="stylesheet" href="_inc/static/assets/css/site.css">
    <?php if (!empty($site['css'])): ?><link rel="stylesheet" href="<?= url($site['css']) ?>"><?php endif ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400&amp;display=swap">
    <script defer src="_inc/static/assets/js/site.js"></script>
</head>
<body class="<?= $layout === 'auth' ? 'account-screen' : '' ?>">
<?php if ($layout !== 'auth') require ROOT.'/views/partials/header.php' ?>
<?php if ($notice): ?><div class="flash" role="status"><?= icon('check') ?> <?= e($notice) ?></div><?php endif ?>
<main>
    <?php require $layout === 'public' ? $content : ROOT.'/views/layouts/'.$layout.'.php' ?>
</main>
<?php if ($layout !== 'auth') require ROOT.'/views/partials/footer.php' ?>
<?php if ($layout !== 'admin' && $layout !== 'auth' && !empty($site['mobile'])) require ROOT.'/views/partials/mobile-nav.php' ?>
<?php component('confirm') ?>
</body>
</html>
