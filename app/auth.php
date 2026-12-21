<?php
function currentUser(): ?array
{
    if (empty($_SESSION['uid'])) return null;
    $person = User::find($_SESSION['uid']);
    if (!$person || $person['status'] !== 'active') {
        unset($_SESSION['uid']);
        return null;
    }
    unset($person['password_hash']);
    return $person;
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
    return $length >= 10 && $length <= 72 && strpos($password, chr(0)) === false;
}

function signIn(string $id, string $target): void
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
