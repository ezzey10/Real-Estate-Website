<?php
function jubaAvailableProperties(): array
{
    // Demo listings from outside Juba RE's Warri service area are not shown.
    return [];
}

function jubaFilterAvailableProperties(array $properties, array $filters): array
{
    $matches = [];
    $purpose = $filters['purpose'] ?? '';
    $searchQuery = $filters['q'] ?? '';
    $searchFields = [
        'title',
        'reference',
        'neighbourhood',
        'city',
        'type',
        'subtitle',
    ];
    $area = $filters['area'] ?? '';
    $type = $filters['type'] ?? '';
    $minimumBedrooms = $filters['beds'] ?? '';
    $minimumBathrooms = $filters['baths'] ?? '';
    $featureFilter = $filters['feature'] ?? '';
    $minimumPrice = $filters['min_price'] ?? '';
    $maximumPrice = $filters['max_price'] ?? '';
    $sortOrder = $filters['sort'] ?? '';

    foreach ($properties as $property) {
        if (!is_array($property)) {
            continue;
        }

        if ($purpose !== '' && ($property['purpose'] ?? '') !== $purpose) {
            continue;
        }

        if (!empty($searchQuery)) {
            $searchValues = [];

            foreach ($searchFields as $field) {
                $value = $property[$field] ?? '';
                if (is_string($value) || is_numeric($value)) {
                    $searchValues[] = (string)$value;
                }
            }

            if (stripos(implode(' ', $searchValues), $searchQuery) === false) {
                continue;
            }
        }

        if ($area !== '' && stripos(ghostPropertyLocation($property), $area) === false) {
            continue;
        }

        $propertyType = (string)($property['type'] ?? '');
        if ($type !== '' && strcasecmp($propertyType, $type) !== 0) {
            continue;
        }

        $bedroomCount = (int)($property['bedrooms'] ?? 0);
        if (!empty($minimumBedrooms) && $bedroomCount < (int)$minimumBedrooms) {
            continue;
        }

        $bathroomCount = (int)($property['bathrooms'] ?? 0);
        if (!empty($minimumBathrooms) && $bathroomCount < (int)$minimumBathrooms) {
            continue;
        }

        if (!empty($featureFilter)) {
            $propertyFeatures = $property['features'] ?? [];
            $propertyFeatures = is_array($propertyFeatures) ? $propertyFeatures : [];
            $featureMatches = false;

            foreach ($propertyFeatures as $feature) {
                if (stripos((string)$feature, (string)$featureFilter) !== false) {
                    $featureMatches = true;
                    break;
                }
            }

            if (!$featureMatches) {
                continue;
            }
        }

        $price = $property['sale_naira']
            ?? $property['rent_naira']
            ?? null;

        if ($minimumPrice !== '' && (!is_numeric($price) || (int)$price < (int)$minimumPrice)) {
            continue;
        }

        if ($maximumPrice !== '' && (!is_numeric($price) || (int)$price > (int)$maximumPrice)) {
            continue;
        }

        $matches[] = $property;
    }

    if (in_array($sortOrder, ['price_asc', 'price_desc'], true)) {
        $direction = $sortOrder === 'price_asc' ? 1 : -1;

        usort($matches, function ($left, $right) use ($direction) {
            $leftPrice = (int)($left['sale_naira'] ?? $left['rent_naira'] ?? 0);
            $rightPrice = (int)($right['sale_naira'] ?? $right['rent_naira'] ?? 0);

            return $direction * ($leftPrice <=> $rightPrice);
        });
    }

    return $matches;
}

function jubaFindAvailableProperty(string $reference): ?array
{
    foreach (jubaAvailableProperties() as $property) {
        if (($property['reference'] ?? '') === $reference) {
            return $property;
        }
    }

    return null;
}

function jubaPropertyUrl(array $property): string
{
    $reference = $property['reference'] ?? '';
    if (!is_string($reference) || !preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/i', $reference)) {
        return 'index.php?p=listings';
    }

    return 'property/' . strtolower($reference);
}
