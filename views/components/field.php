<?php
$password = ($type ?? '') === 'password';
$error = $errors[$name] ?? '';
?>
<div class="form-field">
    <label>
        <span><?= e($label) ?></span>
        <input name="<?= e($name) ?>" type="<?= e($type ?? 'text') ?>"
            autocomplete="<?= e($autocomplete ?? 'off') ?>"
            value="<?= $password ? '' : e($value ?? post($name)) ?>"
            <?= ($required ?? true) ? 'required' : '' ?>
            <?php if ($error): ?>aria-invalid="true" aria-describedby="<?= e($name) ?>-error"<?php endif ?>>
    </label>
    <?php if ($password): ?>
        <button class="reveal" type="button" aria-label="Show password" hidden><?= icon('eye') ?></button>
    <?php endif ?>
    <?php if ($error): ?><span id="<?= e($name) ?>-error" class="error" role="alert"><?= e($error) ?></span><?php endif ?>
</div>
