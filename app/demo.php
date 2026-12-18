<?php
// Local preview data. File names come from our PHP code, never from a URL.
function records(string $table): array
{
    global $development;
    static $original = [];
    if (!$development) return [];
    if (isset($_SESSION['trial']['data'][$table])) return $_SESSION['trial']['data'][$table];
    if (!isset($original[$table])) {
        $file = ROOT.'/storage/data/'.$table.'.json';
        if (!is_readable($file)) throw new RuntimeException("Cannot read $table");
        $original[$table] = json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR);
    }
    return $original[$table];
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
    return $user ? ($user['demo_user_id'] ?? 'local-'.$user['id']) : null;
}

function mine(string $table, string $key = 'user_id'): array
{
    $id = localId();
    if (!$id) return [];
    return array_values(array_filter(records($table),fn($row) => $row[$key] === $id));
}

function setTrial(string $table, array $rows): void
{
    global $development;
    if (!$development) problem(403);
    $_SESSION['trial']['data'][$table] = array_values($rows);
}

function changeRecord(string $table,string $id,array $fields): void
{
    $rows = records($table);
    foreach ($rows as $key=>$row) {
        if ($row['id'] === $id) {
            $rows[$key] = array_replace($row,$fields);
            setTrial($table,$rows);
            return;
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
