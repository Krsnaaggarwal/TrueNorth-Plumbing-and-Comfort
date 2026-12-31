<?php
require_once __DIR__ . '/config.php';
$req = handle_service_request();

$page_title = '24/7 Dispatch & Free Quote | ' . SITE_NAME;
$page_desc  = 'Contact TrueNorth Plumbing & Comfort in Vancouver & Lower Mainland. Call 70xxxxx for 24/7 emergencies or book an upfront quote online.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="sub-banner">
    <div class="container">
        <span class="dispatch-pill">Fast Callback • 24/7 Emergency Support</span>
        <h1>Contact Dispatch or Request a Quote</h1>
        <p>Active leak or no heat? Call <a href="tel:<?= e(SITE_PHONE_TEL) ?>" style="color:#FEF08A;font-weight:700;"><?= e(SITE_PHONE_DISPLAY) ?></a> immediately. For planned repairs or installations, submit the form below.</p>
    </div>
</section>

<section class="section" id="request-form">
    <div class="container contact-grid-2">
        <!-- Left: Form -->
        <div class="request-card">
            <h2>Request Service or Written Quote</h2>
            <p class="sub-text">All online requests are answered promptly by our Burnaby dispatch office.</p>

            <?php if ($req['success']): ?>
                <div class="msg-box msg-success" role="alert">
                    <strong>Service Request Received!</strong><br>
                    Reference Ticket: <code><?= e($req['ref_id']) ?></code><br>
                    A dispatcher will contact you shortly to confirm your arrival window. For urgent water shut-off help, call <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a>.
                </div>
            <?php elseif (!empty($req['errors'])): ?>
                <div class="msg-box msg-error" role="alert">
                    <strong>Please check the form:</strong>
                    <ul>
                        <?php foreach ($req['errors'] as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="contact.php#request-form" class="tn-form" novalidate>
                <input type="hidden" name="service_request_form" value="1">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="text" name="company_fax" class="hp-hidden" tabindex="-1" autocomplete="off">

                <div class="field-row">
                    <div class="field">
                        <label for="c_name">Full Name *</label>
                        <input type="text" id="c_name" name="full_name" placeholder="Your full name" value="<?= e($req['old']['full_name']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="c_phone">Phone Number *</label>
                        <input type="tel" id="c_phone" name="phone" placeholder="70xxxxx" value="<?= e($req['old']['phone']) ?>" required>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="c_email">Email Address</label>
                        <input type="email" id="c_email" name="email" placeholder="you@example.com" value="<?= e($req['old']['email']) ?>">
                    </div>
                    <div class="field">
                        <label for="c_city">City / Neighbourhood</label>
                        <input type="text" id="c_city" name="city" placeholder="e.g., Burnaby, Surrey" value="<?= e($req['old']['city']) ?>">
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="c_service">Service Needed *</label>
                        <select id="c_service" name="service" required>
                            <option value="">-- Choose a service --</option>
                            <option value="Emergency Leak / Burst Pipe" <?= $req['old']['service'] === 'Emergency Leak / Burst Pipe' ? 'selected' : '' ?>>Emergency Leak / Burst Pipe</option>
                            <option value="Clogged Drain / Sewer Backup" <?= $req['old']['service'] === 'Clogged Drain / Sewer Backup' ? 'selected' : '' ?>>Clogged Drain / Sewer Backup</option>
                            <option value="No Hot Water / Water Heater" <?= $req['old']['service'] === 'No Hot Water / Water Heater' ? 'selected' : '' ?>>No Hot Water / Water Heater</option>
                            <option value="Furnace / Heat Pump / A/C" <?= $req['old']['service'] === 'Furnace / Heat Pump / A/C' ? 'selected' : '' ?>>Furnace / Heat Pump / A/C</option>
                            <option value="Faucet / Toilet / Fixture Install" <?= $req['old']['service'] === 'Faucet / Toilet / Fixture Install' ? 'selected' : '' ?>>Faucet / Toilet / Fixture Install</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="c_urgency">How Urgent Is This?</label>
                        <select id="c_urgency" name="urgency">
                            <option value="Emergency (Need help ASAP)" <?= $req['old']['urgency'] === 'Emergency (Need help ASAP)' ? 'selected' : '' ?>>Emergency (ASAP)</option>
                            <option value="Same-Day Service" <?= $req['old']['urgency'] === 'Same-Day Service' ? 'selected' : '' ?>>Same-Day Service</option>
                            <option value="Within This Week" <?= $req['old']['urgency'] === 'Within This Week' ? 'selected' : '' ?>>Within This Week</option>
                            <option value="Just Looking for a Quote" <?= $req['old']['urgency'] === 'Just Looking for a Quote' ? 'selected' : '' ?>>Just Looking for a Quote</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="c_details">Issue Description</label>
                    <textarea id="c_details" name="details" rows="4" placeholder="Tell us what's happening, age of equipment, or best time to reach you..."><?= e($req['old']['details']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-teal btn-lg btn-block">Submit Dispatch / Quote Request</button>
            </form>
        </div>

        <!-- Right: Emergency Callout & Details -->
        <aside class="dispatch-sidebar">
            <div class="urgent-call-box">
                <span class="badge-red">Fastest Option</span>
                <h3>Have an Active Water Leak?</h3>
                <p>Skip the form and speak directly with a licensed plumber on duty right now.</p>
                <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="btn btn-emergency btn-lg btn-block">
                    &#128222; Tap to Call <?= e(SITE_PHONE_DISPLAY) ?>
                </a>
                <small>Free over-the-phone shut-off guidance while our van is en route.</small>
            </div>

            <div class="info-card-clean">
                <h3>Lower Mainland Dispatch Office</h3>
                <p><strong>Phone:</strong> <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a></p>
                <p><strong>Email:</strong> <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
                <p><strong>Shop Address:</strong> <?= e(SITE_ADDRESS) ?></p>
                <p><strong>Availability:</strong> <?= e(SITE_HOURS) ?></p>
                <hr>
                <p class="small-note"><strong>Service Area:</strong> Vancouver, Burnaby, New Westminster, Richmond, Surrey, Coquitlam, North Vancouver &amp; West Vancouver.</p>
            </div>
        </aside>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
