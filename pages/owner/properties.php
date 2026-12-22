<?php
$advertiserListings = ghostAdvertiserListings();
$requestedReference = $_GET['id'] ?? '';
$hasRequestedReference = is_string($requestedReference) && $requestedReference !== '';
$displayListings = [];

if (is_array($advertiserListings)) {
    foreach ($advertiserListings as $listing) {
        if (!is_array($listing)) {
            continue;
        }

        if (!$hasRequestedReference) {
            $displayListings[] = $listing;
            continue;
        }

        $listingReference = $listing['reference'] ?? '';
        if (is_string($listingReference) && $listingReference === $requestedReference) {
            $displayListings[] = $listing;
        }
    }
}
?>

<section class="wrap page-section">
    <header class="page-heading">
        <p class="eyebrow">Advertiser workspace</p>
        <h1>Your property listings</h1>
        <p>
            Review listing details and status updates from the shared
            advertiser service.
        </p>
        <a class="pill-link" href="index.php?p=owner-add-property">
            Prepare a listing
        </a>
    </header>

    <?php if ($advertiserListings === null): ?>
        <div class="empty-state" role="status">
            <h2>Your advertiser workspace is not connected yet.</h2>
            <p>
                Sign-in, saved drafts and review statuses will appear here after
                the shared advertiser service is added. No listing has been
                submitted from this page.
            </p>
        </div>
    <?php elseif (!$displayListings): ?>
        <div class="empty-state" role="status">
            <?php if ($hasRequestedReference): ?>
                <h2>We couldn’t find that listing.</h2>
                <p>It may have been removed or may not belong to this account.</p>
            <?php else: ?>
                <h2>No listings yet.</h2>
                <p>
                    When you create a listing through the connected service,
                    its review status will appear here.
                </p>
            <?php endif ?>
        </div>
    <?php else: ?>
        <div class="status-list">
            <?php foreach ($displayListings as $listing): ?>
                <?php
                $reference = is_string($listing['reference'] ?? null)
                    ? $listing['reference']
                    : '';
                $location = ghostPropertyLocation($listing);

                $status = $listing['status_label']
                    ?? $listing['status']
                    ?? 'Status unavailable';

                $statusNote = $listing['status_note'] ?? null;
                $hasStatusNote = is_string($statusNote) && $statusNote !== '';

                $updatedAt = $listing['updated_at_label'] ?? null;
                $hasUpdatedAt = is_string($updatedAt) && $updatedAt !== '';
                ?>

                <article class="status-card">
                    <div class="status-heading">
                        <div>
                            <h2>
                                <?= ghostEscape($listing['title'] ?? 'Property listing') ?>
                            </h2>
                            <?php if ($location): ?>
                                <p><?= ghostEscape($location) ?></p>
                            <?php endif ?>
                        </div>
                        <span class="status-label"><?= ghostEscape($status) ?></span>
                    </div>

                    <?php if ($reference !== ''): ?>
                        <p class="status-reference">
                            Reference <?= ghostEscape($reference) ?>
                        </p>
                    <?php endif ?>

                    <?php if ($hasStatusNote): ?>
                        <p><?= ghostEscape($statusNote) ?></p>
                    <?php endif ?>

                    <?php if ($hasUpdatedAt): ?>
                        <p class="status-updated">
                            Updated <?= ghostEscape($updatedAt) ?>
                        </p>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
