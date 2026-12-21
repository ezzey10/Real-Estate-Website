<?php
function profile(string $error = ''): void
{
    page('account/index','My account',compact('error'));
}

function servePhoto(): void
{
    global $user;
    if (empty($user['photo'])) problem();
    $file = ROOT.'/storage/uploads/'.$user['photo'];
    if (!is_file($file)) problem();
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
    $photo = $user['photo'] ?? null;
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
        $photo = bin2hex(random_bytes(20));
        if (!move_uploaded_file($upload['tmp_name'],$folder.'/'.$photo)) profile('Could not store the photo.');
    }
    $oldPhoto = $user['photo'] ?? null;
    $changes = [
        'display_name'=>$name, 'initials'=>initials($name), 'photo'=>$photo,
        'location'=>array_replace($user['location'], ['area'=>$area]),
        'preferences'=>array_replace($user['preferences'], ['email_new_message'=>post('email_new_message') === '1']),
    ];
    try {
        saveRecords(['users'=>updatedRows('users',$user['id'],$changes)]);
    } catch (RuntimeException $error) {
        if ($photo && $photo !== $oldPhoto) @unlink(ROOT.'/storage/uploads/'.$photo);
        throw $error;
    }
    if ($oldPhoto && $photo !== $oldPhoto) @unlink(ROOT.'/storage/uploads/'.$oldPhoto);
    redirect('/account','Profile saved.');
}
