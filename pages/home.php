<?php
$properties = ghostSearchProperties(['sort' => 'newest']);

if ($properties === null) {
    $properties = jubaAvailableProperties();
}

$featuredProperties = [];
$propertyTypes = [];

foreach ($properties as $property) {
    if (!is_array($property)) {
        continue;
    }

    if (!empty($property['is_featured'])) {
        $featuredProperties[] = $property;
    }

    $type = $property['type'] ?? null;
    if (!is_string($type) || trim($type) === '') {
        continue;
    }

    $type = strtolower(trim($type));
    $propertyTypes[$type] = ucfirst(str_replace('_', ' ', $type));
}

$homeProperties = array_slice($featuredProperties ?: $properties, 0, 3);
asort($propertyTypes);
?>

<section class="hero" aria-labelledby="hero-title">
    <video class="hero-video" muted playsinline preload="auto" aria-hidden="true"></video>
    <video class="hero-video" muted playsinline preload="auto" aria-hidden="true"></video>

    <div class="wrap hero-inner">
        <div class="hero-copy">
            <h1 id="hero-title">
                <span class="hero-title-full">Find the place that fits what’s next.</span>
                <span class="hero-title-mobile">Find your next place.</span>
            </h1>
            <p>Search homes to rent or buy in Warri, Delta State.</p>
            <a class="hero-link" href="index.php?p=listings">
                Browse properties <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    <script defer src="assets/js/hero-video.js?v=4"></script>
</section>

<section
    class="wrap page-section home-properties"
    aria-labelledby="home-properties-title"
>
    <div class="section-title">
        <div>
            <p class="eyebrow">Find your next chapter</p>
            <h2 class="section-heading-title" id="home-properties-title">
                Homes with a little more room to be you.
            </h2>
            <p class="section-intro">
                Explore a few places you might love coming home to.
            </p>
        </div>
        <a class="pill-link" href="index.php?p=listings">View all homes</a>
    </div>

    <?php if (!$homeProperties): ?>
        <div class="empty-state" role="status">
            <h2>No current properties</h2>
            <p>There are no public listings to show right now.</p>
        </div>
    <?php else: ?>
        <div class="property-grid">
            <?php foreach ($homeProperties as $property): ?>
                <?php
                ghostComponent('property-card', [
                    'property' => $property,
                    'variant' => 'home',
                ]);
                ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>

<section class="page-section bg-tint home-discovery" aria-labelledby="discovery-title">
    <div class="wrap">
        <div class="section-title">
            <div>
                <p class="eyebrow">Find your way</p>
                <h2 class="section-heading-title" id="discovery-title">
                    Start with what you need.
                </h2>
                <p class="section-intro">
                    Choose a direction, then narrow your search by area and property details.
                </p>
            </div>
        </div>

        <div class="home-pathways">
            <a class="home-pathway" href="index.php?p=listings&amp;purpose=sale">
                <span class="home-pathway-kicker">01 / Buying</span>
                <span class="home-pathway-title">Find a place to call yours.</span>
                <span class="home-pathway-copy">Explore properties currently listed for sale.</span>
                <span class="home-pathway-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="home-pathway" href="index.php?p=listings&amp;purpose=rent">
                <span class="home-pathway-kicker">02 / Renting</span>
                <span class="home-pathway-title">Find a place for right now.</span>
                <span class="home-pathway-copy">Browse homes available to rent.</span>
                <span class="home-pathway-arrow" aria-hidden="true">↗</span>
            </a>
        </div>

        <?php if ($propertyTypes): ?>
            <div class="property-type-browse">
                <h3>Or browse by property type</h3>
                <div class="property-type-links">
                    <?php foreach ($propertyTypes as $type => $label): ?>
                        <a href="index.php?p=listings&amp;type=<?= rawurlencode($type) ?>">
                            <?= ghostEscape($label) ?>
                            <span aria-hidden="true">↗</span>
                        </a>
                    <?php endforeach ?>
                </div>
            </div>
        <?php endif ?>
    </div>
</section>

<section class="page-section home-guidance" aria-labelledby="guidance-title">
    <div class="wrap home-guidance-layout">
        <div class="home-guidance-intro">
            <p class="eyebrow">Make an informed move</p>
            <h2 class="section-heading-title" id="guidance-title">
                Take your time. Check the details.
            </h2>
            <p>
                Compare property details, ask questions, and arrange a viewing
                before deciding what feels right.
            </p>
            <p class="trust-note">
                Confirm availability and listing details, then have a qualified
                lawyer verify title before making a payment.
            </p>
            <a class="pill-link" href="index.php?p=listings">Explore properties</a>
        </div>

        <div class="home-guidance-steps">
            <article>
                <span>01</span>
                <div>
                    <h3>Compare what’s listed</h3>
                    <p>Review location, price, features and the details supplied.</p>
                </div>
            </article>
            <article>
                <span>02</span>
                <div>
                    <h3>Ask and inspect</h3>
                    <p>Speak with the advertiser and visit before making a decision.</p>
                </div>
            </article>
            <article>
                <span>03</span>
                <div>
                    <h3>Verify before payment</h3>
                    <p>Get independent legal advice on ownership and title documents.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="page-section home-faq" id="home-faq" aria-labelledby="home-faq-title">
    <div class="wrap home-faq-layout">
        <div class="home-faq-intro">
            <p class="eyebrow">Good to know</p>
            <h2 class="section-heading-title" id="home-faq-title">
                A few common questions.
            </h2>
            <p>Clear answers to help you browse with confidence.</p>
        </div>

        <div class="home-faq-list">
            <details>
                <summary>How do I find a property?</summary>
                <p>
                    Search by location, choose rent or buy, and use filters
                    to narrow the results.
                </p>
            </details>
            <details>
                <summary>Are the listing details verified?</summary>
                <p>
                    Confirm listing details with the advertiser. A listing is
                    not proof of ownership or title.
                </p>
            </details>
            <details>
                <summary>Are the images photographs of the property?</summary>
                <p>
                    Photos may be representative and might not show the exact
                    property. Confirm photos and details with the advertiser.
                </p>
            </details>
            <details>
                <summary>What should I do before paying?</summary>
                <p>
                    Visit the property and ask a qualified lawyer to verify
                    ownership and title documents before you pay.
                </p>
            </details>
            <details>
                <summary>Can I submit a property listing here?</summary>
                <p>
                    You can prepare a local preview, but it is not submitted
                    or saved while the advertiser service is disconnected.
                </p>
            </details>
        </div>
    </div>
</section>

<section class="page-section contact-wrap">
    <div class="wrap contact-panel">
        <div>
            <p class="eyebrow">For owners and agents</p>
            <h2>Have a property to share?</h2>
            <p>Organize the listing details in a clear browser preview.</p>
        </div>
        <div class="contact-action">
            <a class="pill-link" href="index.php?p=owner-add-property">
                Prepare a listing
            </a>
        </div>
    </div>
</section>
