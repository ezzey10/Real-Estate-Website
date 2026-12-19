<?php
require ROOT.'/app/demo.php';
require ROOT.'/app/Listing.php';
require ROOT.'/routes/accounts.php';
require ROOT.'/routes/properties.php';
require ROOT.'/routes/admin.php';
require ROOT.'/routes/chat.php';
require ROOT.'/routes/contact.php';

if ($development) {
    require ROOT.'/tools/setup.php';
    $router->add('GET', '/setup', 'setup');
    $router->add('POST', '/setup', 'setup');
}

// Each public page only needs an address, file, title and description.
$router->pages([
    '/about'=>['about','About us',"Get to know the team behind {$site['name']}."],
    '/faq'=>['faq','Common questions','Help with browsing, fees and contacting an advertiser.'],
    '/how-it-works'=>['how-it-works','How it works','Find or advertise a property.'],
    '/contact'=>['contact','Contact us','Ask the team a question.'],
    '/safety'=>['safety','Safety tips','Plan a property inspection.'],
    '/terms'=>['terms','Terms of use','Terms for using the site.'],
    '/privacy'=>['privacy','Privacy','How we handle your information.'],
]);
$router->pages([
    '/dashboard'=>['dashboard','Dashboard','Your account overview.'],
    '/account/verification'=>['account/verification','Verification','Your advertiser application.'],
    '/notifications'=>['notifications','Notifications','Your updates.'],
], 'member');
