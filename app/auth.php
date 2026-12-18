<?php
function currentUser(): ?array
{
    global $development;
    if (empty($_SESSION['uid'])) return null;
    $user = query('SELECT id,name,email,phone,status,photo,area,demo_user_id,email_verified_at,phone_verified_at,created_at
        FROM users WHERE id=?', [$_SESSION['uid']])->fetch();
    if (!$user || $user['status'] !== 'active' || ($user['demo_user_id'] && !$development)) {
        unset($_SESSION['uid'], $_SESSION['trial']);
        return null;
    }
    $user['roles'] = query('SELECT role FROM user_roles WHERE user_id=?', [$user['id']])->fetchAll(PDO::FETCH_COLUMN);
    if ($user['demo_user_id']) $user = array_replace($user, $_SESSION['trial']['profile'] ?? []);
    return $user;
}

function hasRole(string $role): bool
{
    global $user;
    return in_array($role, $user['roles'] ?? [], true);
}

function requireAccess(string $access): void
{
    global $user, $path;
    if (!$user) {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && preg_match('~^/[a-zA-Z0-9/_-]*$~D', $path)) {
            $_SESSION['return'] = $path;
        }
        redirect('/login');
    }
    if ($access !== 'member' && !hasRole($access)) problem(403);
}

function phoneNumber(string $value): ?string
{
    $number = preg_replace('/[ ()-]/', '', trim($value));
    if (!preg_match('/^(?:0|\+?234)([789][0-9]{9})$/D', $number, $m)) return null;
    return '+234'.$m[1];
}

function accountErrors(string $name, string $email, ?string $phone, string $password): array
{
    $errors = [];
    if ($name === '' || strlen($name) > 100) $errors['name'] = 'Enter your full name (up to 100 characters).';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190) $errors['email'] = 'Enter a valid email.';
    if (!$phone) $errors['phone'] = 'Use a Nigerian mobile number starting with 0 or +234.';
    if (!validPasswordLength($password)) $errors['password'] = 'Use 10 to 72 characters.';
    return $errors;
}

function validPasswordLength(string $password): bool
{
    $length = strlen($password);
    return $length >= 10 && $length <= 72 && !str_contains($password, chr(0));
}

function createAccount(string $name, string $email, ?string $phone, string $password,
    array $roles, array $sample = [], ?int $createdBy = null): int
{
    $db = db();
    $db->beginTransaction();
    try {
        $date = date('Y-m-d H:i:s');
        query('INSERT INTO users(name,email,phone,password_hash,status,demo_user_id,area,email_verified_at,phone_verified_at,created_by)
            VALUES (?,?,?,?,?,?,?,?,?,?)', [
            $name,$email,$phone,password_hash($password, PASSWORD_DEFAULT),$sample['status'] ?? 'active',
            $sample['id'] ?? null, $sample['location']['area'] ?? '',
            !empty($sample['contact']['email_verified']) ? $date : null,
            !empty($sample['contact']['phone_verified']) ? $date : null,
            $createdBy,
        ]);
        $id = (int)$db->lastInsertId();
        foreach ($roles as $role) query('INSERT INTO user_roles VALUES (?,?)', [$id,$role]);
        $db->commit();
        return $id;
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
}

function signIn(int $id, string $target): never
{
    session_regenerate_id(true);
    $_SESSION = ['uid'=>$id];
    redirect($target);
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/',trim($name));
    $letters = '';
    foreach (count($parts)>1 ? [$parts[0],end($parts)] : $parts as $word) {
        if (preg_match('/^./u',$word,$first)) $letters .= $first[0];
    }
    return strtoupper($letters);
}
