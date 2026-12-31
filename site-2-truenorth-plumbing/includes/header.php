<?php
$current_page = basename($_SERVER['PHP_SELF']);
$page_title   = $page_title ?? SITE_NAME . ' | ' . SITE_TAGLINE;
$page_desc    = $page_desc ?? '24/7 licensed plumbing, drain clearing, water heaters, and HVAC repair in Vancouver, Burnaby, Surrey & North Shore. Upfront flat-rate quotes.';
?>
<!DOCTYPE html>
<html lang="en-CA">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_desc) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Urgent 24/7 Emergency Dispatch Strip -->
    <div class="emergency-strip">
        <div class="container emergency-strip-inner">
            <div class="dispatch-status">
                <span class="pulse-dot" aria-hidden="true"></span>
                <strong>24/7 Live Dispatch Active:</strong> Licensed Red Seal Techs in Vancouver, Burnaby &amp; Surrey
            </div>
            <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="emergency-strip-call">
                &#128222; Emergency Line: <?= e(SITE_PHONE_DISPLAY) ?>
            </a>
        </div>
    </div>

    <!-- Clean Utility Navigation -->
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="<?= e(SITE_NAME) ?> Home">
                <span class="brand-badge" aria-hidden="true">&#128167;</span>
                <span>
                    <strong><?= e(SITE_SHORT_NAME) ?></strong>
                    <small>Plumbing &amp; Comfort</small>
                </span>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="nav-links" id="navLinks" aria-label="Main navigation">
                <a href="index.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">Home</a>
                <a href="services.php" class="<?= $current_page === 'services.php' ? 'active' : '' ?>">Services &amp; Pricing</a>
                <a href="index.php#before-after">Before &amp; After</a>
                <a href="index.php#reviews">Reviews</a>
                <a href="contact.php" class="<?= $current_page === 'contact.php' ? 'active' : '' ?>">Contact / Quote</a>
                <div class="header-cta">
                    <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="btn btn-emergency btn-sm">
                        &#128222; <?= e(SITE_PHONE_DISPLAY) ?>
                    </a>
                    <a href="contact.php#request-form" class="btn btn-teal btn-sm">Book Quote</a>
                </div>
            </nav>
        </div>
    </header>
    <main>
