<?php
$filters = is_array($filters ?? null) ? $filters : [];
$compact = !empty($compact);
$filterModal = !empty($filterModal);
$hasActiveFilters = !empty($hasActiveFilters);

$filterOptions = ghostPropertyFilterOptions();
if (!is_array($filterOptions)) {
    $localProperties = jubaAvailableProperties();
    $areas = [];
    $types = [];
    $bedrooms = [];
    $bathrooms = [];
    $features = [];

    foreach ($localProperties as $property) {
        foreach (['neighbourhood', 'city', 'state'] as $field) {
            $value = trim((string)($property[$field] ?? ''));
            if ($value !== '') {
                $areas[$value] = $value;
            }
        }
        if (!empty($property['type'])) {
            $types[(string)$property['type']] = (string)$property['type'];
        }
        if (is_numeric($property['bedrooms'] ?? null)) {
            $bedrooms[(int)$property['bedrooms']] = (int)$property['bedrooms'];
        }
        if (is_numeric($property['bathrooms'] ?? null)) {
            $bathrooms[(int)$property['bathrooms']] = (int)$property['bathrooms'];
        }
        foreach (($property['features'] ?? []) as $feature) {
            $features[(string)$feature] = (string)$feature;
        }
    }

    $filterOptions = [
        'areas' => array_values($areas),
        'types' => array_values($types),
        'bedrooms' => array_values($bedrooms),
        'bathrooms' => array_values($bathrooms),
        'features' => array_values($features),
    ];
}

$purpose = $filters['purpose'] ?? '';
$sort = $filters['sort'] ?? 'newest';
$purposeIsBuy = in_array($purpose, ['buy', 'sale'], true);

$filterFields = [
    [
        'name' => 'area',
        'label' => 'Area',
        'options' => 'areas',
    ],
    [
        'name' => 'type',
        'label' => 'Property type',
        'options' => 'types',
    ],
    [
        'name' => 'beds',
        'label' => 'Bedrooms',
        'options' => 'bedrooms',
    ],
    [
        'name' => 'baths',
        'label' => 'Bathrooms',
        'options' => 'bathrooms',
    ],
    [
        'name' => 'feature',
        'label' => 'Property feature',
        'options' => 'features',
    ],
];
?>

<form
    class="<?= $compact ? 'search-panel' : 'filters panel' ?><?= $filterModal ? ' filters-modal' : '' ?>"
    action="index.php"
    method="get"
>
    <input type="hidden" name="p" value="listings">

    <?php if ($filterModal): ?>
        <fieldset class="filter-group">
            <legend>Search</legend>
            <p class="filter-group-hint">Start with whether you want to rent or buy, and where.</p>
            <div class="filter-fields filter-fields-search">
    <?php endif ?>

    <label>
        <?= $filterModal ? 'I want to' : 'Looking for' ?>
        <select name="purpose">
            <option value="" <?= $purpose === '' ? 'selected' : '' ?>>Rent or buy</option>
            <option value="rent" <?= $purpose === 'rent' ? 'selected' : '' ?>>Rent</option>
            <option value="sale" <?= $purposeIsBuy ? 'selected' : '' ?>>Buy</option>
        </select>
    </label>

    <label>
        <?= $compact ? 'Where?' : ($filterModal ? 'Location or keyword' : 'Location, neighbourhood, title or reference') ?>
        <input
            type="search"
            name="q"
            value="<?= ghostEscape($filters['q'] ?? '') ?>"
            placeholder="Area or property name"
            autocomplete="off"
        >
    </label>

    <?php if ($filterModal): ?>
            </div>
        </fieldset>
    <?php endif ?>

    <?php if (!$compact): ?>
        <?php if ($filterModal): ?>
            <fieldset class="filter-group">
                <legend>Budget</legend>
                <p class="filter-group-hint">Set a price range in Nigerian naira (₦). Both fields are optional.</p>
                <div class="filter-fields filter-fields-budget">
        <?php endif ?>

        <label>
            Minimum price (₦)
            <input
                type="number"
                name="min_price"
                min="0"
                step="1"
                value="<?= ghostEscape($filters['min_price'] ?? '') ?>"
                inputmode="numeric"
                placeholder="No minimum"
            >
        </label>

        <label>
            Maximum price (₦)
            <input
                type="number"
                name="max_price"
                min="0"
                step="1"
                value="<?= ghostEscape($filters['max_price'] ?? '') ?>"
                inputmode="numeric"
                placeholder="No maximum"
            >
        </label>

        <?php if ($filterModal): ?>
                </div>
            </fieldset>
            <fieldset class="filter-group">
                <legend>Property details</legend>
                <p class="filter-group-hint">Choose any details that matter. Leave the rest as “Any”.</p>
                <div class="filter-fields filter-fields-details">
        <?php endif ?>

        <?php foreach ($filterFields as $field): ?>
            <?php
            $values = $filterOptions[$field['options']] ?? [];
            if (!is_array($values) || !$values) {
                continue;
            }

            $fieldName = $field['name'];
            $selectedValue = (string)($filters[$fieldName] ?? '');
            ?>
            <label>
                <?= ghostEscape($field['label']) ?>
                <select name="<?= ghostEscape($fieldName) ?>">
                    <option value="">Any</option>
                    <?php foreach ($values as $value): ?>
                        <?php
                        $optionValue = (string)$value;
                        $optionLabel = ucfirst(str_replace('_', ' ', $optionValue));
                        $isSelected = $selectedValue === $optionValue;
                        ?>
                        <option
                            value="<?= ghostEscape($optionValue) ?>"
                            <?= $isSelected ? 'selected' : '' ?>
                        >
                            <?= ghostEscape($optionLabel) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
        <?php endforeach ?>

        <?php if ($filterModal): ?>
                </div>
            </fieldset>
            <fieldset class="filter-group filter-sort-group">
                <legend>Order results</legend>
                <p class="filter-group-hint">Choose how you’d like to see matching properties.</p>
        <?php endif ?>

        <label>
            <?= $filterModal ? 'Sort properties by' : 'Sort by' ?>
            <select name="sort">
                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>
                    Price: low to high
                </option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>
                    Price: high to low
                </option>
            </select>
        </label>

        <?php if ($filterModal): ?>
            </fieldset>
        <?php endif ?>
    <?php endif ?>

    <?php if ($filterModal): ?>
        <div class="filter-form-actions">
            <?php if ($hasActiveFilters): ?>
                <a class="filter-reset-link" href="index.php?p=listings">
                    <span aria-hidden="true">↺</span>
                    Clear all filters
                </a>
            <?php else: ?>
                <span class="filter-reset-placeholder">Start a fresh search any time.</span>
            <?php endif ?>
            <button class="pill-button pill-button-primary" type="submit">Apply filters</button>
        </div>
    <?php else: ?>
        <button class="pill-button pill-button-primary" type="submit">
            <?= $compact ? 'Search homes' : 'Apply search' ?>
        </button>

        <?php if (!$compact && $hasActiveFilters): ?>
            <a class="filter-reset-link" href="index.php?p=listings">
                <span aria-hidden="true">↺</span>
                Clear all filters
            </a>
        <?php endif ?>
    <?php endif ?>
</form>
