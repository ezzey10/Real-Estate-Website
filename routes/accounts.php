<?php
require ROOT.'/app/profile.php';
foreach (['GET','POST'] as $verb) {
    $router->add($verb, '/register', function () { registration(false); });
    $router->add($verb, '/admin/users/new', function () { registration(true); }, 'admin');
    $router->add($verb, '/login', 'login');
    if ($development) {
        $router->add($verb, '/forgot-password', 'forgotPassword');
        $router->add($verb, '/reset-password', 'resetPassword');
    }
}
$router->add('POST','/logout',function () {
    clearTrial();
    $_SESSION = [];
    session_destroy();
    setcookie(session_name(), '', time()-3600, BASE.'/');
    redirect('/signed-out');
}, 'member');

$router->add('GET', '/signed-out', function () {
    global $user;
    if ($user) redirect('/dashboard');
    page('auth/signed-out', 'Signed out');
});
$router->add('GET','/account','profile', 'member');
$router->add('POST','/account','saveProfile','member');
$router->add('GET','/account/photo','servePhoto','member');
$router->add('POST','/account/reset',function () {
    clearTrial();
    redirect('/account','Sample changes cleared.');
},'member');

function registration(bool $admin): void
{
    global $user, $method;
    if ($user && !$admin) redirect('/account');
    $errors = [];
    if ($method === 'POST') {
        $name = trim(post('name'));
        $email = strtolower(trim(post('email')));
        $phone = phoneNumber(post('phone'));
        $pass = post('password');
        $errors = accountErrors($name,$email,$phone,$pass);
        if (!$errors) {
            try {
                $id = createAccount($name, $email, $phone, $pass, [$admin ? 'admin' : 'seeker'],
                    [], $admin ? $user['id'] : null);
                if ($admin) redirect('/admin','Administrator added.');
                signIn($id, $_SESSION['return'] ?? '/account');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') throw $e;
                $errors['email'] = 'An account already uses this email or phone number.';
            }
        }
    }
    page($admin ? 'admin/create-admin' : 'auth/register',$admin ? 'Create admin' : 'Create your account',compact('errors','admin'));
}

function login(): void
{
    global $method, $user, $development;
    if ($user) redirect('/dashboard');
    $errors = [];
    if ($method === 'POST') {
        $login = trim(post('login'));
        $recent = array_filter($_SESSION['failed'] ?? [], function ($time) { return $time > time()-60; });
        if (count($recent) >= 6) {
            $errors['login'] = 'Wait a minute before trying again.';
        } else {
            $row = query('SELECT id,password_hash,status,user_id FROM users WHERE email=? OR phone=?',
                [strtolower($login), phoneNumber($login)])->fetch();
            $verified = $row && ($development || !$row['user_id'])
                && password_verify(post('password'), $row['password_hash']);
            if ($verified && $row['status'] === 'active') {
                $admin = query("SELECT 1 FROM user_roles WHERE user_id=? AND role='admin'",[$row['id']])->fetchColumn();
                signIn($row['id'], $_SESSION['return'] ?? ($admin ? '/admin' : '/dashboard'));
            }
            $recent[] = time();
            $_SESSION['failed'] = $recent;
            $errors['login'] = $verified && $row['status'] === 'suspended'
                ? 'Account Suspended, contact support'
                : 'Check your sign-in details.';
        }
    }
    page('auth/login','Sign in',compact('errors'));
}

// Local walkthrough only. The sample link is tied to this browser session.
function forgotPassword(): void
{
    global $user, $method;
    if ($user) redirect('/account');

    $errors = [];
    if ($method === 'POST') {
        $email = trim(post('email'));
        if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } else {
            $_SESSION['reset_preview'] = [
                'key' => bin2hex(random_bytes(24)),
                'expires' => time() + 900,
            ];
            redirect('/forgot-password?preview=1');
        }
    }

    $preview = $_SESSION['reset_preview'] ?? null;
    $key = null;
    if (isset($_GET['preview']) && $preview && $preview['expires'] > time()) {
        $key = $preview['key'];
    }
    page('auth/forgot', 'Forgot password', compact('errors', 'key'));
}

function resetPassword(): void
{
    global $user, $method;
    if ($user) redirect('/account');

    $preview = $_SESSION['reset_preview'] ?? null;
    $key = $method === 'POST' ? post('key') : ($_GET['key'] ?? '');
    if (!$preview || $preview['expires'] <= time() || !is_string($key) || !hash_equals($preview['key'], $key)) {
        page('auth/reset', 'Request a new link', ['invalid'=>true]);
    }

    $errors = [];
    if ($method === 'POST') {
        $password = post('password');
        if (!validPasswordLength($password)) {
            $errors['password'] = 'Use 10 to 72 characters.';
        } elseif ($password !== post('confirmation')) {
            $errors['confirmation'] = 'The passwords don’t match. Enter them again.';
        } else {
            unset($_SESSION['reset_preview']);
            redirect('/login', 'Preview complete. Your password is unchanged.');
        }
    }
    page('auth/reset', 'Reset password', compact('errors', 'key'));
}
