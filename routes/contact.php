<?php
$router->add('POST','/contact',function(){
    $errors = [];
    if (!trim(post('name'))) $errors['name'] = 'Enter your name.';
    if (!filter_var(post('email'),FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Check your email address.';
    if (!trim(post('message'))) $errors['message'] = 'Add a message.';
    if ($errors) page('contact','Contact us',compact('errors'));
    $requests = records('contact_requests');
    $requests[] = ['name'=>trim(post('name')), 'email'=>post('email'),
        'message'=>trim(post('message')), 'sent_at'=>date('c')];
    saveRecords(['contact_requests'=>$requests]);
    redirect('/contact','Message saved locally.');
});
