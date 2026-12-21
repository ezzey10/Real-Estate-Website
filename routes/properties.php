<?php
$router->add('GET','/',function () {
    page('home','Homes in Warri',['offers'=>Listing::search()],
    'Browse homes, land and commercial property in Warri and nearby areas.');
});

$router->add('GET','/properties',function(){
    $filters = array_filter($_GET,'is_string');
    $offers = Listing::search($filters);
    page('properties/index','Browse properties',compact('offers','filters'));
});

$router->add('GET','/properties/{slug}',function($slug){
    foreach (Listing::search() as $offer) {
        if ($slug !== $offer['slug']) continue;
        $messageUrl = '/messages/new/'.$offer['id'];
        page('properties/show',$offer['title'].' in '.$offer['neighbourhood'],compact('offer','messageUrl'),$offer['description']);
    }
    problem();
});

$router->add('GET','/saved',function(){
    $ids = savedIds();
    $offers = array_filter(Listing::search(),function ($offer) use ($ids) {
        return in_array($offer['id'], $ids, true);
    });
    page('saved','Saved homes',compact('offers'));
},'member');

function savedIds(): array
{
    return array_column(mine('favourites'),'listing_id');
}

$router->add('POST','/saved/{id}',function($id){
    $offer = record('listings',$id);
    if (!$offer || !Listing::visible($offer)) problem();
    $rows = records('favourites');
    $remove = false;
    foreach ($rows as $key => $row) {
        if ($row['user_id'] === localId() && $row['listing_id'] === $id) {
            unset($rows[$key]);
            $remove = true;
        }
    }
    if (!$remove) $rows[] = ['user_id'=>localId(), 'listing_id'=>$id];
    saveRecords(['favourites'=>array_values($rows)]);
    $back = post('back');
    if (!preg_match('~^/(?:saved|properties(?:/[a-z0-9-]+)?)?(?:\?[^\r\n]*)?$~D',$back)) $back='/saved';
    redirect($back,$remove?'Removed from saved homes.':'Property saved.');
},'member');

$router->add('GET','/agents',function () { page('agents/index','Find an agent'); });
$router->add('GET','/agents/{slug}',function($slug){
    foreach (records('users') as $person) {
        $agent = $person['agent_profile'];
        if (!$agent || $agent['slug']!==$slug || !Listing::approved($person['id'],'agent')) continue;
        $joined = date('F Y',strtotime($person['joined_on']));
        $offers = array_filter(Listing::search(),function ($offer) use ($person) {
            return $offer['advertiser_id'] === $person['id'] && $offer['advertiser_role'] === 'agent';
        });
        page('agents/show',$agent['public_name'],compact('agent','joined','offers'));
    }
    problem();
});

$router->pages([
    '/dashboard/listings'=>['listings/index','My listings','Your offers and drafts.'],
    '/dashboard/listings/new'=>['listings/new','Post property','Prepare a property listing.'],
],'member');

function ownOffer(string $id): array
{
    global $user;
    $offer = record('listings',$id);
    if (!$offer || $offer['advertiser_id'] !== localId()) problem();
    return $offer;
}

$router->add('GET','/dashboard/listings/{id}/preview',function($id){
    page('listings/preview','Listing preview',['offer'=>ownOffer($id)]);
},'member');

$router->add('GET','/dashboard/listings/{id}/edit',function($id){
    $offer = ownOffer($id);
    if (!in_array($offer['status'],['draft','changes_requested'],true)) problem(403);
    page('listings/edit','Edit draft',compact('offer'));
},'member');

$router->add('POST','/dashboard/listings/{id}/edit',function($id){
    $offer = ownOffer($id);
    if (!in_array($offer['status'],['draft','changes_requested'],true)) problem(403);
    if (trim(post('title')) !== '') saveRecords(['listings'=>updatedRows('listings',$id,['title'=>trim(post('title'))])]);
    redirect('/dashboard/listings','Draft updated.');
},'member');

$router->add('POST','/dashboard/listings/new',function(){
    $title = trim(post('title'));
    $area = trim(post('area'));
    if (!$title || !$area) redirect('/dashboard/listings/new','Add a title and area.');
    $items = records('listings');
    $items[] = [
        'id'=>'D'.bin2hex(random_bytes(5)), 'advertiser_id'=>localId(),
        'advertiser_role'=>hasRole('agent')?'agent':'owner', 'title'=>$title,
        'neighbourhood'=>$area, 'type'=>'flat', 'purpose'=>'rent', 'status'=>'draft',
        'description'=>'Draft awaiting details.', 'rent_naira'=>null,'period'=>'year',
        'bedrooms'=>null,'agency_naira'=>null,'agreement_naira'=>null,
        'refundable_deposit_naira'=>null,'inspection_naira'=>null,'inspection_credited'=>false,
    ];
    saveRecords(['listings'=>$items]);
    redirect('/dashboard/listings','Draft saved.');
},'member');
