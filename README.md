# Canadian Home Improvement & Repair Websites (Dual PHP Architecture + Admin Leads Portal)

Two distinct, conversion-focused, responsive **PHP web applications** built for Canadian residential home-service businesses. Each website targets a different homeowner persona and service urgency level, featuring separate runnable PHP codebases, unique visual systems, modular template architecture (WordPress theme–ready), interactive Before/After comparison sliders, click-to-call conversion flows, CSRF-protected quote request backends, and a **password-protected PHP Admin Leads Dashboard** (`admin.php`) with status tracking and CSV export.

---

## Project Overview

| Attribute | Website 1: MapleShield Exterior & Roofing Co. | Website 2: TrueNorth Plumbing & Comfort |
| :--- | :--- | :--- |
| **Folder** | `site-1-mapleshield-roofing/` | `site-2-truenorth-plumbing/` |
| **Target Region** | Toronto & Greater Toronto Area (GTA), ON | Vancouver & Lower Mainland, BC |
| **Core Services** | Roofing, Siding, Seamless Eavestroughs, Storm Restoration | 24/7 Emergency Plumbing, Drain Clearing, Heating/HVAC, Fixtures |
| **Customer Mindset** | High-ticket, planned exterior investment (trust & warranty first) | Urgent, fast-response repair (speed, upfront pricing & click-to-call first) |
| **Design Palette** | Deep Slate Navy (`#0F172A`) & Maple Amber (`#D97706`) | Pacific Teal (`#0F766E`), Clean White & Emergency Crimson (`#DC2626`) |
| **Pages** | `index.php`, `services.php`, `contact.php`, `admin.php` | `index.php`, `services.php`, `contact.php`, `admin.php` |

---

## Key Features Implemented on Both Websites

- **Functional PHP Quote & Dispatch Forms:** Server-side validation, input sanitization (`htmlspecialchars` / `filter_var`), CSRF token protection (`$_SESSION`), anti-spam honeypot field, unique Reference ID generation, and JSON lead persistence with file locking (`LOCK_EX`).
- **Password-Protected Admin Leads Dashboard (`admin.php`):**
  - Session-based authentication with `session_regenerate_id(true)`, constant-time PBKDF2-SHA256 / `password_verify()` checking, and CSRF tokens on all actions.
  - Real-time **KPI cards** (Total Leads, New/Uncontacted, Quoted/Dispatched, Urgent/Emergency counts).
  - **Live search & status filtering**, inline status updates (`New`, `Contacted`/`Dispatched`, `Quote Sent`, `Won`/`Completed`, `Archived`), and permanent delete with confirmation.
  - **One-click CSV export** with UTF-8 BOM (Excel-ready) and spreadsheet formula-injection sanitization.
  - Apache `data/.htaccess` rules blocking direct public access to raw JSON lead files.
- **One-Tap Click-to-Call (`tel:70xxxxx`):** Centralized phone configuration in each site's `config.php`, wired into the desktop header, hero CTA, contact cards, footer, and a dedicated **sticky mobile bottom call bar**.
- **Interactive Before & After Comparison Sliders:** Pure Vanilla JavaScript range sliders with topic-matched photography so homeowners can visually verify workmanship.
- **Modular WordPress-Ready PHP Structure:** Shared `config.php`, `includes/header.php`, and `includes/footer.php` partials mirror WordPress template hierarchy for straightforward custom theme conversion.

---

## Folder Structure

```text
canadian-home-services-php-websites/
├── README.md
├── .gitignore
├── site-1-mapleshield-roofing/          # Standalone Website 1
│   ├── config.php                       # Business config, phone (70xxxxx), auth, CSRF & storage helpers
│   ├── index.php                        # Homepage (Hero quote form, trust strip, before/after, reviews)
│   ├── services.php                     # Detailed services, 4-step process & interactive FAQ
│   ├── contact.php                      # Detailed roof/exterior estimate form & service areas
│   ├── admin.php                        # Password-protected Estimator Leads Dashboard + CSV export
│   ├── includes/
│   │   ├── header.php
│   │   └── footer.php
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/main.js
│   └── data/
│       ├── .htaccess                    # Blocks direct browser access to quotes.json on Apache
│       └── quotes.json                  # Pre-seeded with demo leads; stores live submissions
│
└── site-2-truenorth-plumbing/           # Standalone Website 2
    ├── config.php                       # Business config, phone (70xxxxx), auth, CSRF & storage helpers
    ├── index.php                        # Homepage (24/7 urgent hero, pricing promise, before/after, reviews)
    ├── services.php                     # Filterable service catalog (Emergency / Heating / Fixtures)
    ├── contact.php                      # Priority dispatch & quote form with urgency selector
    ├── admin.php                        # Password-protected 24/7 Dispatch Console + CSV export
    ├── includes/
    │   ├── header.php
    │   └── footer.php
    ├── assets/
    │   ├── css/style.css
    │   └── js/main.js
    └── data/
        ├── .htaccess                    # Blocks direct browser access to service_requests.json on Apache
        └── service_requests.json        # Pre-seeded with demo tickets; stores live submissions
```

---

## How to Run Locally (Two Separate Websites)

### Option 1: Built-in PHP Development Server (Fastest — Recommended)
Requires PHP 7.4 or PHP 8.x installed locally. Open two separate terminals:

**Run Website 1 (MapleShield Roofing):**
```bash
cd site-1-mapleshield-roofing
php -S localhost:8001
```
- Public site: `http://localhost:8001`
- Admin dashboard: `http://localhost:8001/admin.php`

**Run Website 2 (TrueNorth Plumbing):**
```bash
cd site-2-truenorth-plumbing
php -S localhost:8002
```
- Public site: `http://localhost:8002`
- Dispatch dashboard: `http://localhost:8002/admin.php`

### Option 2: XAMPP / WAMP / Laragon
1. Copy both folders (`site-1-mapleshield-roofing` and `site-2-truenorth-plumbing`) into your `htdocs/` (XAMPP) or `www/` (Laragon/WAMP) directory.
2. Start **Apache** from your control panel.
3. Open `http://localhost/site-1-mapleshield-roofing/` and `http://localhost/site-2-truenorth-plumbing/`.

---

## Admin Dashboard Demo Credentials

Both dashboards ship pre-seeded with realistic Canadian homeowner leads so you can test status updates, search, and CSV export immediately. **Change these credentials in `config.php` before deploying to a live server:**

| Website | Admin URL | Default Username | Default Password |
| :--- | :--- | :--- | :--- |
| **MapleShield Roofing** | `/admin.php` | `admin` | `MapleAdmin2027!` |
| **TrueNorth Plumbing** | `/admin.php` | `admin` | `TrueNorth2027!` |

To set a custom production password, run `php -r "echo password_hash('YourStrongPass', PASSWORD_DEFAULT);"` and paste the output into `SITE_ADMIN_PASSWORD_HASH` inside `config.php`.

---

## Customizing the Phone Number (`70xxxxx`)

Update two constants inside each site's `config.php`:

```php
define('SITE_PHONE_DISPLAY', '70xxxxx');
define('SITE_PHONE_TEL', '70xxxxx');
```

Every click-to-call button, top utility strip, contact box, footer link, and sticky mobile call bar updates automatically across the site.

---

## Tech Stack

- **Backend:** PHP 7.4 / 8+ (Sessions, Salted PBKDF2-SHA256 & `password_verify()`, CSRF Tokens, File-Locked JSON Persistence, Safe CSV Export)
- **Frontend:** Semantic HTML5, Responsive CSS3 (Grid, Flexbox, Custom Properties), Vanilla JavaScript (ES6+)
- **Architecture:** Modular PHP Partials (WordPress Custom Theme–Compatible Structure)
- **Security & UX:** Anti-Spam Honeypots, Apache `.htaccess` Data Protection, Mobile-First Click-to-Call Bars, Interactive Before/After Sliders

---

## License

MIT License — free to customize for client deployments or portfolio demonstrations.
