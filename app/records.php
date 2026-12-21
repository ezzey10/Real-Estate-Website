<?php
function records(string $table): array
{
    global $store;
    return $store->all($table);
}

function saveRecords(array $changes): void
{
    global $store;
    $store->save($changes);
}

function record(string $table, string $id): ?array
{
    foreach (records($table) as $row) {
        if ($row['id'] === $id) return $row;
    }
    return null;
}

function localId(): ?string
{
    global $user;
    return $user['id'] ?? null;
}

function mine(string $table, string $key = 'user_id'): array
{
    $id = localId();
    if (!$id) return [];
    return array_values(array_filter(records($table),function ($row) use ($key, $id) {
        return $row[$key] === $id;
    }));
}

// Return the edited list so related changes can be saved together.
function updatedRows(string $table, string $id, array $fields): array
{
    $rows = records($table);
    foreach ($rows as $key => $row) {
        if ($row['id'] === $id) {
            $rows[$key] = array_replace($row, $fields);
            return $rows;
        }
    }
    problem();
}

function naira(?int $amount): string
{
    return $amount === null ? 'To be confirmed' : '₦'.number_format($amount);
}

function demoTime(): int
{
    return strtotime(records('demo')['as_of'] ?? 'now');
}
