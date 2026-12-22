<?php
$savedHomes = ghostSavedHomes();
?>

<section class="wrap page-section">
    <header class="page-heading">
        <p class="eyebrow">Your shortlist</p>
        <h1>Saved homes</h1>
        <p>Keep properties you want to return to in one place.</p>
    </header>

    <?php if ($savedHomes === null): ?>
        <div class="saved-homes-client" data-saved-homes-root>
            <p class="saved-homes-note">
                Saved homes are stored on this browser. They aren’t synced to an account yet.
            </p>
            <div class="empty-state" data-saved-homes-empty role="status">
                <h2>You haven’t saved a home yet.</h2>
                <p>Browse current listings and tap the heart to keep a property here.</p>
                <a class="pill-link" href="index.php?p=listings">Browse properties</a>
            </div>
            <p class="saved-homes-feedback" data-saved-homes-feedback aria-live="polite"></p>
            <div class="property-grid saved-homes-grid" data-saved-homes-grid hidden></div>
        </div>
    <?php elseif (!$savedHomes): ?>
        <div class="empty-state" role="status">
            <h2>You haven’t saved a home yet.</h2>
            <p>Browse current listings and save a property to see it here.</p>
            <a class="pill-link" href="index.php?p=listings">Explore properties</a>
        </div>
    <?php else: ?>
        <div class="property-grid">
            <?php foreach ($savedHomes as $property): ?>
                <?php if (is_array($property)): ?>
                    <?php
                    ghostComponent('property-card', [
                        'property' => $property,
                    ]);
                    ?>
                <?php endif ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
