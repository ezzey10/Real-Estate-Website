<?php $viewer = localId(); ?>
<ol class="panel stack conversation" aria-label="Conversation">
    <?php foreach ($thread['messages'] as $message):
        $senderId = $message['sender_id'];
        $sender = chatPerson($senderId);
        $seeker = $senderId === $thread['seeker_id'];
        $reviewing = !empty($review);
        $right = $reviewing ? !$seeker : $senderId === $viewer;
        $label = $sender['display_name'];
        if ($reviewing) {
            $label .= $seeker ? ' · Seeker' : ' · Advertiser';
        } elseif ($right) {
            $label = 'You';
        }
    ?>
        <li class="message<?= $right ? ' message-right' : '' ?>">
            <?php component('avatar', ['person'=>$sender]) ?>
            <div class="bubble">
                <strong><?= e($label) ?></strong>
                <p><?= e($message['body']) ?></p>
                <time datetime="<?= e($message['sent_at']) ?>"><?= e(date('j M, H:i', strtotime($message['sent_at']))) ?></time>
            </div>
        </li>
    <?php endforeach ?>
</ol>
