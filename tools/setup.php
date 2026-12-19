<?php
// Included only by the local setup route.
function prepareDatabase(): void
{
    global $local;
    $name = $local['database'];
    if (!preg_match('/^[a-z0-9_]+$/iD', $name)) throw new RuntimeException('Invalid database name');
    db(true)->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    foreach (glob(ROOT.'/database/*.sql') as $file) db()->exec(file_get_contents($file));

    // Keep the existing IDs, indexes and passwords on older installations.
    foreach (['users'=>'user_id', 'properties'=>'property_id', 'listings'=>'listing_id'] as $table=>$column) {
        $fields = db()->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array("demo_$column", $fields, true)) {
            db()->exec("ALTER TABLE `$table` CHANGE `demo_$column` `$column` VARCHAR(12) NULL");
        }
    }
}

function setup(): void
{
    if (!extension_loaded('pdo_mysql')) {
        page('setup', 'Local setup', ['message'=>'Enable pdo_mysql in the PHP settings in XAMPP, then restart Apache.']);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'GET') page('setup', 'Local setup');

    try {
        prepareDatabase();
        $admin = query("SELECT 1 FROM user_roles r JOIN users u ON r.user_id=u.id
            WHERE r.role='admin' AND u.user_id IS NULL LIMIT 1")->fetchColumn();
        $samples = [];
        foreach (records('users') as $person) {
            if (!query('SELECT 1 FROM users WHERE user_id=?', [$person['id']])->fetchColumn()) {
                $samples[] = $person;
            }
        }

        $errors = [];
        if (!$admin) {
            $name = trim(post('name'));
            $email = strtolower(trim(post('email')));
            $phone = phoneNumber(post('phone'));
            $errors = accountErrors($name, $email, $phone, post('password'));
        }
        if ($samples && !validPasswordLength(post('sample'))) {
            $errors['sample'] = 'Use 10 to 72 characters.';
        }
        if (!$admin && $samples && post('sample') === post('password') && post('sample') !== '') {
            $errors['sample'] = 'Use a different password for the samples.';
        }
        if ($errors) {
            if (!post('save')) $errors = [];
            page('setup', 'Local setup', compact('admin','samples','errors'));
        }

        if (!$admin) createAccount($name, $email, $phone, post('password'), ['admin']);
        foreach ($samples as $person) {
            createAccount($person['display_name'], $person['contact']['email'], null,
                post('sample'), $person['roles'], $person);
        }
        redirect('/login', 'Setup complete. Sign in with your existing or new account.');
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $message = $error->getCode() === '23000'
            ? 'This email or phone number is already in use. Try another.'
            : 'Start MySQL in XAMPP and check your database settings in config/local.php.';
        page('setup', 'Local setup', compact('message'));
    }
}
