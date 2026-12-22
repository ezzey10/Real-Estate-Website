<?php
$property = is_array($property ?? null) ? $property : [];
$isHomeCard = ($variant ?? '') === 'home';
$title = is_string($property['title'] ?? null) ? $property['title'] : 'Untitled property';
$image = ghostImageUrl($property['image_url'] ?? null);
$imageAlt = is_string($property['image_alt'] ?? null) ? $property['image_alt'] : $title;
$location = ghostPropertyLocation($property);
$subtitle = is_string($property['subtitle'] ?? null) ? $property['subtitle'] : '';
$badge = $property['badge'] ?? null;

if (!is_string($badge)) {
    $badge = in_array($property['purpose'] ?? '', ['sale', 'buy'], true) ? 'For sale' : 'For rent';
}

$facts = [];
$bedrooms = $property['bedrooms'] ?? null;
$bathrooms = $property['bathrooms'] ?? null;
$floorAreaInSquareFeet = $property['floor_area_sqft'] ?? null;
$floorAreaInSquareMeters = $property['floor_area_sqm'] ?? null;

if (is_numeric($bedrooms)) {
    $facts[] = (int)$bedrooms . ($isHomeCard ? ' beds' : ' bedrooms');
}
if (is_numeric($bathrooms)) {
    $facts[] = (int)$bathrooms . ($isHomeCard ? ' baths' : ' bathrooms');
}
if (is_numeric($floorAreaInSquareFeet)) {
    $facts[] = number_format((int)$floorAreaInSquareFeet) . ' sq ft';
} elseif (is_numeric($floorAreaInSquareMeters)) {
    $facts[] = (int)$floorAreaInSquareMeters . ' m²';
}

$features = is_array($property['features'] ?? null) ? array_slice($property['features'], 0, 2) : [];
$reference = is_string($property['reference'] ?? null) ? $property['reference'] : '';
$postedLabel = is_string($property['posted_label'] ?? null) ? $property['posted_label'] : '';
$displayFeatures = array_values(array_filter($features, 'is_string'));
$savePayload = [
    'reference' => $reference,
    'title' => $title,
    'image' => $image,
    'imageAlt' => $imageAlt,
    'badge' => $badge,
    'price' => ghostPropertyPrice($property),
    'location' => $location,
    'subtitle' => $subtitle,
    'facts' => $facts,
    'features' => $displayFeatures,
    'referenceLabel' => $reference !== '' ? 'Ref ' . $reference : '',
    'postedLabel' => $postedLabel,
    'href' => jubaPropertyUrl($property),
];
$savePayloadJson = json_encode(
    $savePayload,
    JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP
);
?>

<article class="property-card<?= $isHomeCard ? ' property-card-home' : '' ?>">
    <div class="property-image">
        <?php if ($image): ?>
            <img src="<?= ghostEscape($image) ?>" alt="<?= ghostEscape($imageAlt) ?>" loading="lazy">
        <?php else: ?>
            <span>Property photo not supplied</span>
        <?php endif ?>
        <span class="property-tag"><?= ghostEscape($badge) ?></span>
    </div>
    <div class="property-card-head">
        <h3><?= ghostEscape($title) ?></h3>
        <p class="listing-price"><?= ghostEscape(ghostPropertyPrice($property)) ?></p>
    </div>
    <?php if ($location || $subtitle): ?>
        <p class="listing-location">
            <?= ghostEscape($location) ?><?= $location && $subtitle ? ' · ' : '' ?><?= ghostEscape($subtitle) ?>
        </p>
    <?php endif ?>
    <?php if ($facts): ?>
        <p class="listing-details">
            <?php foreach ($facts as $fact): ?>
                <span><?= ghostEscape($fact) ?></span>
            <?php endforeach ?>
        </p>
    <?php endif ?>
    <?php if ($displayFeatures): ?>
        <p class="listing-feature-line">
            <?= ghostEscape(implode(' · ', $displayFeatures)) ?>
        </p>
    <?php endif ?>
    <?php if ($reference || $postedLabel): ?>
        <p class="listing-reference">
            <?= $reference !== '' ? 'Ref ' . ghostEscape($reference) : '' ?>
            <?= $reference !== '' && $postedLabel !== '' ? ' · ' : '' ?>
            <?= ghostEscape($postedLabel) ?>
        </p>
    <?php endif ?>
    <div class="card-actions property-card-actions">
        <a class="pill-link property-card-cta" href="<?= ghostEscape(jubaPropertyUrl($property)) ?>">
            <?= $isHomeCard ? 'Request details' : 'View details' ?>
        </a>
        <?php if ($reference !== '' && is_string($savePayloadJson)): ?>
            <button
                class="pill-button save-button"
                type="button"
                data-save-button
                data-saved-property="<?= ghostEscape($savePayloadJson) ?>"
                aria-pressed="false"
                aria-label="Save <?= ghostEscape($title) ?>"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M20.8 8.7c0 5.2-8.8 11-8.8 11S3.2 13.9 3.2 8.7a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z"></path>
                </svg>
                <span>Save</span>
            </button>
        <?php else: ?>
            <button class="pill-button save-button" type="button" disabled aria-label="Saving is unavailable for this listing">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M20.8 8.7c0 5.2-8.8 11-8.8 11S3.2 13.9 3.2 8.7a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z"></path>
                </svg>
                <span>Save</span>
            </button>
        <?php endif ?>
        <span class="save-help" data-save-feedback aria-live="polite"></span>
    </div>
</article>
