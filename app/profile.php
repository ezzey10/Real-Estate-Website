<?php
function profile(string $error = ''): void
{
    global $user;
    $sample = $user['user_id'] ? record('users',$user['user_id']) : null;
    page('account/index','My account',compact('error','sample'));
}

function clearTrial(): void
{
    $file = $_SESSION['trial']['profile']['photo'] ?? '';
    if ($file) @unlink(ROOT.'/storage/uploads/'.$file);
    unset($_SESSION['trial']);
}

function servePhoto(): void
{
    global $user;
    $file = ROOT.'/storage/uploads/'.$user['photo'];
    if (!$user['photo'] || !is_file($file)) problem();
    header('Content-Type: '.mime_content_type($file));
    readfile($file);
    exit;
}

function saveProfile(): void
{
    global $user, $development;
    $name = trim(post('name'));
    $area = trim(post('area'));
    if (!$name || strlen($name)>100 || strlen($area)>80) profile('Check your name and area.');
    $photo = $user['photo'];
    if (post('remove') === '1') {
        $photo = null;
    } elseif (isset($_FILES['picture']) && $_FILES['picture']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = $_FILES['picture'];
        if ($upload['error'] || $upload['size'] > 2097152) profile('Choose a file under 2 MB.');
        $info = @getimagesize($upload['tmp_name']);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
            || $info[0]*$info[1] > 20000000) profile('Choose a JPEG, PNG or WebP image up to 20 megapixels.');
        $folder = ROOT.'/storage/uploads';
        if (!is_dir($folder) && is_writable(dirname($folder))) mkdir($folder,0700,true);
        if (!is_writable($folder)) {
            profile($development ? 'Give Apache write access to storage/uploads and try again.' : 'Could not store the photo.');
        }
        if ($user['user_id']) {
            foreach (glob($folder.'/trial-*') as $stale) {
                if (filemtime($stale) < time() - 86400) @unlink($stale);
            }
        }
        $photo = ($user['user_id'] ? 'trial-' : '').bin2hex(random_bytes(20));
        if (!move_uploaded_file($upload['tmp_name'],$folder.'/'.$photo)) profile('Could not store the photo.');
    }
    if ($user['user_id']) {
        $_SESSION['trial']['profile'] = compact('name','area','photo');
        $_SESSION['trial']['email_new_message'] = post('email_new_message') === '1';
    } else {
        query('UPDATE users SET name=?, area=?, photo=? WHERE id=?',[$name,$area,$photo,$user['id']]);
    }
    if ($user['photo'] && $photo !== $user['photo']) @unlink(ROOT.'/storage/uploads/'.$user['photo']);
    redirect('/account','Profile saved.');
}
