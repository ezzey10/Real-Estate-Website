<h1><?= e($offer['title']) ?></h1>
<p><?= e(Listing::advertiser($offer)) ?> · <?= e(Listing::price($offer)) ?></p>
<?php if ($thread) component('thread',compact('thread')) ?>
<?php if (!$user['phone_verified_at'] || !$user['email_verified_at']): ?>
    <p>Verify your phone and email to start a conversation.</p>
    <a class="link" href="/account">View account</a>
<?php elseif (Listing::visible($offer)): ?>
<form method="post" action="/messages/send/<?= e($offer['id']) ?>" class="stack">
    <?= csrf() ?>
    <input type="hidden" name="thread" value="<?= e($thread['id'] ?? '') ?>">
    <label>Message <textarea name="message" rows="3" required maxlength="1000"></textarea></label>
    <?php component('button', ['label'=>'Add to preview', 'busy'=>'Adding…']) ?>
</form>
<p>This preview stays in your browser session. The other person won’t receive it.</p>
<?php endif ?>
