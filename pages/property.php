<?php
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$scriptDirectory = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
$relativePath = is_string($requestPath)
    ? substr($requestPath, strlen($scriptDirectory))
    : '';

$slugMatch = [];
$isValidSlug = preg_match(
    '/\A\/property\/([a-z0-9]+(?:-[a-z0-9]+)*)\/?\z/i',
    $relativePath,
    $slugMatch
) === 1 && strlen($slugMatch[1]) <= 80;
$slug = $isValidSlug ? strtolower($slugMatch[1]) : '';

$property = $isValidSlug ? ghostFindProperty($slug) : null;
if ($property === null && $isValidSlug) {
    $property = jubaFindAvailableProperty($slug);
}

if (!$property) {
    http_response_code(404);
}
?>

<section class="wrap page-section">
    <?php if (!$isValidSlug || !$property): ?>
        <div class="empty-state" role="status">
            <p class="eyebrow">Property not found</p>
            <h1>This property is unavailable.</h1>
            <p>Open an available property from the listings page.</p>
            <a class="pill-link" href="index.php?p=listings">Browse properties</a>
        </div>
    <?php else: ?>
        <?php
        $title = $property['title'] ?? null;
        $title = is_string($title) ? $title : 'Property details';

        $photos = $property['images'] ?? [];
        if (!is_array($photos)) {
            $photos = [];
        }

        $mainImage = $property['image_url'] ?? null;
        if (!$photos && is_string($mainImage)) {
            $photos = [$mainImage];
        }

        $photos = array_map('ghostImageUrl', $photos);
        $photos = array_filter($photos);
        $photos = array_values($photos);
        $imageAlts = $property['images_alt'] ?? [];
        $imageAlts = is_array($imageAlts) ? $imageAlts : [];
        $isSampleListing = !empty($property['sample_listing']);
        $isIllustrative = !empty($property['illustrative']);
        $galleryClass = count($photos) > 1
            ? 'property-gallery'
            : 'property-gallery property-gallery-single';
        if (count($photos) >= 4) {
            $galleryClass .= ' property-gallery-four';
        }

        $neighbourhood = $property['neighbourhood'] ?? '';
        $neighbourhood = is_string($neighbourhood) ? trim($neighbourhood) : '';

        $localityParts = [];
        foreach (['city', 'state'] as $locationField) {
            $locationPart = $property[$locationField] ?? '';
            if (is_string($locationPart) && trim($locationPart) !== '') {
                $localityParts[] = trim($locationPart);
            }
        }
        $locality = implode(', ', $localityParts);

        $highlights = $property['features'] ?? [];
        $highlights = is_array($highlights) ? $highlights : [];
        $highlights = array_values(array_filter($highlights, function ($highlight) {
            return is_string($highlight) && trim($highlight) !== '';
        }));
        $highlights = array_slice($highlights, 0, 4);

        $floorArea = null;
        if (isset($property['floor_area_sqft'])) {
            $floorArea = $property['floor_area_sqft'] . ' sq ft';
        } elseif (isset($property['floor_area_sqm'])) {
            $floorArea = $property['floor_area_sqm'] . ' m²';
        }

        $facts = [
            'Bedrooms' => $property['bedrooms'] ?? null,
            'Bathrooms' => $property['bathrooms'] ?? null,
            'Floor area' => $floorArea,
            'Property type' => $property['type'] ?? null,
        ];

        $reference = is_string($property['reference'] ?? null)
            ? $property['reference']
            : $slug;

        $purpose = $property['purpose'] ?? '';
        $purposeLabel = in_array($purpose, ['sale', 'buy'], true) ? 'For sale' : 'For rent';
        $saveImage = ghostImageUrl($property['image_url'] ?? ($photos[0] ?? null));
        $saveImageAlt = is_string($property['image_alt'] ?? null)
            ? $property['image_alt']
            : $title;
        $saveSubtitle = is_string($property['subtitle'] ?? null)
            ? $property['subtitle']
            : '';
        $saveFacts = [];
        foreach (['bedrooms' => 'bedrooms', 'bathrooms' => 'bathrooms'] as $field => $label) {
            if (is_numeric($property[$field] ?? null)) {
                $saveFacts[] = (int)$property[$field] . ' ' . $label;
            }
        }
        if (is_numeric($property['floor_area_sqft'] ?? null)) {
            $saveFacts[] = number_format((int)$property['floor_area_sqft']) . ' sq ft';
        } elseif (is_numeric($property['floor_area_sqm'] ?? null)) {
            $saveFacts[] = (int)$property['floor_area_sqm'] . ' m²';
        }
        $saveFeatures = array_slice($highlights, 0, 2);
        $savePayload = [
            'reference' => $reference,
            'title' => $title,
            'image' => $saveImage,
            'imageAlt' => $saveImageAlt,
            'badge' => $purposeLabel,
            'price' => ghostPropertyPrice($property),
            'location' => ghostPropertyLocation($property),
            'subtitle' => $saveSubtitle,
            'facts' => $saveFacts,
            'features' => $saveFeatures,
            'referenceLabel' => $reference !== '' ? 'Ref ' . $reference : '',
            'postedLabel' => is_string($property['posted_label'] ?? null)
                ? $property['posted_label']
                : '',
            'href' => jubaPropertyUrl($property),
        ];
        $savePayloadJson = json_encode(
            $savePayload,
            JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP
        );
        $location = ghostPropertyLocation($property);
        $description = $property['description'] ?? null;
        $aboutCopy = $property['short_description'] ?? $description;
        $aboutCopy = is_string($aboutCopy) ? trim($aboutCopy) : '';
        $aboutWords = $aboutCopy === ''
            ? []
            : preg_split('/\s+/', $aboutCopy, -1, PREG_SPLIT_NO_EMPTY);
        $aboutWords = is_array($aboutWords) ? $aboutWords : [];
        $hasMoreAboutWords = count($aboutWords) > 18;
        $aboutCopy = implode(' ', array_slice($aboutWords, 0, 18));
        if ($hasMoreAboutWords) {
            $aboutCopy .= '…';
        }
        $hasDescription = $aboutCopy !== '';
        ?>

        <header class="page-heading property-page-heading">
            <p class="eyebrow">
                <?= ghostEscape($purposeLabel) ?>
                <?php if ($reference !== ''): ?>
                    · Ref <?= ghostEscape($reference) ?>
                <?php endif ?>
            </p>
            <h1><?= ghostEscape($title) ?></h1>
            <?php if ($hasDescription): ?>
                <div class="property-about-summary">
                    <p class="eyebrow">About this property</p>
                    <p><?= ghostEscape($aboutCopy) ?></p>
                </div>
            <?php endif ?>

            <?php if ($location): ?>
                <div class="property-location-summary">
                    <span class="property-location-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"></path>
                            <circle cx="12" cy="10" r="2.2"></circle>
                        </svg>
                    </span>
                    <div>
                        <p class="eyebrow">Neighbourhood</p>
                        <p class="property-location-primary">
                            <?= ghostEscape($neighbourhood !== '' ? $neighbourhood : $location) ?>
                        </p>
                        <?php if ($locality !== ''): ?>
                            <p class="property-location-secondary"><?= ghostEscape($locality) ?></p>
                        <?php endif ?>
                    </div>
                </div>
            <?php endif ?>
        </header>

        <div class="property-layout">
            <div class="property-media-column">
                <?php if ($photos): ?>
                    <div
                        class="<?= $galleryClass ?>"
                        aria-label="<?= $isSampleListing ? 'Representative property photos' : ($isIllustrative ? 'Illustrative property views' : 'Property images') ?>"
                    >
                        <?php foreach ($photos as $index => $photo): ?>
                            <?php
                            if ($isSampleListing) {
                                $imageAlt = $imageAlts[$index] ?? 'Representative property photo.';
                                $imageCaption = 'Photo ' . ($index + 1);
                            } elseif ($isIllustrative && $index === 1) {
                                $imageAlt = 'Illustrative interior concept, not a property photo.';
                                $imageCaption = 'Interior concept';
                            } elseif ($isIllustrative && $index === 2) {
                                $imageAlt = 'Illustrative outdoor setting, not a property photo.';
                                $imageCaption = 'Outdoor concept';
                            } else {
                                $imageAlt = $index === 0
                                    ? ($property['image_alt'] ?? $title . ', image ' . ($index + 1))
                                    : $title . ', image ' . ($index + 1);
                                $imageCaption = $isIllustrative
                                    ? 'Exterior illustration'
                                    : 'Image ' . ($index + 1);
                            }
                            ?>
                            <figure class="property-gallery-item">
                                <img
                                    src="<?= ghostEscape($photo) ?>"
                                    alt="<?= ghostEscape($imageAlt) ?>"
                                    <?= $index > 0 ? 'loading="lazy"' : '' ?>
                                >
                                <figcaption>
                                    <span><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                    <?= ghostEscape($imageCaption) ?>
                                </figcaption>
                            </figure>
                        <?php endforeach ?>
                    </div>
                    <?php if ($isSampleListing): ?>
                        <p class="property-image-note">
                            Representative photos may not show this exact property. Confirm images, availability, price and details with the advertiser.
                        </p>
                    <?php elseif ($isIllustrative): ?>
                        <p class="property-image-note">
                            Concept illustrations only — not photographs of the property.
                        </p>
                    <?php endif ?>
                <?php else: ?>
                    <div
                        class="empty-state property-photo-empty"
                        role="img"
                        aria-label="No property photos provided"
                    >
                        Property photos have not been supplied.
                    </div>
                <?php endif ?>
            </div>

            <aside class="detail-panel panel">
                <p class="eyebrow">Asking price</p>
                <h2><?= ghostEscape(ghostPropertyPrice($property)) ?></h2>

                <dl class="facts-grid">
                    <?php foreach ($facts as $label => $value): ?>
                        <?php if ($value === null || $value === ''): ?>
                            <?php continue ?>
                        <?php endif ?>
                        <div>
                            <dt><?= ghostEscape($label) ?></dt>
                            <dd><?= ghostEscape($value) ?></dd>
                        </div>
                    <?php endforeach ?>
                </dl>

                <div class="detail-action-row">
                    <button
                        class="pill-button save-button detail-save-button"
                        type="button"
                        data-save-button
                        data-save-label="Save home"
                        data-save-label-saved="Saved home"
                        data-saved-property="<?= is_string($savePayloadJson) ? ghostEscape($savePayloadJson) : '' ?>"
                        aria-pressed="false"
                        aria-label="Save <?= ghostEscape($title) ?>"
                        <?= $reference === '' || !is_string($savePayloadJson) ? 'disabled' : '' ?>
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M20.8 8.7c0 5.2-8.8 11-8.8 11S3.2 13.9 3.2 8.7a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z"></path>
                        </svg>
                        <span>Save home</span>
                    </button>
                    <button
                        class="pill-button message-advertiser-button"
                        type="button"
                        disabled
                        aria-label="Message advertiser; coming in a future update"
                        title="Advertiser messaging will be available in a future update."
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M20 11.5a7.5 7.5 0 0 1-11.2 6.5L4 19l1-4.2A7.5 7.5 0 1 1 20 11.5Z"></path>
                            <path d="M8 11.5h.01M12 11.5h.01M16 11.5h.01"></path>
                        </svg>
                        <span>Message advertiser</span>
                    </button>
                </div>
                <p class="save-help detail-save-feedback" data-save-feedback aria-live="polite"></p>
                <p class="integration-note">
                    Saved homes are stored on this browser. Account syncing and
                    contact tools will be available when the shared services are connected.
                </p>
                <p class="trust-note">
                    Inspect the property and have a qualified lawyer review
                    ownership documents before making payment.
                </p>
            </aside>

            <div class="property-support-column">
                <?php if ($highlights): ?>
                    <section class="property-pros" aria-labelledby="property-highlights-title">
                        <p class="eyebrow">The good bits</p>
                        <h2 id="property-highlights-title">A few highlights</h2>
                        <ul>
                            <?php foreach ($highlights as $highlight): ?>
                                <li><?= ghostEscape(trim($highlight)) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </section>
                <?php endif ?>
            </div>
        </div>
    <?php endif ?>
</section>
