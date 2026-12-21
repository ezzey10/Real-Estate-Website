<h1>Review listing</h1>
<?php component('listing-preview',compact('offer')) ?>
<h2>Private review</h2>
<p><?= count($offer['photo_labels']) ?> sample photo labels · <?= e(implode(', ',$offer['photo_labels'])) ?></p>
<form method="post" action="admin/listings/<?= e($offer['id']) ?>/decision" class="stack">
    <?= csrf() ?>
    <input type="hidden" name="revision" value="<?= e($offer['revision']) ?>">
    <label>Feedback for the advertiser <textarea name="feedback"></textarea></label>
    <div class="line">
        <?php component('button', ['label'=>'Request changes', 'secondary'=>true, 'name'=>'decision', 'value'=>'return']) ?>
        <?php component('button', ['label'=>'Approve', 'name'=>'decision', 'value'=>'approve', 'confirm'=>'Approve this sample for 30 days?']) ?>
    </div>
</form>
