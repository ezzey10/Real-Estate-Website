<section class="wrap">
    <h1 class="heading"><?= e($agent['public_name']) ?></h1>
    <p><?= icon('circle-check') ?> Identity and business checked · Joined <?= e($joined) ?></p>
    <p><?= e(implode(', ',$agent['service_areas'])) ?> · <?= $agent['typical_reply_minutes'] ? 'Typically replies in '.e($agent['typical_reply_minutes']/60).' hours' : 'No response data yet' ?></p>
    <h2>Active offers</h2>
    <?php component('cards',compact('offers')) ?>
</section>
