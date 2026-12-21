<h1>Messages</h1>
<?php $threads = myThreads() ?>
<?php if (!$threads) component('empty-state',['heading'=>'No messages yet','message'=>'Start a chat from a property you like.','href'=>'/properties','label'=>'Browse properties']) ?>
<div class="stack">
<?php foreach ($threads as $thread):
    $item = record('listings',$thread['listing_id']);
    $other = $thread['seeker_id'] === localId() ? $item['advertiser_id'] : $thread['seeker_id'];
    $contact = chatPerson($other);
    $last = end($thread['messages']); ?>
    <a class="panel chat-row" href="messages/<?= e($thread['id']) ?>">
        <?php component('avatar', ['person'=>$contact]) ?>
        <div>
            <strong><?= e($contact['display_name']) ?></strong>
            <h3><?= e($item['title']) ?> · <?= e(Listing::price($item)) ?></h3>
            <p><?= e($last['body']) ?></p>
        </div>
    </a>
<?php endforeach ?>
</div>
