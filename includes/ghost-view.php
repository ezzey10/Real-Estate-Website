<?php
function ghostEscape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function ghostImageUrl($value): string
{
    if (!is_string($value)) {
        return '';
    }

    $url = trim($value);
    if ($url === '' || strpos($url, '//') === 0) {
        return '';
    }

    $scheme = parse_url($url, PHP_URL_SCHEME);
    if ($scheme !== null && !in_array(strtolower($scheme), ['http', 'https'], true)) {
        return '';
    }

    return $url;
}

function ghostMoney(?int $amount): string
{
    if ($amount === null) {
        return 'Price to be confirmed';
    }

    return '₦' . number_format($amount);
}

function ghostPropertyPrice(array $property): string
{
    if (in_array(($property['purpose'] ?? ''), ['sale', 'buy'], true)) {
        $amount = $property['sale_naira'] ?? null;
        $salePrice = is_numeric($amount) ? (int)$amount : null;

        return ghostMoney($salePrice);
    }

    $amount = $property['rent_naira'] ?? null;
    $rentPrice = is_numeric($amount) ? (int)$amount : null;
    $period = $property['period'] ?? '';
    $formattedPrice = ghostMoney($rentPrice);

    if ($rentPrice !== null && in_array($period, ['year', 'month', 'week'], true)) {
        return $formattedPrice . ' / ' . $period;
    }

    return $formattedPrice;
}

function ghostPropertyLocation(array $property): string
{
    $locationValues = [
        $property['neighbourhood'] ?? '',
        $property['city'] ?? '',
        $property['state'] ?? '',
    ];
    $parts = [];

    foreach ($locationValues as $value) {
        if (!is_string($value) || trim($value) === '') {
            continue;
        }

        $parts[] = $value;
    }

    return implode(', ', array_unique($parts));
}

function ghostComponent(string $name, array $data = []): void
{
    $path = __DIR__ . '/components/' . $name . '.php';

    if (!is_file($path)) {
        throw new RuntimeException('Missing page component.');
    }

    extract($data, EXTR_SKIP);
    require $path;
}
