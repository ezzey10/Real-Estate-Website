<?php
// The two Effurun offers share a flat. Photo sources are in docs/TEAM.md.
$photos = [
    'land' => '1638969992327-8f7740b8c859',
    'shop' => '1761370571806-886404629697',
    'bungalow' => '1661332626584-2ef99ddd6794',
    'house' => '1661332626584-2ef99ddd6794',
    'terrace' => '1643297551340-19d8ad4f20ad',
];
$photo = $photos[$item['type']] ?? '1716978497661-48bfa34130c0';
?>
<div class="scene">
    <?php if (!empty($item['property_id'])): ?>
        <img src="https://images.unsplash.com/photo-<?= $photo ?>?auto=format&amp;fit=crop&amp;w=<?= !empty($large) ? 1200 : 640 ?>&amp;q=80"
             alt="Sample photo for <?= e($item['title']) ?>" loading="lazy" referrerpolicy="no-referrer">
        <small>Sample photo</small>
    <?php else: ?>
        <small>Awaiting photos</small>
    <?php endif ?>
    <span><?= $item['purpose']==='rent'?'For rent':'For sale' ?></span>
</div>
