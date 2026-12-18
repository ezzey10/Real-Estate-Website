<?php
$links = $site['account'];
$applications = mine('verifications');
if (hasRole('admin')) {
    unset($links['/dashboard/listings'], $links['/account/verification']);
} elseif (hasRole('company')) {
    $links['/dashboard/listings'] = 'Company listings';
    unset($links['/account/verification']);
} else {
    if (!hasRole('agent') && !hasRole('owner')) {
        $links['/dashboard/listings'] = 'My drafts';
        $links['/account/verification'] = $applications ? 'Application status' : 'Advertiser verification';
    }
    if (hasRole('agent')) {
        $agent = record('users', localId())['agent_profile'] ?? null;
        if ($agent && Listing::approved(localId(), 'agent')) {
            $links['/agents/'.$agent['slug']] = 'Public agent profile';
        }
    }
}
?>
<div class="wrap workspace">
    <?php require ROOT.'/views/partials/sidebar.php' ?>
    <section class="work"><?php require $content ?></section>
</div>
