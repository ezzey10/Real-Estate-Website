<?php
function jubaAvailableProperties(): array
{
    return [
        [
            'reference' => 'lekki-terrace-3-bed',
            'title' => '3-Bedroom Terrace Home',
            'purpose' => 'sale',
            'sale_naira' => 285000000,
            'neighbourhood' => 'Lekki Phase 1',
            'city' => 'Lagos',
            'state' => 'Lagos State',
            'subtitle' => '3 bedroom terrace home',
            'type' => 'townhouse',
            'bedrooms' => 3,
            'bathrooms' => 3,
            'floor_area_sqm' => 168,
            'image_url' => 'assets/images/listings/lekki-terrace-front.jpg',
            'image_alt' => 'Blue terrace homes with landscaped frontage.',
            'images' => [
                'assets/images/listings/lekki-terrace-front.jpg',
                'assets/images/listings/lekki-terrace-pool.jpg',
                'assets/images/listings/lekki-terrace-bedroom.jpg',
                'assets/images/listings/lekki-terrace-building.jpg',
            ],
            'images_alt' => [
                'Blue terrace homes with landscaped frontage.',
                'Swimming pool beside a modern home.',
                'Bright bedroom interior.',
                'Contemporary apartment building.',
            ],
            'sample_listing' => true,
            'is_featured' => true,
            'description' => 'A three-bedroom terrace home in Lekki Phase 1, with outdoor and bedroom photos. Confirm price, availability and property details before arranging a visit.',
            'short_description' => 'A three-bedroom terrace home near retail, dining and transport links in Lekki.',
            'features' => ['Balcony', 'Parking', 'Swimming pool'],
        ],
        [
            'reference' => 'obudu-cabin-retreat',
            'title' => '2-Bedroom Cabin-Style Retreat',
            'purpose' => 'sale',
            'sale_naira' => 68000000,
            'neighbourhood' => 'Obudu',
            'city' => 'Obudu',
            'state' => 'Cross River State',
            'subtitle' => '2 bedroom cabin-style home',
            'type' => 'cabin',
            'bedrooms' => 2,
            'bathrooms' => 2,
            'floor_area_sqm' => 92,
            'image_url' => 'assets/images/listings/obudu-retreat-exterior.jpg',
            'image_alt' => 'Wooden cabins among trees.',
            'images' => [
                'assets/images/listings/obudu-retreat-exterior.jpg',
                'assets/images/listings/obudu-retreat-woodland.jpg',
                'assets/images/listings/obudu-retreat-chalet.jpg',
                'assets/images/listings/obudu-retreat-cabin.jpg',
            ],
            'images_alt' => [
                'Wooden cabins among trees.',
                'Woodland cabin exterior.',
                'A-frame wooden cabin.',
                'Timber cabin exterior.',
            ],
            'sample_listing' => true,
            'is_featured' => true,
            'description' => 'A cabin-style home in Obudu, with woodland and exterior views. Confirm price, availability and property details before arranging a visit.',
            'short_description' => 'A two-bedroom cabin-style retreat in the Obudu area.',
            'features' => ['Garden', 'Outdoor space', 'Parking'],
        ],
        [
            'reference' => 'abeokuta-family-compound',
            'title' => 'Traditional Family Compound',
            'purpose' => 'sale',
            'sale_naira' => 42000000,
            'neighbourhood' => 'Ibara',
            'city' => 'Abeokuta',
            'state' => 'Ogun State',
            'subtitle' => '3 bedroom family compound',
            'type' => 'house',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'floor_area_sqm' => 110,
            'image_url' => 'assets/images/listings/abeokuta-compound-exterior.jpg',
            'image_alt' => 'Traditional thatched family compound.',
            'images' => [
                'assets/images/listings/abeokuta-compound-exterior.jpg',
                'assets/images/listings/abeokuta-compound-courtyard.jpg',
                'assets/images/listings/abeokuta-compound-homes.jpg',
                'assets/images/listings/abeokuta-compound-home.jpg',
            ],
            'images_alt' => [
                'Traditional thatched family compound.',
                'Round thatched home in a green courtyard.',
                'Traditional straw-roofed homes.',
                'Thatched home beneath a tree.',
            ],
            'sample_listing' => true,
            'is_featured' => true,
            'description' => 'A family compound in Abeokuta, with traditional-style homes and a private outdoor area. Confirm price, availability and property details before arranging a visit.',
            'short_description' => 'A family compound in the Ibara area of Abeokuta.',
            'features' => ['Courtyard', 'Outdoor space', 'Traditional architecture'],
        ],
        [
            'reference' => 'gwarinpa-detached-duplex',
            'title' => '4-Bedroom Detached Duplex',
            'purpose' => 'rent',
            'rent_naira' => 8500000,
            'period' => 'year',
            'neighbourhood' => 'Gwarinpa',
            'city' => 'Abuja',
            'state' => 'Federal Capital Territory',
            'subtitle' => '4 bedroom detached duplex',
            'type' => 'house',
            'bedrooms' => 4,
            'bathrooms' => 4,
            'floor_area_sqm' => 235,
            'image_url' => 'assets/images/listings/gwarinpa-duplex-exterior.jpg',
            'image_alt' => 'Contemporary detached house exterior.',
            'images' => [
                'assets/images/listings/gwarinpa-duplex-exterior.jpg',
                'assets/images/listings/gwarinpa-duplex-courtyard.jpg',
                'assets/images/listings/gwarinpa-duplex-front.jpg',
                'assets/images/listings/gwarinpa-duplex-construction.jpg',
            ],
            'images_alt' => [
                'Contemporary detached house exterior.',
                'Modern residential courtyard.',
                'Multi-storey house exterior.',
                'Residential building under construction.',
            ],
            'sample_listing' => true,
            'description' => 'A four-bedroom rental home in Gwarinpa, Abuja, with exterior and courtyard views. Confirm price, availability and property details before arranging a visit.',
            'short_description' => 'A four-bedroom detached duplex in Gwarinpa, Abuja.',
            'features' => ['Garden', 'Parking', 'Security'],
        ],
        [
            'reference' => 'port-harcourt-apartment',
            'title' => '3-Bedroom Apartment',
            'purpose' => 'rent',
            'rent_naira' => 6500000,
            'period' => 'year',
            'neighbourhood' => 'New GRA',
            'city' => 'Port Harcourt',
            'state' => 'Rivers State',
            'subtitle' => '3 bedroom apartment',
            'type' => 'apartment',
            'bedrooms' => 3,
            'bathrooms' => 3,
            'floor_area_sqm' => 155,
            'image_url' => 'assets/images/listings/port-harcourt-apartment-exterior.jpg',
            'image_alt' => 'Modern residential apartment building.',
            'images' => [
                'assets/images/listings/port-harcourt-apartment-exterior.jpg',
                'assets/images/listings/port-harcourt-apartment-pool.jpg',
                'assets/images/listings/port-harcourt-apartment-courtyard.jpg',
                'assets/images/listings/port-harcourt-apartment-bedroom.jpg',
            ],
            'images_alt' => [
                'Modern residential apartment building.',
                'Contemporary home with a swimming pool.',
                'Apartment building courtyard.',
                'Bright apartment bedroom.',
            ],
            'sample_listing' => true,
            'description' => 'A three-bedroom apartment in New GRA, Port Harcourt, with apartment and outdoor views. Confirm price, availability and property details before arranging a visit.',
            'short_description' => 'A three-bedroom apartment in New GRA, Port Harcourt.',
            'features' => ['Balcony', 'Parking', 'Security'],
        ],
        [
            'reference' => 'bodija-family-duplex',
            'title' => '3-Bedroom Duplex',
            'purpose' => 'rent',
            'rent_naira' => 4500000,
            'period' => 'year',
            'neighbourhood' => 'Bodija',
            'city' => 'Ibadan',
            'state' => 'Oyo State',
            'subtitle' => '3 bedroom duplex',
            'type' => 'house',
            'bedrooms' => 3,
            'bathrooms' => 3,
            'floor_area_sqm' => 178,
            'image_url' => 'assets/images/listings/bodija-duplex-exterior.jpg',
            'image_alt' => 'Cream-coloured duplex exterior.',
            'images' => [
                'assets/images/listings/bodija-duplex-exterior.jpg',
                'assets/images/listings/bodija-duplex-front.jpg',
                'assets/images/listings/bodija-duplex-bedroom.jpg',
                'assets/images/listings/bodija-duplex-courtyard.jpg',
            ],
            'images_alt' => [
                'Cream-coloured duplex exterior.',
                'Yellow residential building exterior.',
                'Neutral-toned bedroom interior.',
                'Indoor courtyard with plants.',
            ],
            'sample_listing' => true,
            'description' => 'A three-bedroom rental home in Bodija, Ibadan, with exterior, bedroom and courtyard views. Confirm price, availability and property details before arranging a visit.',
            'short_description' => 'A three-bedroom duplex in the Bodija area of Ibadan.',
            'features' => ['Balcony', 'Parking', 'Air conditioning'],
        ],
    ];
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
