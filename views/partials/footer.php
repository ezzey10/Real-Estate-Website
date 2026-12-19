<footer><div class="wrap line">
    <strong><?= e($site['name']) ?></strong>
    <?php foreach ($site['footer'] as $label=>$url): ?><a href="<?= url($url) ?>"><?= e($label) ?></a><?php endforeach ?>
</div></footer>
