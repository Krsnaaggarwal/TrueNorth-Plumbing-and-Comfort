<?php
require_once __DIR__ . '/config.php';

$page_title = 'Plumbing, Drain & HVAC Services | ' . SITE_NAME;
$page_desc  = 'Transparent flat-rate plumbing, drain clearing, water heater, and HVAC services across Vancouver & the Lower Mainland.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="sub-banner">
    <div class="container">
        <span class="dispatch-pill">Upfront Flat-Rate Pricing • Zero Hourly Guessing</span>
        <h1>Plumbing, Heating &amp; Drain Services</h1>
        <p>Filter by service category below to see what is included in every visit. Every job starts with a clear, written price you approve first.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Interactive Category Filter -->
        <div class="filter-bar" role="tablist" aria-label="Filter services by category">
            <button class="filter-btn active" data-filter="all">All Services</button>
            <button class="filter-btn" data-filter="emergency">24/7 Emergency</button>
            <button class="filter-btn" data-filter="heating">Heating &amp; HVAC</button>
            <button class="filter-btn" data-filter="upgrades">Fixtures &amp; Upgrades</button>
        </div>

        <div class="service-catalog" id="serviceCatalog">
            <article class="catalog-card" data-category="emergency" id="emergency">
                <img src="https://images.pexels.com/photos/10961064/pexels-photo-10961064.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Emergency pipe leak and sink repair" loading="lazy">
                <div class="catalog-body">
                    <span class="badge-red">24/7 Priority Dispatch</span>
                    <h2>Emergency Leak &amp; Burst Pipe Repair</h2>
                    <p>Fast water damage prevention with fully stocked trucks carrying copper, PEX, brass fittings, and pressure-reducing valves.</p>
                    <ul>
                        <li>Acoustic leak detection &amp; pin-hole copper repair</li>
                        <li>Frozen pipe thawing &amp; main shut-off upgrades</li>
                        <li>Sump pump &amp; backwater valve service</li>
                    </ul>
                    <div class="catalog-footer">
                        <span class="price-guide">Diagnostic waived with approved repair</span>
                        <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="btn btn-emergency btn-sm">&#128222; Call <?= e(SITE_PHONE_DISPLAY) ?></a>
                    </div>
                </div>
            </article>

            <article class="catalog-card" data-category="emergency" id="drains">
                <img src="https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Plumber clearing residential pipes and drain fittings" loading="lazy">
                <div class="catalog-body">
                    <span class="badge-red">Same-Day Clearing</span>
                    <h2>Drain Clearing &amp; Sewer Camera Inspections</h2>
                    <p>Clear stubborn kitchen, tub, and main-line clogs safely without corrosive store-bought chemicals that ruin pipes.</p>
                    <ul>
                        <li>HD fibre-optic sewer camera inspection with video copy</li>
                        <li>Hydro-jetting for grease buildup and tree roots</li>
                        <li>Floor drain &amp; perimeter drainage clearing</li>
                    </ul>
                    <div class="catalog-footer">
                        <span class="price-guide">90-Day Clear Drain Guarantee</span>
                        <a href="contact.php#request-form" class="btn btn-teal btn-sm">Request Quote</a>
                    </div>
                </div>
            </article>

            <article class="catalog-card" data-category="heating" id="heating">
                <img src="https://images.pexels.com/photos/7859953/pexels-photo-7859953.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Licensed gas fitter servicing boiler and water heater" loading="lazy">
                <div class="catalog-body">
                    <span class="badge-teal">Licensed Gas Fitters</span>
                    <h2>Water Heaters, Tankless &amp; Hydronic Boilers</h2>
                    <p>Never get caught in a cold shower. Same-day replacement of standard gas/electric hot water tanks and Navien tankless systems.</p>
                    <ul>
                        <li>Old tank drain, haul-away &amp; code-compliant expansion tank</li>
                        <li>Annual boiler safety &amp; carbon monoxide inspection</li>
                        <li>Radiant floor heating zone valve repairs</li>
                    </ul>
                    <div class="catalog-footer">
                        <span class="price-guide">Up to 12-Year Tank Warranty</span>
                        <a href="contact.php#request-form" class="btn btn-teal btn-sm">Quote Replacement</a>
                    </div>
                </div>
            </article>

            <article class="catalog-card" data-category="heating" id="hvac">
                <img src="https://images.pexels.com/photos/5463582/pexels-photo-5463582.jpeg?auto=compress&cs=tinysrgb&w=900" alt="HVAC technician tuning air conditioner and heat pump" loading="lazy">
                <div class="catalog-body">
                    <span class="badge-teal">Year-Round Comfort</span>
                    <h2>Heat Pumps, Furnaces &amp; Air Conditioning</h2>
                    <p>Keep your home warm through damp BC winters and cool during July heatwaves with quiet, energy-efficient HVAC systems.</p>
                    <ul>
                        <li>CleanBC &amp; FortisBC rebate-eligible heat pump installs</li>
                        <li>Furnace ignitor, blower motor &amp; thermostat repairs</li>
                        <li>Pre-summer A/C coil cleaning &amp; refrigerant check</li>
                    </ul>
                    <div class="catalog-footer">
                        <span class="price-guide">Free New-System Estimates</span>
                        <a href="contact.php#request-form" class="btn btn-teal btn-sm">Book Assessment</a>
                    </div>
                </div>
            </article>

            <article class="catalog-card" data-category="upgrades" id="fixtures">
                <img src="https://images.pexels.com/photos/38310820/pexels-photo-38310820.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Modern kitchen sink and matte black faucet installation" loading="lazy">
                <div class="catalog-body">
                    <span class="badge-slate">Kitchen &amp; Bath</span>
                    <h2>Faucet, Toilet &amp; Renovation Plumbing</h2>
                    <p>Upgrade worn fixtures cleanly with commercial-grade braided supply lines, proper venting, and leak-free seals.</p>
                    <ul>
                        <li>Kitchen sinks, pull-down faucets &amp; garburators</li>
                        <li>High-efficiency Toto/Kohler toilets &amp; bidet seats</li>
                        <li>Pressure-balanced shower valves &amp; water filtration</li>
                    </ul>
                    <div class="catalog-footer">
                        <span class="price-guide">2-Year Workmanship Warranty</span>
                        <a href="contact.php#request-form" class="btn btn-teal btn-sm">Get Upgrade Quote</a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- UPFRONT PRICING EXPLAINER -->
<section class="section section-tinted">
    <div class="container">
        <div class="section-head">
            <span class="kicker">Why Homeowners Switch To Us</span>
            <h2>The TrueNorth Upfront Pricing Promise</h2>
        </div>
        <div class="promise-cards-3">
            <div class="p-card">
                <h3>1. Exact Price Before Work</h3>
                <p>No watching the clock while an hourly meter runs. We diagnose the root issue and hand you a clear flat-rate quote first.</p>
            </div>
            <div class="p-card">
                <h3>2. Stocked Mobile Warehouses</h3>
                <p>Over 85% of repairs are completed on the very first visit because our vans carry factory-grade replacement parts.</p>
            </div>
            <div class="p-card">
                <h3>3. Respect for Your Home</h3>
                <p>Boot covers on every entry, drop cloths under work areas, and a full cleanup before our technician leaves.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
