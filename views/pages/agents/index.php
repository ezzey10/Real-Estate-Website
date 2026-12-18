<section class="wrap narrow">
    <h1>Find an agent</h1>
    <div class="stack">
    <?php foreach (records('users') as $person):
        $agent = $person['agent_profile'];
        if (!$agent || !Listing::approved($person['id'],'agent')) continue; ?>
        <a class="panel split" href="/agents/<?= e($agent['slug']) ?>">
            <div><h3><?= e($agent['public_name']) ?></h3><?= e(implode(', ',$agent['service_areas'])) ?></div>
            <?= icon('arrow-right') ?>
        </a>
    <?php endforeach ?>
    </div>
</section>
