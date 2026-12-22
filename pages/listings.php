<?php
$filterNames = [
    'q',
    'purpose',
    'area',
    'type',
    'min_price',
    'max_price',
    'beds',
    'baths',
    'feature',
    'sort',
];
$filters = [];

foreach ($filterNames as $name) {
    $value = $_GET[$name] ?? null;

    if (is_string($value) && $value !== '') {
        $filters[$name] = trim(substr($value, 0, 120));
    }
}

$allowedPurposes = ['rent', 'sale'];
if (isset($filters['purpose']) && !in_array($filters['purpose'], $allowedPurposes, true)) {
    unset($filters['purpose']);
}

$allowedSortOrders = ['newest', 'price_asc', 'price_desc'];
if (isset($filters['sort']) && !in_array($filters['sort'], $allowedSortOrders, true)) {
    unset($filters['sort']);
}

$numericFilterNames = ['min_price', 'max_price', 'beds', 'baths'];
$maximumFilterValue = 2000000000000;
foreach ($numericFilterNames as $name) {
    if (!isset($filters[$name])) {
        continue;
    }

    $isWholeNumber = ctype_digit($filters[$name]);
    if (!$isWholeNumber) {
        unset($filters[$name]);
        continue;
    }

    $filters[$name] = (string)min((int)$filters[$name], $maximumFilterValue);
}

$properties = ghostSearchProperties($filters);

if ($properties === null) {
    $properties = jubaFilterAvailableProperties(jubaAvailableProperties(), $filters);
}

$activeFilters = [];

if (!empty($filters['q'])) {
    $activeFilters[] = 'Search: ' . $filters['q'];
}

if (!empty($filters['purpose'])) {
    $purposeLabel = $filters['purpose'] === 'sale' ? 'For sale' : 'For rent';
    $activeFilters[] = $purposeLabel;
}

if (!empty($filters['area'])) {
    $activeFilters[] = $filters['area'];
}

if (!empty($filters['type'])) {
    $activeFilters[] = ucfirst(str_replace('_', ' ', $filters['type']));
}

if (!empty($filters['min_price'])) {
    $minimumPriceLabel = number_format((int)$filters['min_price']);
    $activeFilters[] = 'From ₦' . $minimumPriceLabel;
}

if (!empty($filters['max_price'])) {
    $maximumPriceLabel = number_format((int)$filters['max_price']);
    $activeFilters[] = 'Up to ₦' . $maximumPriceLabel;
}

if (!empty($filters['beds'])) {
    $activeFilters[] = $filters['beds'] . ' bedrooms';
}

if (!empty($filters['baths'])) {
    $activeFilters[] = $filters['baths'] . ' bathrooms';
}

if (!empty($filters['feature'])) {
    $activeFilters[] = $filters['feature'];
}

$activeFilterCount = count($activeFilters);
?>

<section class="wrap page-section listings-page">
    <header class="listings-heading">
        <div>
            <p class="eyebrow">Juba RE property search</p>
            <h1>Find a place that fits.</h1>
        </div>
        <p class="listings-heading-copy">
            Explore homes and rentals in Warri, Delta State. Compare the details,
            then confirm availability, pricing and ownership before making a decision.
        </p>
    </header>

    <div class="listings-search-heading">
        <h2>Refine your search</h2>
        <p>Filter by purpose, location, budget or features.</p>
    </div>

    <div class="listings-filter-toolbar">
        <div class="filter-toolbar-summary" aria-live="polite">
            <?php if ($activeFilterCount > 0): ?>
                <strong><?= $activeFilterCount ?> <?= $activeFilterCount === 1 ? 'filter' : 'filters' ?> applied</strong>
                <span>Use the controls below to review or change your search.</span>
            <?php else: ?>
                <strong>No filters applied</strong>
                <span>Browse all available properties or narrow your search.</span>
            <?php endif ?>
        </div>
        <button
            class="pill-button pill-button-primary listings-filter-trigger"
            type="button"
            aria-haspopup="dialog"
            aria-controls="listing-filter-dialog"
            aria-label="Filter properties, <?= $activeFilterCount ?> <?= $activeFilterCount === 1 ? 'filter' : 'filters' ?> applied"
        >
            <span class="filter-trigger-label">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                    <circle cx="9" cy="6" r="2" fill="currentColor" stroke="none"></circle>
                    <circle cx="15" cy="12" r="2" fill="currentColor" stroke="none"></circle>
                    <circle cx="11" cy="18" r="2" fill="currentColor" stroke="none"></circle>
                </svg>
                Filters
            </span>
            <span class="filter-count">
                <strong><?= $activeFilterCount ?></strong>
            </span>
        </button>
    </div>

    <div class="listings-filter-inline">
        <?php
        ghostComponent('property-search', [
            'filters' => $filters,
            'hasActiveFilters' => $activeFilterCount > 0,
        ]);
        ?>
    </div>

    <dialog class="filter-dialog" id="listing-filter-dialog" aria-labelledby="filter-dialog-title">
        <div class="filter-dialog-header">
            <div>
                <p class="eyebrow">Property search</p>
                <h2 id="filter-dialog-title">Find your place</h2>
                <p>
                    Choose what matters to you. You can change or clear any option.
                </p>
            </div>
            <button class="filter-dialog-close" type="button" aria-label="Close filters">
                <span aria-hidden="true">×</span>
            </button>
        </div>
        <?php
        ghostComponent('property-search', [
            'filters' => $filters,
            'filterModal' => true,
            'hasActiveFilters' => $activeFilterCount > 0,
        ]);
        ?>
    </dialog>

    <?php if ($activeFilters): ?>
        <div class="active-filter-summary">
            <div>
                <p class="active-filter-label">Applied filters</p>
                <ul class="filter-chips" aria-label="Applied search filters">
                    <?php foreach ($activeFilters as $label): ?>
                        <li><?= ghostEscape($label) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <a class="clear-filters-link" href="index.php?p=listings">
                <span aria-hidden="true">↺</span>
                Clear all filters
            </a>
        </div>
    <?php endif ?>

    <div class="results-bar mt-8">
        <?php if ($properties === null): ?>
            <p>Results are unavailable until the shared property service is connected.</p>
        <?php else: ?>
            <?php $propertyCount = count($properties); ?>
            <?php $countLabel = $propertyCount === 1 ? 'property' : 'properties'; ?>
            <p><?= $propertyCount ?> <?= $countLabel ?> found</p>
        <?php endif ?>
    </div>

    <?php if ($properties === null): ?>
        <div class="empty-state" role="status">
            <h2>Property data is not connected in this workspace.</h2>
            <p>
                Your filters remain in the URL, ready for the shared search service.
                No unverified details are being shown as current properties.
            </p>
        </div>
    <?php elseif (!$properties): ?>
        <div class="empty-state" role="status">
            <h2>No properties match these filters.</h2>
            <p>Try a wider budget or remove one of the active filters.</p>
            <a class="pill-link" href="index.php?p=listings">Clear filters</a>
        </div>
    <?php else: ?>
        <div class="property-grid mt-6">
            <?php foreach ($properties as $property): ?>
                <?php
                ghostComponent('property-card', [
                    'property' => $property,
                ]);
                ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<script defer src="assets/js/listing-filters.js?v=3"></script>
