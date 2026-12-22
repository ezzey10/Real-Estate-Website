<?php
require_once __DIR__ . '/includes/ghost-integrations.php';
require_once __DIR__ . '/includes/ghost-view.php';
require_once __DIR__ . '/includes/available-properties.php';

$pages = [

    // Public
    'home' => [
        'file' => 'pages/home.php',
        'title' => 'Home',
        'description' => 'Find homes, land and commercial property with Juba RE.',
    ],
    'listings' => [
        'file' => 'pages/listings.php',
        'title' => 'Properties',
        'description' => 'Search Juba RE properties in Warri, Delta State by purpose, price and neighbourhood.',
    ],
    'agents' => [
        'file' => 'pages/agents.php',
        'title' => 'Find an agent',
        'description' => 'Browse public property agent profiles.',
    ],
    'property' => [
        'file' => 'pages/property.php',
        'title' => 'Property Details',
        'description' => 'Review public listing details, property features and asking price.',
    ],
    'about' => [
        'file' => 'pages/about.php',
        'title' => 'About Juba RE',
        'description' => 'Learn about Juba RE and how it helps people find property.',
    ],
    'contact' => [
        'file' => 'pages/contact.php',
        'title' => 'Contact Us',
        'description' => 'Contact Us',
    ],

    // Seeker
    'account-favorites' => [
        'file' => 'pages/account/favorites.php',
        'title' => 'Saved homes',
        'description' => 'Return to your saved Juba RE properties.',
    ],
    'saved-homes' => [
        'file' => 'pages/account/favorites.php',
        'title' => 'Saved homes',
        'description' => 'Return to the properties you saved.',
    ],

    // Owner
    'owner-properties' => [
        'file' => 'pages/owner/properties.php',
        'title' => 'My Properties',
        'description' => 'Review your property listings and status updates.',
    ],
    'owner-add-property' => [
        'file' => 'pages/owner/add-property.php',
        'title' => 'Add Property',
        'description' => 'Prepare a property listing for the shared advertiser service.',
    ],
    'owner-listing-status' => [
        'file' => 'pages/owner/properties.php',
        'title' => 'Listing Status',
        'description' => 'Listing Status',
    ],
];

$p = $_GET['p'] ?? 'home';

if (!is_string($p) || !isset($pages[$p])) {
    http_response_code(404);
    echo 'Page not found';
    exit;
}

$page = $pages[$p];
$viewPath = __DIR__ . '/' . $page['file'];
$viewAvailable = is_file($viewPath);
$basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php');
$baseHref = rtrim($basePath, '/') . '/';
$ghostPageKeys = [
    'home',
    'listings',
    'agents',
    'property',
    'account-favorites',
    'saved-homes',
    'owner-properties',
    'owner-add-property',
    'owner-listing-status',
];
$usesGhostDesign = $viewAvailable && in_array($p, $ghostPageKeys, true);
if (!$viewAvailable) {
    http_response_code(501);
}

?>

<!doctype html>
<html lang="en-NG">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?php echo htmlspecialchars($baseHref, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="description" content="<?php echo htmlspecialchars($page['description'], ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8'); ?> · Juba RE</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400&display=swap" rel="stylesheet">
    <?php if ($usesGhostDesign): ?>
        <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <?php endif ?>
</head>
<body>
    <nav class="site-nav<?php echo $p === 'home' ? ' site-nav-hero' : ''; ?>" aria-label="Main navigation">
        <a class="site-brand" href="index.php?p=home">Juba RE</a>
        <details class="site-menu">
            <summary>Menu</summary>
            <div class="site-menu-links">
                <a href="index.php?p=home">Home</a>
                <a href="index.php?p=listings">Properties</a>
                <a href="index.php?p=account-favorites">Saved homes</a>
                <a href="index.php?p=home#home-faq">FAQs</a>
                <a href="index.php?p=about">About</a>
                <a href="index.php?p=contact">Contact us</a>
            </div>
        </details>
    </nav>

    <nav
        class="site-breadcrumb wrap<?php echo $p === 'home' ? ' site-breadcrumb-hero' : ''; ?>"
        aria-label="Breadcrumb"
    >
        <ol>
            <li><a href="index.php?p=home">Home</a></li>
            <?php if ($p !== 'home'): ?>
                <li>
                    <a
                        class="breadcrumb-previous"
                        href="<?= $p === 'property' ? 'index.php?p=listings' : 'index.php?p=home' ?>"
                    >Back</a>
                </li>
                <li aria-current="page"><?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?></li>
            <?php endif ?>
        </ol>
    </nav>

    <main>
        <?php if ($viewAvailable): ?>
            <?php include $viewPath; ?>
        <?php else: ?>
            <section class="route-unavailable wrap" role="status">
                <p class="eyebrow">Juba RE</p>
                <h1>This page is not connected yet.</h1>
                <p>The shared page or service for this route has not been added to this workspace.</p>
                <a class="pill-link" href="index.php?p=home">Return home</a>
            </section>
        <?php endif ?>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <div class="site-footer-main">
                <div class="site-footer-intro">
                    <a class="site-footer-brand" href="index.php?p=home">Juba RE</a>
                    <p>Find a place that fits what’s next.</p>
                </div>

                <nav class="site-footer-links" aria-label="Footer navigation">
                    <a href="index.php?p=home">Home</a>
                    <a href="index.php?p=listings">Properties</a>
                    <a href="index.php?p=home#home-faq">FAQs</a>
                </nav>

                <div class="site-footer-owner">
                    <p class="eyebrow">For owners and agents</p>
                    <a href="index.php?p=owner-add-property">
                        Prepare a listing <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <div class="site-footer-bottom">
                <p>© <?= date('Y') ?> Juba RE</p>
                <p>Confirm property details and verify ownership before payment.</p>
            </div>
        </div>
    </footer>
    <?php if ($usesGhostDesign): ?>
        <script defer src="assets/js/saved-homes.js?v=1"></script>
    <?php endif ?>
    <script>
        const siteMenu = document.querySelector(".site-menu");

        if (siteMenu) {
            document.addEventListener("click", (event) => {
                if (siteMenu.open && !siteMenu.contains(event.target)) {
                    siteMenu.open = false;
                }
            });
        }

        const previousPageLink = document.querySelector(".breadcrumb-previous");
        if (previousPageLink && document.referrer) {
            try {
                const previousPage = new URL(document.referrer);
                if (previousPage.origin === window.location.origin && previousPage.href !== window.location.href) {
                    previousPageLink.href = previousPage.pathname + previousPage.search + previousPage.hash;
                }
            } catch (error) {
                // Keep the in-app fallback link when the referrer is not a valid URL.
            }
        }
    </script>
</body>
</html>
