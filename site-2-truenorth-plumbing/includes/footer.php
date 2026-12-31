    </main>

    <!-- Fast Dispatch Callout -->
    <section class="dispatch-cta">
        <div class="container dispatch-cta-inner">
            <div>
                <span class="dispatch-pill">No Overtime Surprises • Upfront Flat Rates</span>
                <h2>Got a Leak, Clogged Drain, or Cold Furnace Right Now?</h2>
                <p>Our stocked service vans are on the road across the Lower Mainland ready to diagnose and repair your system today.</p>
            </div>
            <div class="dispatch-cta-buttons">
                <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="btn btn-emergency btn-lg">
                    &#128222; Call Now: <?= e(SITE_PHONE_DISPLAY) ?>
                </a>
                <a href="contact.php#request-form" class="btn btn-white btn-lg">Request Online Quote</a>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <h3 class="footer-logo"><?= e(SITE_NAME) ?></h3>
                <p>Red Seal certified plumbers and gas fitters keeping British Columbia homes dry, warm, and worry-free with honest upfront pricing.</p>
                <div class="cert-badges">
                    <span>Red Seal Certified</span>
                    <span>Technical Safety BC</span>
                    <span>WorkSafeBC Insured</span>
                </div>
            </div>

            <div>
                <h4>Repair &amp; Install</h4>
                <ul>
                    <li><a href="services.php#emergency">Burst Pipes &amp; Leak Repair</a></li>
                    <li><a href="services.php#heating">Boilers, Furnaces &amp; Water Heaters</a></li>
                    <li><a href="services.php#hvac">Heat Pumps &amp; A/C Service</a></li>
                    <li><a href="services.php#fixtures">Kitchen &amp; Bathroom Fixtures</a></li>
                </ul>
            </div>

            <div>
                <h4>Lower Mainland Coverage</h4>
                <ul>
                    <li>Vancouver &amp; West Side</li>
                    <li>Burnaby &amp; New Westminster</li>
                    <li>Surrey, Richmond &amp; Delta</li>
                    <li>North &amp; West Vancouver</li>
                </ul>
            </div>

            <div>
                <h4>24/7 Dispatch Desk</h4>
                <p><strong>Phone:</strong> <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a></p>
                <p><strong>Email:</strong> <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
                <p><strong>Shop:</strong> <?= e(SITE_ADDRESS) ?></p>
                <p><strong>Hours:</strong> <?= e(SITE_HOURS) ?></p>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-flex">
                <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
                <p>Licensed, Bonded &amp; Insured &bull; <a href="admin.php" style="color:#94A3B8;text-decoration:underline;">Dispatch Staff Login</a></p>
            </div>
        </div>
    </footer>

    <!-- Sticky Mobile Emergency Call Bar -->
    <div class="mobile-action-dock">
        <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="dock-call">&#128222; Call <?= e(SITE_PHONE_DISPLAY) ?></a>
        <a href="contact.php#request-form" class="dock-book">Request Quote</a>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
