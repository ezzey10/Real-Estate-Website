<?php
// Every card, private preview and detail page uses these same rules.
final class Listing
{
    public static function moveIn(array $offer): ?int
    {
        if ($offer['purpose'] !== 'rent' || $offer['rent_naira'] === null) return null;
        $total = $offer['rent_naira'] * $offer['periods_upfront'];
        foreach (['agency_naira','agreement_naira','refundable_deposit_naira'] as $key) {
            if ($offer[$key] === null) return null;
            $total += $offer[$key];
        }
        return $total;
    }

    public static function price(array $offer): string
    {
        if ($offer['status']==='draft' && empty($offer['rent_naira']) && empty($offer['sale_naira'])) return 'Price pending';
        return $offer['purpose'] === 'sale' ? naira($offer['sale_naira'])
            : naira($offer['rent_naira']).' / '.$offer['period'];
    }

    public static function approved(string $id, string $role): bool
    {
        $person = record('users',$id);
        if (!$person || $person['status'] !== 'active') return false;
        if ($role === 'company') return in_array('company',$person['roles'],true);
        foreach (records('verifications') as $check) {
            if ($check['user_id']===$id && $check['requested_role']===$role && $check['status']==='approved') return true;
        }
        return false;
    }

    public static function visible(array $offer): bool
    {
        return $offer['status']==='published' && strtotime($offer['expires_at'] ?? '') > demoTime()
            && self::approved($offer['advertiser_id'],$offer['advertiser_role']);
    }

    public static function search(array $filters=[]): array
    {
        $purpose = $filters['purpose'] ?? '';
        if ($purpose === 'buy') $purpose = 'sale';
        if (!in_array($purpose, ['rent', 'sale'], true)) $purpose = '';

        $query = trim(substr((string)($filters['q'] ?? ''), 0, 120));
        $area = trim((string)($filters['area'] ?? ''));
        $type = trim((string)($filters['type'] ?? ''));
        $minPrice = self::filterNumber($filters['min_price'] ?? null);
        $maxPrice = self::filterNumber($filters['max_price'] ?? $filters['max_rent'] ?? null);
        $minBedrooms = self::filterNumber($filters['beds'] ?? null);
        $sort = $filters['sort'] ?? 'newest';
        $result = [];

        foreach (records('listings') as $item) {
            if (!self::visible($item)) continue;
            if ($purpose && $purpose !== $item['purpose']) continue;
            if ($type && strcasecmp($type, $item['type'])) continue;
            if ($area && stripos($item['neighbourhood'], $area) === false) continue;

            if ($query) {
                $searchable = implode(' ', [
                    $item['title'],
                    $item['slug'],
                    $item['neighbourhood'],
                    $item['type'],
                    $item['id'],
                ]);
                if (stripos($searchable, $query) === false) continue;
            }

            if ($minBedrooms !== null
                && (!is_numeric($item['bedrooms'] ?? null) || (int)$item['bedrooms'] < $minBedrooms)) {
                continue;
            }

            $price = $item['rent_naira'] ?? $item['sale_naira'] ?? null;
            if ($minPrice !== null && (!is_numeric($price) || $price < $minPrice)) continue;
            if ($maxPrice !== null && (!is_numeric($price) || $price > $maxPrice)) continue;
            $result[] = $item;
        }

        if (in_array($sort, ['price_asc', 'price_desc'], true)) {
            $direction = $sort === 'price_asc' ? 1 : -1;
            usort($result, static function ($left, $right) use ($direction) {
                $leftPrice = (int)($left['rent_naira'] ?? $left['sale_naira'] ?? 0);
                $rightPrice = (int)($right['rent_naira'] ?? $right['sale_naira'] ?? 0);
                $priceOrder = $leftPrice <=> $rightPrice;
                if ($priceOrder !== 0) return $direction * $priceOrder;

                return strtotime($right['published_at'] ?? '') <=> strtotime($left['published_at'] ?? '');
            });
        } else {
            usort($result, static function ($left, $right) {
                return strtotime($right['published_at'] ?? '') <=> strtotime($left['published_at'] ?? '');
            });
        }

        return $result;
    }

    private static function filterNumber($value): ?int
    {
        if (is_int($value) && $value >= 0) return $value;
        if (!is_string($value) || !ctype_digit($value)) return null;
        return (int)$value;
    }

    public static function advertiser(array $offer): string
    {
        $person = record('users',$offer['advertiser_id']);
        global $site;
        if ($offer['advertiser_role'] === 'company') return $site['name'];
        if ($offer['advertiser_role'] === 'agent') return $person['agent_profile']['public_name'] ?? 'Agent';
        return $person['display_name'] ?? 'Owner';
    }
}
