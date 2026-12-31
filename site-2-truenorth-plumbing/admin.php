<?php
require_once __DIR__ . '/config.php';

$is_logged_in = !empty($_SESSION[SITE_ADMIN_SESSION_KEY]);
$flash_msg    = '';
$flash_type   = 'success';
$login_error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action       = (string)($_POST['action'] ?? '');
    $posted_token = (string)($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $posted_token)) {
        $login_error = 'Security session mismatch. Please refresh and try again.';
        $flash_msg   = $login_error;
        $flash_type  = 'error';
    } elseif ($action === 'login') {
        $user = trim((string)($_POST['username'] ?? ''));
        $pass = (string)($_POST['password'] ?? '');

        if (hash_equals(SITE_ADMIN_USER, $user) && verify_admin_password($pass, SITE_ADMIN_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION[SITE_ADMIN_SESSION_KEY] = true;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: admin.php');
            exit;
        } else {
            $login_error = 'Invalid dispatcher username or password.';
        }
    } elseif ($action === 'logout' && $is_logged_in) {
        unset($_SESSION[SITE_ADMIN_SESSION_KEY]);
        session_regenerate_id(true);
        header('Location: admin.php');
        exit;
    } elseif ($action === 'update_status' && $is_logged_in) {
        $ref_id     = trim((string)($_POST['ref_id'] ?? ''));
        $new_status = trim((string)($_POST['status'] ?? ''));
        if (in_array($new_status, DISPATCH_STATUS_OPTIONS, true)) {
            $records = load_service_requests();
            foreach ($records as &$rec) {
                if (($rec['ref_id'] ?? '') === $ref_id) {
                    $rec['status'] = $new_status;
                    break;
                }
            }
            unset($rec);
            save_service_requests($records);
            $flash_msg = "Ticket {$ref_id} updated to \"{$new_status}\".";
        }
    } elseif ($action === 'delete_ticket' && $is_logged_in) {
        $ref_id  = trim((string)($_POST['ref_id'] ?? ''));
        $records = load_service_requests();
        $filtered = array_filter($records, static function (array $item) use ($ref_id): bool {
            return ($item['ref_id'] ?? '') !== $ref_id;
        });
        save_service_requests($filtered);
        $flash_msg = "Ticket {$ref_id} deleted.";
    }
}

if ($is_logged_in && ($_GET['export'] ?? '') === 'csv') {
    $records = array_reverse(load_service_requests());
    $filename = 'truenorth-dispatch-' . date('Y-m-d') . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('X-Content-Type-Options: nosniff');

    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Ticket ID', 'Submitted At', 'Status', 'Urgency', 'Customer Name', 'Phone', 'Email', 'City', 'Service', 'Issue Description']);

    foreach ($records as $row) {
        fputcsv($out, [
            csv_safe_cell((string)($row['ref_id'] ?? '')),
            csv_safe_cell((string)($row['submitted_at'] ?? '')),
            csv_safe_cell((string)($row['status'] ?? 'New')),
            csv_safe_cell((string)($row['urgency'] ?? '')),
            csv_safe_cell((string)($row['full_name'] ?? '')),
            csv_safe_cell((string)($row['phone'] ?? '')),
            csv_safe_cell((string)($row['email'] ?? '')),
            csv_safe_cell((string)($row['city'] ?? '')),
            csv_safe_cell((string)($row['service'] ?? '')),
            csv_safe_cell((string)($row['details'] ?? '')),
        ]);
    }
    fclose($out);
    exit;
}

$all_tickets   = $is_logged_in ? array_reverse(load_service_requests()) : [];
$status_filter = trim((string)($_GET['status'] ?? 'All'));
$search_query  = trim((string)($_GET['q'] ?? ''));

$total_tickets    = count($all_tickets);
$new_tickets      = 0;
$emergency_count  = 0;
$dispatched_count = 0;

foreach ($all_tickets as $item) {
    $st = (string)($item['status'] ?? 'New');
    if ($st === 'New') {
        $new_tickets++;
    }
    if ($st === 'Dispatched' || $st === 'Completed') {
        $dispatched_count++;
    }
    if (stripos((string)($item['urgency'] ?? ''), 'Emergency') !== false) {
        $emergency_count++;
    }
}

$visible_tickets = array_filter($all_tickets, static function (array $item) use ($status_filter, $search_query): bool {
    $st = (string)($item['status'] ?? 'New');
    if ($status_filter !== 'All' && $st !== $status_filter) {
        return false;
    }
    if ($search_query !== '') {
        $haystack = implode(' ', [
            $item['ref_id'] ?? '',
            $item['full_name'] ?? '',
            $item['phone'] ?? '',
            $item['email'] ?? '',
            $item['city'] ?? '',
            $item['service'] ?? '',
            $item['urgency'] ?? '',
            $item['details'] ?? '',
        ]);
        return stripos($haystack, $search_query) !== false;
    }
    return true;
});
?>
<!DOCTYPE html>
<html lang="en-CA">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispatch &amp; Leads Console | <?= e(SITE_NAME) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root { --teal: #0F766E; --teal-dark: #115E59; --red: #DC2626; --ink: #0F172A; --bg: #F1F5F9; --card: #FFFFFF; --border: #E2E8F0; --muted: #64748B; }
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: 'DM Sans', -apple-system, sans-serif; background: var(--bg); color: #334155; line-height: 1.5; }
        h1, h2, h3 { font-family: 'Outfit', 'DM Sans', sans-serif; color: var(--ink); margin-top: 0; }
        a { color: inherit; }

        .login-wrap { min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; background: linear-gradient(135deg, #115E59 0%, #0F172A 100%); }
        .login-box { width: min(430px, 100%); background: #FFF; border-radius: 16px; padding: 2.2rem; box-shadow: 0 24px 60px rgba(0,0,0,0.3); }
        .brand-row { display: flex; align-items: center; gap: 0.7rem; margin-bottom: 1.25rem; }
        .drop-badge { width: 42px; height: 42px; border-radius: 12px; background: var(--teal); color: #FFF; display: grid; place-items: center; font-size: 1.25rem; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; font-size: 0.85rem; font-weight: 700; color: var(--ink); margin-bottom: 0.35rem; }
        .field input { width: 100%; padding: 0.72rem 0.85rem; border: 1.5px solid #CBD5E1; border-radius: 9px; font-size: 0.95rem; font-family: inherit; }
        .field input:focus { outline: none; border-color: var(--teal); box-shadow: 0 0 0 3px rgba(15,118,110,0.16); }
        .demo-note { background: #F0FDFA; border: 1px solid #99F6E4; color: #115E59; padding: 0.78rem 0.95rem; border-radius: 9px; font-size: 0.82rem; margin-top: 1.2rem; }
        .demo-note code { background: rgba(0,0,0,0.06); padding: 0.1rem 0.35rem; border-radius: 4px; font-weight: 700; }

        .topbar { background: var(--teal-dark); color: #FFF; padding: 0.9rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.12); }
        .container { width: min(1280px, 94%); margin: 0 auto; }
        .topbar-flex { display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .top-brand { display: flex; align-items: center; gap: 0.65rem; text-decoration: none; }
        .top-brand strong { font-size: 1.05rem; display: block; line-height: 1.1; }
        .top-brand small { font-size: 0.76rem; color: #99F6E4; }
        .top-actions { display: flex; gap: 0.6rem; align-items: center; flex-wrap: wrap; }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem; padding: 0.56rem 1rem; border-radius: 9px; font-weight: 700; font-size: 0.86rem; border: 1.5px solid transparent; text-decoration: none; cursor: pointer; font-family: inherit; }
        .btn-teal { background: var(--teal); color: #FFF; }
        .btn-teal:hover { background: var(--teal-dark); }
        .btn-white { background: #FFF; color: var(--ink); }
        .btn-ghost { border-color: rgba(255,255,255,0.3); color: #FFF; background: rgba(255,255,255,0.08); }
        .btn-outline { border-color: #CBD5E1; color: var(--ink); background: #FFF; }
        .btn-block { width: 100%; padding: 0.78rem; font-size: 0.95rem; }
        .btn-del { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; padding: 0.34rem 0.62rem; font-size: 0.78rem; border-radius: 6px; font-weight: 700; cursor: pointer; }

        .main-body { padding: 2rem 0 3.5rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.15rem; margin-bottom: 1.6rem; }
        .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 13px; padding: 1.25rem 1.35rem; box-shadow: 0 2px 8px rgba(15,23,42,0.04); }
        .stat-title { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); }
        .stat-num { font-size: 2rem; font-weight: 800; color: var(--ink); margin-top: 0.2rem; line-height: 1.1; }
        .stat-teal { border-top: 4px solid var(--teal); }
        .stat-red { border-top: 4px solid var(--red); }
        .stat-red .stat-num { color: var(--red); }

        .controls-bar { background: var(--card); border: 1px solid var(--border); border-radius: 13px; padding: 1rem 1.2rem; margin-bottom: 1.25rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .pills { display: flex; gap: 0.45rem; flex-wrap: wrap; }
        .pill { padding: 0.4rem 0.85rem; border-radius: 999px; font-size: 0.82rem; font-weight: 700; text-decoration: none; background: #F1F5F9; color: var(--ink); }
        .pill.active { background: var(--teal); color: #FFF; }
        .search-box { display: flex; gap: 0.5rem; flex: 1; max-width: 360px; }
        .search-box input { flex: 1; padding: 0.52rem 0.8rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.88rem; }

        .notice { padding: 0.85rem 1.1rem; border-radius: 9px; margin-bottom: 1.2rem; font-size: 0.9rem; font-weight: 700; }
        .notice-ok { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        .notice-err { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }

        .table-card { background: var(--card); border: 1px solid var(--border); border-radius: 13px; overflow-x: auto; box-shadow: 0 4px 16px rgba(15,23,42,0.05); }
        table { width: 100%; border-collapse: collapse; min-width: 940px; }
        th { text-align: left; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); background: #F8FAFC; padding: 0.9rem 1rem; border-bottom: 1px solid var(--border); }
        td { padding: 0.95rem 1rem; border-bottom: 1px solid var(--border); vertical-align: top; font-size: 0.88rem; }
        tr:last-child td { border-bottom: none; }
        tr.emergency-row td { background: #FFF5F5; }

        .ticket-id { display: inline-block; font-family: ui-monospace, SFMono-Regular, monospace; font-weight: 700; font-size: 0.82rem; background: #F1F5F9; padding: 0.16rem 0.45rem; border-radius: 5px; color: var(--ink); }
        .time-sub { display: block; font-size: 0.76rem; color: var(--muted); margin-top: 0.25rem; }
        .call-link { display: inline-block; color: var(--teal); font-weight: 700; text-decoration: none; margin: 0.15rem 0; }
        .call-link:hover { text-decoration: underline; }
        .badge-emergency { display: inline-block; background: var(--red); color: #FFF; font-size: 0.72rem; font-weight: 800; padding: 0.2rem 0.55rem; border-radius: 5px; margin-top: 0.28rem; }
        .badge-standard { display: inline-block; background: #CCFBF1; color: #115E59; font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 5px; margin-top: 0.28rem; }
        .desc-col { max-width: 260px; font-size: 0.84rem; color: #475569; }
        .status-row { display: flex; gap: 0.35rem; align-items: center; margin-bottom: 0.45rem; }
        .status-select { padding: 0.35rem 0.5rem; border: 1.5px solid #CBD5E1; border-radius: 6px; font-size: 0.8rem; font-weight: 700; background: #FFF; }
        .btn-save { background: var(--teal); color: #FFF; border: none; padding: 0.38rem 0.62rem; border-radius: 6px; font-size: 0.78rem; font-weight: 700; cursor: pointer; }
        .empty { text-align: center; padding: 3rem 1.5rem; color: var(--muted); }

        @media (max-width: 900px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php if (!$is_logged_in): ?>
    <div class="login-wrap">
        <div class="login-box">
            <div class="brand-row">
                <span class="drop-badge">&#128167;</span>
                <div>
                    <strong><?= e(SITE_SHORT_NAME) ?> Dispatch</strong>
                    <div style="font-size:0.78rem;color:#64748B;">24/7 Service Request Console</div>
                </div>
            </div>
            <h1 style="font-size:1.35rem;margin-bottom:0.25rem;">Dispatcher Login</h1>
            <p style="font-size:0.88rem;color:#64748B;margin:0 0 1.35rem;">Manage urgent leaks, assign service statuses, and export dispatch logs.</p>

            <?php if ($login_error !== ''): ?>
                <div class="notice notice-err" role="alert"><?= e($login_error) ?></div>
            <?php endif; ?>

            <form method="POST" action="admin.php">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                <div class="field">
                    <label for="u">Username</label>
                    <input type="text" id="u" name="username" required autocomplete="username" placeholder="admin">
                </div>
                <div class="field">
                    <label for="p">Password</label>
                    <input type="password" id="p" name="password" required autocomplete="current-password" placeholder="Enter password">
                </div>
                <button type="submit" class="btn btn-teal btn-block">Open Dispatch Console &rarr;</button>
            </form>

            <div class="demo-note">
                <strong>Portfolio Demo Credentials:</strong><br>
                Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>TrueNorth2027!</code><br>
                <small>Update <code>SITE_ADMIN_PASSWORD_HASH</code> in <code>config.php</code> before production deployment.</small>
            </div>
            <p style="text-align:center;margin:1rem 0 0;font-size:0.84rem;">
                <a href="index.php" style="color:#475569;">&larr; Return to Public Website</a>
            </p>
        </div>
    </div>
<?php else: ?>
    <header class="topbar">
        <div class="container topbar-flex">
            <a href="admin.php" class="top-brand">
                <span class="drop-badge" style="width:36px;height:36px;font-size:1.1rem;background:rgba(255,255,255,0.16);">&#128167;</span>
                <span>
                    <strong><?= e(SITE_NAME) ?></strong>
                    <small>24/7 Dispatch &amp; Quote Console</small>
                </span>
            </a>

            <div class="top-actions">
                <a href="index.php" class="btn btn-ghost" target="_blank">View Website &#8599;</a>
                <a href="admin.php?export=csv" class="btn btn-white">&#8681; Export CSV</a>
                <form method="POST" action="admin.php" style="margin:0;">
                    <input type="hidden" name="action" value="logout">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <button type="submit" class="btn btn-ghost">Log Out</button>
                </form>
            </div>
        </div>
    </header>

    <main class="main-body">
        <div class="container">
            <?php if ($flash_msg !== ''): ?>
                <div class="notice <?= $flash_type === 'error' ? 'notice-err' : 'notice-ok' ?>" role="alert">
                    <?= e($flash_msg) ?>
                </div>
            <?php endif; ?>

            <section class="stats-grid">
                <div class="stat-card stat-teal">
                    <div class="stat-title">Total Requests</div>
                    <div class="stat-num"><?= $total_tickets ?></div>
                </div>
                <div class="stat-card stat-red">
                    <div class="stat-title">ASAP Emergencies</div>
                    <div class="stat-num"><?= $emergency_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">New / Unassigned</div>
                    <div class="stat-num"><?= $new_tickets ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Dispatched / Done</div>
                    <div class="stat-num"><?= $dispatched_count ?></div>
                </div>
            </section>

            <section class="controls-bar">
                <div class="pills">
                    <?php
                    $tabs = array_merge(['All'], DISPATCH_STATUS_OPTIONS);
                    foreach ($tabs as $tab):
                        $qs = http_build_query(['status' => $tab, 'q' => $search_query]);
                    ?>
                        <a href="admin.php?<?= e($qs) ?>" class="pill <?= $status_filter === $tab ? 'active' : '' ?>">
                            <?= e($tab) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <form method="GET" action="admin.php" class="search-box">
                    <input type="hidden" name="status" value="<?= e($status_filter) ?>">
                    <input type="search" name="q" value="<?= e($search_query) ?>" placeholder="Search name, city, ticket ID, issue...">
                    <button type="submit" class="btn btn-outline">Search</button>
                </form>
            </section>

            <section class="table-card">
                <?php if (empty($visible_tickets)): ?>
                    <div class="empty">
                        <h3>No dispatch tickets match your filter</h3>
                        <p>Submit a test request from the <a href="contact.php#request-form" style="color:var(--teal);font-weight:700;">Contact page</a> or clear your filter.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Ticket &amp; Time</th>
                                <th>Customer &amp; Location</th>
                                <th>Service &amp; Urgency</th>
                                <th>Issue Notes</th>
                                <th>Dispatch Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($visible_tickets as $rec):
                                $ref      = (string)($rec['ref_id'] ?? '');
                                $status   = (string)($rec['status'] ?? 'New');
                                $urgency  = (string)($rec['urgency'] ?? 'Same-Day Service');
                                $is_emerg = stripos($urgency, 'Emergency') !== false;
                            ?>
                                <tr class="<?= $is_emerg ? 'emergency-row' : '' ?>">
                                    <td>
                                        <span class="ticket-id"><?= e($ref) ?></span>
                                        <span class="time-sub"><?= e((string)($rec['submitted_at'] ?? '')) ?></span>
                                    </td>
                                    <td>
                                        <strong><?= e((string)($rec['full_name'] ?? '')) ?></strong><br>
                                        <a href="tel:<?= e((string)($rec['phone'] ?? '')) ?>" class="call-link">&#128222; <?= e((string)($rec['phone'] ?? '')) ?></a><br>
                                        <?php if (!empty($rec['email'])): ?>
                                            <a href="mailto:<?= e((string)$rec['email']) ?>" style="font-size:0.8rem;color:#475569;"><?= e((string)$rec['email']) ?></a><br>
                                        <?php endif; ?>
                                        <span style="font-size:0.8rem;color:#64748B;">&#128205; <?= e((string)($rec['city'] ?? 'Lower Mainland')) ?></span>
                                    </td>
                                    <td>
                                        <strong><?= e((string)($rec['service'] ?? '')) ?></strong><br>
                                        <span class="<?= $is_emerg ? 'badge-emergency' : 'badge-standard' ?>">
                                            <?= $is_emerg ? '&#9888; ' : '' ?><?= e($urgency) ?>
                                        </span>
                                    </td>
                                    <td class="desc-col">
                                        <?= $rec['details'] !== '' ? nl2br(e((string)$rec['details'])) : '<span style="color:#94A3B8;">No notes provided</span>' ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="admin.php" class="status-row">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="ref_id" value="<?= e($ref) ?>">
                                            <select name="status" class="status-select" aria-label="Status for <?= e($ref) ?>">
                                                <?php foreach (DISPATCH_STATUS_OPTIONS as $opt): ?>
                                                    <option value="<?= e($opt) ?>" <?= $status === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn-save">Save</button>
                                        </form>

                                        <form method="POST" action="admin.php" onsubmit="return confirm('Delete ticket <?= e($ref) ?> permanently?');" style="margin:0;">
                                            <input type="hidden" name="action" value="delete_ticket">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="ref_id" value="<?= e($ref) ?>">
                                            <button type="submit" class="btn-del">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>
        </div>
    </main>
<?php endif; ?>
</body>
</html>
