<div class="wrap">
    <section class="hero">
        <div class="copy">
            <p class="eyebrow"><?= icon('map-pin') ?> Warri &amp; environs</p>
            <h1>Find your place<br>in <em>Warri.</em></h1>
            <p>Explore homes, land and shops across Delta State.</p>
        </div>
    </section>
    <?php $filters=[]; component('search',compact('filters')) ?>
    <div class="split heading"><h2>Explore properties</h2><a href="/properties" class="line">View all <?= icon('arrow-right') ?></a></div>
    <?php component('cards',compact('offers')) ?>
    <div id="recent" hidden>
        <div class="split heading"><h2>Recently viewed</h2><button class="link" id="clear">Clear history</button></div>
        <div class="cards"></div>
    </div>
</div>
<script src="/assets/js/history.js" defer></script>
