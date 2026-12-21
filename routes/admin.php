<?php
$router->pages([
    '/admin'=>['admin/index','Admin overview','Manage this site.'],
    '/admin/listings'=>['admin/listings','Listing reviews','Review submissions.'],
    '/admin/verifications'=>['admin/verifications','Verification','Review applications.'],
    '/admin/reports'=>['admin/reports','Reports','Reported activity.'],
    '/admin/company/new'=>['admin/company-new','Company listing','Company offers.'],
    '/admin/locations'=>['admin/locations','Locations','Manage areas.'],
    '/admin/analytics'=>['admin/analytics','Statistics','Listing totals.'],
],'admin');

$router->add('GET','/admin/users',function(){
    $people = array_slice(array_reverse(records('users')),0,50);
    page('admin/users','People',compact('people'),'Account management.');
},'admin');

$router->add('GET','/admin/activity',function(){
    $visits = array_slice(array_reverse(records('report_access')),0,50);
    page('admin/activity','Evidence access',compact('visits'),'Recent views of reported conversations.');
},'admin');

$router->add('GET','/admin/listings/{id}',function($id){
    $offer = record('listings',$id);
    if (!$offer || $offer['status']!=='pending') problem();
    page('admin/review','Review listing',compact('offer'));
},'admin');

$router->add('POST','/admin/listings/{id}/decision',function($id){
    $offer = record('listings',$id);
    if (!$offer || $offer['status']!=='pending' || (string)$offer['revision']!==post('revision')) problem();
    $approve = post('decision')==='approve';
    $feedback = trim(post('feedback'));
    if (!$approve && !$feedback) redirect('/admin/listings/'.$id,'Tell the advertiser what to change.');
    if ($approve && !Listing::approved($offer['advertiser_id'],$offer['advertiser_role'])) problem(403);
    $status = $approve ? 'published' : 'changes_requested';
    $changes['listings'] = updatedRows('listings',$id,[
        'status'=>$status,'published_at'=>$approve?date('c',demoTime()):null,
        'expires_at'=>$approve?date('c',demoTime()+30*86400):null,
    ]);
    foreach (records('reviews') as $review) {
        if ($review['listing_id']===$id && $review['revision']===$offer['revision']) {
            $changes['reviews'] = updatedRows('reviews',$review['id'],['status'=>$status,'feedback'=>$feedback,'reviewer_id'=>localId()]);
        }
    }
    saveRecords($changes);
    redirect('/admin/listings','Review saved.');
},'admin');

$router->add('GET','/admin/reports/{id}',function($id){
    $report = record('reports',$id);
    if (!$report || $report['assigned_to'] !== localId() || $report['status'] !== 'open') problem(403);
    $thread = null;
    if ($report['conversation_id'] && !$report['listing_id']) {
        $thread = record('conversations',$report['conversation_id']);
        $visits = records('report_access');
        $visits[] = ['report_key'=>$id, 'reviewer_id'=>localId(), 'viewed_at'=>date('c')];
        saveRecords(['report_access'=>$visits]);
    }
    page('admin/report','Report details',compact('report','thread'));
},'admin');
