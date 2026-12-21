<?php if (!empty($person['photo'])): ?>
<img class="avatar" src="account/photo" alt="">
<?php else: ?>
<span class="avatar"><?= e(initials($person['display_name'])) ?></span>
<?php endif ?>
