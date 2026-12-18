<?php
return [
    'name' => 'Warri Homes',
    'database' => 'warri_local',
    'css' => '/assets/css/warri.css',
    'post' => true,
    'menu' => [
        'Properties'=>['All properties'=>'/properties','Rent'=>'/properties?purpose=rent',
            'Buy'=>'/properties?purpose=buy','Land'=>'/properties?type=land','Shops'=>'/properties?type=shop'],
        'Find an agent'=>'/agents',
        'Help'=>['How it works'=>'/how-it-works','FAQ'=>'/faq','Safety tips'=>'/safety','Contact'=>'/contact'],
    ],
    'footer' => ['About'=>'/about','Contact'=>'/contact','FAQ'=>'/faq','Safety'=>'/safety','Privacy'=>'/privacy','Terms'=>'/terms'],
    'mobile' => ['/'=>['house','Home'],'/saved'=>['heart','Saved'],'/dashboard/listings/new'=>['plus','Post'],
        '/messages'=>['message-circle','Chat'],'/account'=>['user','Me']],
    'account' => ['/dashboard'=>'Overview','/dashboard/listings'=>'My listings','/account/verification'=>'Verification',
        '/saved'=>'Saved homes','/messages'=>'Messages','/notifications'=>'Notifications','/account'=>'My account'],
    'admin' => ['/admin'=>'Overview','/admin/listings'=>'Listing reviews','/admin/verifications'=>'Verification',
        '/admin/users'=>'People','/admin/users/new'=>'Create admin','/admin/company/new'=>'Company posts',
        '/admin/reports'=>'Reports','/admin/locations'=>'Locations','/admin/analytics'=>'Statistics','/admin/activity'=>'Activity'],
];
