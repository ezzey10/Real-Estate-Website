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
        $limit = (int)($filters['max_rent'] ?? 0);
        $result = [];
        foreach (records('listings') as $item) {
            if (!self::visible($item)) continue;
            if ($purpose && $purpose !== $item['purpose']) continue;
            if (!empty($filters['type']) && $filters['type'] !== $item['type']) continue;
            if (!empty($filters['area']) && strcasecmp($filters['area'],$item['neighbourhood'])) continue;
            if (!empty($filters['beds']) && $item['bedrooms'] !== (int)$filters['beds']) continue;
            $price = $item['rent_naira'] ?? $item['sale_naira'];
            if ($limit > 0 && $price > $limit) continue;
            $result[] = $item;
        }
        return $result;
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
