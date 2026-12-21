<h1><?= e($offer['title']) ?></h1>
<p><?= e(Listing::advertiser($offer)) ?> · <?= e(Listing::price($offer)) ?></p>
<?php if ($thread) component('thread',compact('thread')) ?>
<?php if (!$user['contact']['phone_verified'] || !$user['contact']['email_verified']): ?>
    <p>Verify your phone and email to start a conversation.</p>
    <a class="link" href="account">View account</a>
<?php elseif (Listing::visible($offer)): ?>
<form method="post" action="messages/send/<?= e($offer['id']) ?>" class="stack">
    <?= csrf() ?>
    <input type="hidden" name="thread" value="<?= e($thread['id'] ?? '') ?>">
    <label>Message <textarea name="message" rows="3" required maxlength="1000"></textarea></label>
    <?php component('button', ['label'=>'Send message', 'busy'=>'Sending…']) ?>
</form>
<?php endif ?>
