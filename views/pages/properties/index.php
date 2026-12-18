<section class="wrap">
    <div class="split heading"><h1>Properties</h1><a href="/properties" class="link">Reset filters</a></div>
    <?php component('search',compact('filters')) ?>
    <h2><?= count($offers) ?> <?= count($offers)===1?'property':'properties' ?></h2>
    <?php component('cards',compact('offers')) ?>
</section>
