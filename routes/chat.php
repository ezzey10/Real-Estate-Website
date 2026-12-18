<?php
$router->pages(['/messages'=>['chat/index','Messages','Your inbox.']],'member');

function chatPerson(string $id): array
{
    global $user;
    if ($id === localId()) return $user;
    $person = record('users', $id);
    return ['name' => $person['display_name'] ?? 'Member'];
}

function myThreads(): array
{
    $id = localId();
    return array_filter(records('conversations'),function($thread) use ($id){
        $offer = record('listings',$thread['listing_id']);
        return $offer && ($thread['seeker_id']===$id || $offer['advertiser_id']===$id);
    });
}

$router->add('GET','/messages/new/{listing}',function($listing){
    $offer = record('listings',$listing);
    if (!$offer || !Listing::visible($offer)) problem();
    if ($offer['advertiser_id']===localId()) redirect('/messages','This is your own listing.');
    foreach (myThreads() as $thread) {
        if ($thread['listing_id']===$listing) redirect('/messages/'.$thread['id']);
    }
    page('chat/thread','New conversation',['offer'=>$offer,'thread'=>null]);
},'member');

$router->add('GET','/messages/{id}',function($id){
    foreach (myThreads() as $thread) {
        if ($thread['id'] !== $id) continue;
        $offer = record('listings',$thread['listing_id']);
        page('chat/thread','Conversation',compact('offer','thread'));
    }
    problem();
},'member');

// Session-only messages for layout work. Both people will share a database thread later.
$router->add('POST','/messages/send/{listing}',function($listing){
    global $user;
    $offer = record('listings',$listing);
    if (!$offer || !Listing::visible($offer)) problem();
    if (!$user['email_verified_at'] || !$user['phone_verified_at']) problem(403);
    $threads = records('conversations');
    $body = trim(post('message'));
    if ($body==='' || strlen($body)>2000) redirect('/messages','Choose a shorter, non-empty message.');
    $id = post('thread');
    $found = false;
    foreach (myThreads() as $key=>$row) {
        if ($row['listing_id'] !== $listing) continue;
        if ($row['id']===$id || (!$id && $row['seeker_id']===localId())) {
            $found=true;
            $id=$row['id'];
            break;
        }
    }
    if (!$found) {
        if ($id || $offer['advertiser_id']===localId()) problem(403);
        $id = 'C'.bin2hex(random_bytes(5));
        $key = count($threads);
        $threads[] = ['id'=>$id,'listing_id'=>$listing,'seeker_id'=>localId(),'messages'=>[]];
    }
    $threads[$key]['messages'][] = ['id'=>bin2hex(random_bytes(5)),'sender_id'=>localId(),
        'sent_at'=>date('c'),'body'=>$body,'read'=>false];
    setTrial('conversations',$threads);
    redirect('/messages/'.$id);
},'member');
