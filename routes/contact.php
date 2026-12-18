<?php
// Propeller owns delivery. Esther can edit the form independently.
$router->add('POST','/contact',function(){
    $errors = [];
    if (!trim(post('name'))) $errors['name'] = 'Enter your name.';
    if (!filter_var(post('email'),FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Check your email address.';
    if (!trim(post('message'))) $errors['message'] = 'Add a message.';
    if ($errors) page('contact','Contact us',compact('errors'));
    redirect('/contact','Your message is ready. Delivery is not connected yet.');
});
