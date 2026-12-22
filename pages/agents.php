<?php
$agents = ghostFindAgents();
?>

<section class="wrap page-section">
    <header class="page-heading">
        <p class="eyebrow">Juba RE agent directory</p>
        <h1>Find an agent</h1>
        <p>Browse public agent profiles and the areas they serve.</p>
    </header>

    <?php if ($agents === null): ?>
        <div class="empty-state" role="status">
            <h2>Agent profiles are not connected yet.</h2>
            <p>
                Public profiles will appear when the shared agent service is
                available. We don’t create sample agents or imply that a person
                represents Juba RE.
            </p>
        </div>
    <?php elseif (!$agents): ?>
        <div class="empty-state" role="status">
            <h2>No public agent profiles are available.</h2>
            <p>Please check back later.</p>
        </div>
    <?php else: ?>
        <div class="agent-grid">
            <?php foreach ($agents as $agent): ?>
                <?php
                if (!is_array($agent)) {
                    continue;
                }

                $name = $agent['name'] ?? null;
                $name = is_string($name) ? $name : 'Agent profile';
                $image = ghostImageUrl($agent['avatar_url'] ?? null);
                $initial = preg_match('/^./us', $name, $match) ? $match[0] : 'A';

                $agentAreas = $agent['areas'] ?? null;
                if (is_array($agentAreas)) {
                    $agentAreas = array_filter($agentAreas, 'is_string');
                } elseif (!empty($agentAreas)) {
                    $agentAreas = [(string)$agentAreas];
                } else {
                    $agentAreas = [];
                }

                $publicListingCount = $agent['public_listing_count'] ?? null;
                $hasPublicListingCount = is_numeric($publicListingCount);

                $email = $agent['public_email'] ?? '';
                $hasPublicEmail = !empty($email)
                    && filter_var($email, FILTER_VALIDATE_EMAIL);
                ?>

                <article class="agent-card">
                    <div class="agent-heading">
                        <?php if ($image): ?>
                            <img
                                class="agent-avatar"
                                src="<?= ghostEscape($image) ?>"
                                alt="<?= ghostEscape($name) ?>"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <div class="avatar-mark" aria-hidden="true">
                                <?= ghostEscape(strtoupper($initial)) ?>
                            </div>
                        <?php endif ?>

                        <div>
                            <h2><?= ghostEscape($name) ?></h2>
                            <?php if (!empty($agent['agency'])): ?>
                                <p><?= ghostEscape($agent['agency']) ?></p>
                            <?php endif ?>
                        </div>
                    </div>

                    <?php if ($agentAreas): ?>
                        <p>Serving <?= ghostEscape(implode(', ', $agentAreas)) ?></p>
                    <?php endif ?>

                    <?php if (!empty($agent['bio'])): ?>
                        <p><?= ghostEscape($agent['bio']) ?></p>
                    <?php endif ?>

                    <?php if ($hasPublicListingCount): ?>
                        <p class="meta-row">
                            <?= (int)$publicListingCount ?> public listings
                        </p>
                    <?php endif ?>

                    <?php if ($hasPublicEmail): ?>
                        <a class="pill-link" href="mailto:<?= ghostEscape($email) ?>">
                            Email agent
                        </a>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
