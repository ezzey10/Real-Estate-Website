<?php if (!$user): ?>
    <a class="round" href="login" aria-label="Sign in to save"><?= icon('heart') ?></a>
<?php else: ?>
    <form method="post" action="saved/<?= e($id) ?>"><?= csrf() ?>
        <input type="hidden" name="back" value="<?= e(substr($_SERVER['REQUEST_URI'], strlen(BASE))) ?>">
        <button class="round" aria-label="Save property" aria-pressed="<?= in_array($id,savedIds(),true)?'true':'false' ?>"><?= icon('heart') ?></button>
    </form>
<?php endif ?>
