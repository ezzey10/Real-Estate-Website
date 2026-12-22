<section class="panorama">
    <video class="panorama-video" poster="https://images.unsplash.com/photo-1643297551340-19d8ad4f20ad?auto=format&amp;fit=crop&amp;w=1400&amp;q=82" muted playsinline preload="none" aria-hidden="true"></video>
    <video class="panorama-video" poster="https://images.unsplash.com/photo-1643297551340-19d8ad4f20ad?auto=format&amp;fit=crop&amp;w=1400&amp;q=82" muted playsinline preload="none" aria-hidden="true"></video>
    <div class="wrap">
        <div class="intro">
            <h1>Find your place in Warri</h1>
            <p>Explore homes, land and shops for rent or sale in Warri and nearby neighbourhoods.</p>
            <a class="btn" href="#explore">Explore properties <?= icon('arrow-right') ?></a>
        </div>
    </div>
</section>
<script src="_inc/static/assets/js/hero-video.js" defer></script>
<section class="wrap selection" id="explore">
    <div class="split">
        <h2>Available properties</h2>
        <a class="line" href="properties">View all <?= icon('arrow-up-right') ?></a>
    </div>
    <?php component('search',['filters'=>[]]) ?>
    <?php component('cards',compact('offers')) ?>
    <div id="recent" hidden>
        <div class="split"><h2>Recently viewed</h2><button id="clear">Clear history</button></div>
        <div class="cards"></div>
    </div>
</section>
<section class="process">
    <div class="wrap">
        <h2>How to buy a property</h2>
        <ol>
            <li><small>01</small><h3>Choose an area</h3><p>Filter by neighbourhood and budget, then save the listings you want to compare.</p></li>
            <li><small>02</small><h3>Arrange a viewing</h3><p>Message the agent or owner on Jubba to ask questions and agree on a time to visit.</p></li>
            <li><small>03</small><h3>Check the details</h3><p>Inspect the property and have a lawyer review the ownership documents before you pay.</p></li>
        </ol>
    </div>
</section>
<section class="contact-band">
    <div class="wrap split">
        <h2>Need help with your search?</h2>
        <a class="btn" href="contact">Contact us <?= icon('arrow-up-right') ?></a>
    </div>
</section>
<script src="_inc/static/assets/js/history.js" defer></script>
