<button type="submit" class="<?= !empty($secondary) ? 'btn alt' : 'btn' ?>"
    <?php if (isset($name)): ?>name="<?= e($name) ?>" value="<?= e($value) ?>"<?php endif ?>
    <?php if (isset($confirm)): ?>data-confirm="<?= e($confirm) ?>"<?php endif ?>
    data-busy="<?= e($busy ?? 'Saving…') ?>">
    <span><?= e($label) ?></span>
    <?= icon($symbol ?? 'arrow-right') ?>
</button>
