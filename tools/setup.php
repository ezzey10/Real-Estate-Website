<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/../app/bootstrap.php';
require ROOT.'/app/auth.php';

function ask(string $label): string
{
    echo $label.' ';
    return trim((string)fgets(STDIN));
}

try {
    $name = $site['database'];
    if (!preg_match('/^[a-z0-9_]+$/iD',$name)) exit("Check database name.\n");
    db(true)->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    foreach (glob(ROOT.'/database/*.sql') as $file) db()->exec(file_get_contents($file));
    echo "Database $name is ready.\n";
    if (!query("SELECT 1 FROM user_roles r JOIN users u ON r.user_id=u.id WHERE r.role='admin' AND u.demo_user_id IS NULL")->fetchColumn()) {
        echo "Set up the first administrator. Use a local password. Input is visible.\n";
        $admin = ask('Full name');
        $email = strtolower(ask('Email'));
        $phone = phoneNumber(ask('Nigerian mobile'));
        $pass = ask('Password (10 to 72 characters)');
        $errors = accountErrors($admin,$email,$phone,$pass);
        if ($errors) exit(implode("\n",$errors)."\nRun setup again.\n");
        createAccount($admin,$email,$phone,$pass,['admin']);
    }
    if ($development && is_file(ROOT.'/storage/data/users.json')) {
        $people = json_decode(file_get_contents(ROOT.'/storage/data/users.json'),true,512,JSON_THROW_ON_ERROR);
        $demoPassword = null;
        foreach ($people as $person) {
            if (query('SELECT 1 FROM users WHERE demo_user_id=?',[$person['id']])->fetchColumn()) continue;
            $demoPassword ??= ask('Choose a separate password for the fictional accounts (10 to 72 characters)');
            if (strlen($demoPassword)<10 || strlen($demoPassword)>72) exit("Check password length. Run setup again.\n");
            createAccount($person['display_name'],$person['contact']['email'],null,$demoPassword,$person['roles'],$person);
        }
        echo "Use demo7@example.invalid for the agent or demo8@example.invalid for the reviewer.\n";
    }
    echo "Setup complete.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Setup stopped. Check MySQL, the local configuration and duplicate accounts.\n".$e->getMessage()."\n");
    exit(1);
}
