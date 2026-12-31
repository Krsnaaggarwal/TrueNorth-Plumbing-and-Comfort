<?php
require_once __DIR__ . '/config.php';
$req = handle_service_request();

$page_title = 'TrueNorth Plumbing & Comfort | 24/7 Vancouver Plumbing & Heating';
$page_desc  = 'Fast 60-minute emergency plumbing, leak repair, drain clearing, and heating services in Vancouver & Lower Mainland. Call 70xxxxx now.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- SPLIT HERO: URGENCY & INSTANT TRUST -->
<section class="hero-split">
    <div class="container hero-split-grid">
        <div class="hero-text">
            <div class="rating-pill">&#9733;&#9733;&#9733;&#9733;&#9733; 4.9/5 from 510+ Local BC Homeowners</div>
            <h1>Fast, Licensed Plumbing &amp; Heating—With Upfront Pricing.</h1>
            <p class="hero-sub">
                Whether it's a leaking pipe at 2 AM, a failing hot water tank, or a modern kitchen &amp; bathroom fixture upgrade, our Red Seal technicians arrive on time in clean boot covers and quote the exact price before turning a wrench.
            </p>

            <div class="hero-buttons">
                <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="btn btn-emergency btn-lg">
                    &#128222; Call 24/7 Dispatch: <?= e(SITE_PHONE_DISPLAY) ?>
                </a>
                <a href="#quick-request" class="btn btn-teal-outline btn-lg">Request Free Quote</a>
            </div>

            <div class="promise-row">
                <div class="promise-chip">&#9201; 60-Min Emergency ETA</div>
                <div class="promise-chip">&#128178; Flat-Rate Upfront Quote</div>
                <div class="promise-chip">&#128175; 2-Year Parts &amp; Labour Warranty</div>
            </div>
        </div>

        <div class="hero-visual">
            <img src="https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Licensed Red Seal plumber installing precision steel pipes">
            <div class="floating-trust-card">
                <strong>Need Help Today?</strong>
                <span>4 vans currently serving Vancouver, Burnaby &amp; Surrey</span>
            </div>
        </div>
    </div>
</section>

<!-- QUICK TRIAGE SERVICE CARDS -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="kicker">How Can We Help?</span>
            <h2>Complete Residential Plumbing, Drain &amp; HVAC Care</h2>
            <p>Pick your issue below or call <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><strong><?= e(SITE_PHONE_DISPLAY) ?></strong></a> for immediate troubleshooting advice.</p>
        </div>

        <div class="grid-4">
            <article class="utility-card">
                <img src="https://images.pexels.com/photos/10961064/pexels-photo-10961064.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Emergency sink and pipe wrench repair" loading="lazy">
                <div class="utility-card-body">
                    <span class="badge-red">24/7 Urgent</span>
                    <h3>Burst Pipes &amp; Leak Repair</h3>
                    <p>Rapid shut-off, copper/PEX repiping, pinhole leak fixes, and main valve replacements.</p>
                    <a href="services.php#emergency">Learn more &rarr;</a>
                </div>
            </article>

            <article class="utility-card">
                <img src="https://images.pexels.com/photos/7859953/pexels-photo-7859953.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Technician repairing home boiler and heating system" loading="lazy">
                <div class="utility-card-body">
                    <span class="badge-teal">Same-Day</span>
                    <h3>Boilers &amp; Water Heaters</h3>
                    <p>Tankless upgrades, hot water tank replacements, hydronic boiler tune-ups, and gas line checks.</p>
                    <a href="services.php#heating">Learn more &rarr;</a>
                </div>
            </article>

            <article class="utility-card">
                <img src="https://images.pexels.com/photos/5463582/pexels-photo-5463582.jpeg?auto=compress&cs=tinysrgb&w=800" alt="HVAC technician servicing home air conditioning unit" loading="lazy">
                <div class="utility-card-body">
                    <span class="badge-teal">Climate Comfort</span>
                    <h3>Heat Pumps &amp; A/C</h3>
                    <p>High-efficiency heat pump installations, BC rebate guidance, and seasonal furnace diagnostics.</p>
                    <a href="services.php#hvac">Learn more &rarr;</a>
                </div>
            </article>

            <article class="utility-card">
                <img src="https://images.pexels.com/photos/7545775/pexels-photo-7545775.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Upgraded modern bathroom sinks and chrome faucets" loading="lazy">
                <div class="utility-card-body">
                    <span class="badge-slate">Upgrades</span>
                    <h3>Kitchen &amp; Bath Fixtures</h3>
                    <p>Faucets, under-sink filtration, garburators, toilets, shower valves, and clean vanity hookups.</p>
                    <a href="services.php#fixtures">Learn more &rarr;</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- BEFORE & AFTER REPAIR GALLERY -->
<section class="section section-tinted" id="before-after">
    <div class="container">
        <div class="section-head">
            <span class="kicker">Clean Workmanship</span>
            <h2>Before &amp; After Plumbing Upgrades</h2>
            <p>Slide left or right to see how we turn corroded, leaky plumbing into clean, leak-free modern installations.</p>
        </div>

        <div class="ba-two-col">
            <div class="ba-box">
                <div class="ba-compare" data-compare>
                    <img class="cmp-img" src="https://images.pexels.com/photos/19916747/pexels-photo-19916747.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="After: Modern clean bathroom sink and matte black faucet">
                    <div class="cmp-before-layer">
                        <img class="cmp-img" src="https://images.pexels.com/photos/16981126/pexels-photo-16981126.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Before: Corroded leaking pipe inside bathroom wall">
                    </div>
                    <span class="cmp-tag tag-left">Before</span>
                    <span class="cmp-tag tag-right">After</span>
                    <div class="cmp-divider"><span>&#8596;</span></div>
                    <input type="range" class="cmp-slider" min="5" max="95" value="50" aria-label="Before and after bathroom plumbing repair">
                </div>
                <div class="ba-info">
                    <small>Burnaby, BC &bull; Completed in 5 Hours</small>
                    <h3>Corroded Wall Pipe Replacement &amp; Modern Vanity Upgrade</h3>
                    <p>Replaced rusted galvanized piping with pressure-tested PEX lines and installed a new designer vessel sink &amp; faucet.</p>
                </div>
            </div>

            <div class="ba-box">
                <div class="ba-compare" data-compare>
                    <img class="cmp-img" src="https://images.pexels.com/photos/37771020/pexels-photo-37771020.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="After: Modern granite kitchen sink and brushed faucet">
                    <div class="cmp-before-layer">
                        <img class="cmp-img" src="https://images.pexels.com/photos/17121314/pexels-photo-17121314.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Before: Old rusty shut-off valve leaking water">
                    </div>
                    <span class="cmp-tag tag-left">Before</span>
                    <span class="cmp-tag tag-right">After</span>
                    <div class="cmp-divider"><span>&#8596;</span></div>
                    <input type="range" class="cmp-slider" min="5" max="95" value="50" aria-label="Before and after kitchen valve and faucet upgrade">
                </div>
                <div class="ba-info">
                    <small>North Vancouver, BC &bull; Completed Same Day</small>
                    <h3>Seized Shut-Off Valve &amp; Full Kitchen Sink Plumbing Refresh</h3>
                    <p>Installed quarter-turn brass ball valves, cleared slow kitchen drain lines, and fitted a high-arc pull-down faucet.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INLINE QUICK QUOTE + REVIEWS SPLIT -->
<section class="section" id="quick-request">
    <div class="container quote-review-split">
        <!-- Left: Quick Quote Request Form -->
        <div class="request-card">
            <span class="kicker">Fast Online Quote</span>
            <h2>Book a Plumber or Request a Quote</h2>
            <p class="sub-text">Get a callback in under 15 minutes during dispatch hours, or call <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><strong><?= e(SITE_PHONE_DISPLAY) ?></strong></a> for instant help.</p>

            <?php if ($req['success']): ?>
                <div class="msg-box msg-success" role="alert">
                    <strong>Dispatch Request Logged!</strong><br>
                    Ticket ID: <code><?= e($req['ref_id']) ?></code><br>
                    Our coordinator is reviewing your details and will call shortly. Active leak? Tap <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a>.
                </div>
            <?php elseif (!empty($req['errors'])): ?>
                <div class="msg-box msg-error" role="alert">
                    <ul>
                        <?php foreach ($req['errors'] as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php#quick-request" class="tn-form" novalidate>
                <input type="hidden" name="service_request_form" value="1">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="text" name="company_fax" class="hp-hidden" tabindex="-1" autocomplete="off">

                <div class="field-row">
                    <div class="field">
                        <label for="q_name">Your Name *</label>
                        <input type="text" id="q_name" name="full_name" placeholder="e.g., Emily Chen" value="<?= e($req['old']['full_name']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="q_phone">Phone Number *</label>
                        <input type="tel" id="q_phone" name="phone" placeholder="70xxxxx" value="<?= e($req['old']['phone']) ?>" required>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="q_service">What Do You Need Fixed? *</label>
                        <select id="q_service" name="service" required>
                            <option value="">-- Select an issue --</option>
                            <option value="Emergency Leak / Burst Pipe" <?= $req['old']['service'] === 'Emergency Leak / Burst Pipe' ? 'selected' : '' ?>>Emergency Leak / Burst Pipe</option>
                            <option value="Clogged Drain / Sewer Backup" <?= $req['old']['service'] === 'Clogged Drain / Sewer Backup' ? 'selected' : '' ?>>Clogged Drain / Sewer Backup</option>
                            <option value="No Hot Water / Water Heater" <?= $req['old']['service'] === 'No Hot Water / Water Heater' ? 'selected' : '' ?>>No Hot Water / Water Heater</option>
                            <option value="Furnace / Heat Pump / A/C" <?= $req['old']['service'] === 'Furnace / Heat Pump / A/C' ? 'selected' : '' ?>>Furnace / Heat Pump / A/C</option>
                            <option value="Faucet / Toilet / Fixture Install" <?= $req['old']['service'] === 'Faucet / Toilet / Fixture Install' ? 'selected' : '' ?>>Faucet / Toilet / Fixture Install</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="q_urgency">Urgency Level</label>
                        <select id="q_urgency" name="urgency">
                            <option value="Emergency (Need help ASAP)" <?= $req['old']['urgency'] === 'Emergency (Need help ASAP)' ? 'selected' : '' ?>>Emergency (ASAP)</option>
                            <option value="Same-Day Service" <?= $req['old']['urgency'] === 'Same-Day Service' ? 'selected' : '' ?>>Same-Day Service</option>
                            <option value="Within This Week" <?= $req['old']['urgency'] === 'Within This Week' ? 'selected' : '' ?>>Within This Week</option>
                            <option value="Just Looking for a Quote" <?= $req['old']['urgency'] === 'Just Looking for a Quote' ? 'selected' : '' ?>>Just Looking for a Quote</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="q_details">Describe the Issue (Optional)</label>
                    <textarea id="q_details" name="details" rows="3" placeholder="e.g., Slow leak under kitchen sink, hot water tank making popping sound..."><?= e($req['old']['details']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-teal btn-lg btn-block">Request Upfront Quote &rarr;</button>
            </form>
        </div>

        <!-- Right: Verified Customer Reviews -->
        <div class="reviews-stack" id="reviews">
            <span class="kicker">Local Reviews</span>
            <h2>Trusted by BC Homeowners</h2>

            <article class="tn-review">
                <div class="tn-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>"Our basement hot water tank split on a Sunday evening in Surrey. TrueNorth answered immediately, arrived in 50 minutes, stopped the leak, and had a brand-new Rheem tank running the next morning for the exact flat price quoted."</p>
                <footer><strong>Jason Patel</strong> &bull; Surrey, BC</footer>
            </article>

            <article class="tn-review">
                <div class="tn-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>"Super respectful technician. Put on shoe covers, showed me the camera footage inside our main drain line so I knew why it kept backing up, and cleared the tree roots in under an hour. Worth every penny."</p>
                <footer><strong>Megan &amp; Tyler Brooks</strong> &bull; Vancouver, BC</footer>
            </article>

            <article class="tn-review">
                <div class="tn-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>"Replaced three old corroded shut-off valves and installed our new kitchen faucet and under-sink water filter. Spotless cleanup and zero pressure tactics."</p>
                <footer><strong>Daniela Novak</strong> &bull; Burnaby, BC</footer>
            </article>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
