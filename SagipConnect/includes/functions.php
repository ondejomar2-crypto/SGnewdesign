<?php
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $p = ''): string
{
    return BASE_URL . '/' . ltrim($p, '/');
}
function go(string $p): never
{
    header('Location: ' . url($p));
    exit;
}
function csrf(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function check_csrf(): void
{
    $t = $_POST['csrf_token'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(403);
        exit('Invalid form token. Refresh and try again.');
    }
}
function user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function require_login(): void
{
    if (!user()) go('login.php');
}
function require_role(string $r): void
{
    require_login();
    if ((user()['role'] ?? '') !== $r) {
        http_response_code(403);
        exit('403 – You are not authorized to access this page.');
    }
}
function flash(string $m, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $m, 'type' => $type];
}
function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert ' . e($f['type']) . '">' . e($f['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}
function notify_user(PDO $pdo, int $uid, string $title, string $message, ?string $type = null, ?int $rid = null): void
{
    $s = $pdo->prepare('INSERT INTO notifications(user_id,title,message,related_type,related_id) VALUES(?,?,?,?,?)');
    $s->execute([$uid, $title, $message, $type, $rid]);
}
function upload_image(string $field = 'image'): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Image upload failed.');
    if ($f['size'] > 5 * 1024 * 1024) throw new RuntimeException('Image must be 5 MB or smaller.');
    $info = new finfo(FILEINFO_MIME_TYPE);
    $mime = $info->file($f['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Only JPG, PNG, and WEBP images are allowed.');
    $dir = dirname(__DIR__) . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Could not save uploaded image.');
    return 'uploads/' . $name;
}
function page_start(string $title, string $area = 'public'): void
{
    $u = user();
    $base = '';
    $items = [];
    $css_version = filemtime(__DIR__ . '/../assets/css/style.css');
    $is_login = $title === 'Login';
    $current = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . ' | SagipConnect</title><link rel="stylesheet" href="' . url('assets/css/style.css') . '?v=' . $css_version . '"> <script defer src="' . url('assets/js/script.js') . '"></script></head><body' . ($is_login ? ' class="login-page"' : '') . '>';
    echo '<header class="topbar"><a class="brand" href="' . url('index.php') . '"><span class="brandmark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3.2 20 6v5.5c0 5-3.4 8.2-8 9.5-4.6-1.3-8-4.5-8-9.5V6l8-2.8Z"/><path d="M12 7v9M7.5 11.5h9"/></svg></span><span>SagipConnect<small>Barangay Ambulong · Tanauan City</small></span></a>';
    if ($u) {
        $base = $u['role'] === 'admin' ? 'admin/' : 'resident/';
        $items = [['Dashboard', 'dashboard.php', 'dashboard'], ['Evacuation Centers', 'evacuation_centers.php', 'centers'], ['Emergency Requests', 'emergency_requests.php', 'reports']];
        if ($u['role'] === 'admin') {
            $items[] = ['Damage Reports', 'damage_reports.php', 'damage'];
            $items[] = ['Residents', 'residents.php', 'residents'];
        } else {
            $items[] = ['Damage Reports', 'damage_reports.php', 'damage'];
            $items[] = ['Emergency Hotlines', '../index.php#hotlines', 'hotlines'];
            $items[] = ['My Profile', 'profile.php', 'profile'];
        }
    }
    echo '<button class="menu-toggle" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><nav class="nav">';
    if (!$u) {
        echo '<a href="' . url('index.php') . '">Home</a><a href="' . url('login.php') . '">Login</a><a class="nav-cta" href="' . url('signup.php') . '">Create account</a>';
    } else {
        echo '<div class="topbar-actions">'
            . '<a class="topbar-icon" href="' . url($base . 'notifications.php') . '" aria-label="Notifications">'
            . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>'
            . '</a><a class="user-menu" href="' . url('logout.php') . '">'
            . '<span class="avatar">' . e(strtoupper(substr($u['first_name'] ?? 'U', 0, 1))) . '</span>'
            . '<span>' . e($u['first_name'] ?? 'Account') . '<small>' . e(ucfirst($u['role'])) . ' · Sign out</small></span>'
            . '</a></div>';
    }
    echo '</nav></header>';
    if ($u) {
        echo '<div class="app-shell"><aside class="sidebar"><span class="sidebar-label">MENU</span><nav class="side-nav">';
        foreach ($items as $item) {
            [$label, $file, $icon] = $item;
            $href = url($base . $file);
            if ($icon === 'hotlines') {
                $href = url('index.php') . '#hotlines';
            }
            $active = ($current === $file) || ($icon === 'dashboard' && $current === 'dashboard.php') ? ' active' : '';
            echo '<a class="side-nav-link' . $active . '" href="' . $href . '"><span class="side-icon" aria-hidden="true">' . nav_icon($icon) . '</span><span>' . e($label) . '</span></a>';
        }
        echo '</nav><div class="sidebar-note"><strong>Stay prepared</strong><span>For immediate danger, contact emergency responders directly.</span></div></aside><div class="main-column">';
    }
    echo '<main class="container' . ($u ? ' dashboard-content' : '') . '">';
    show_flash();
}
function page_end(): void
{
    $u = user();
    echo '</main><footer class="footer"><strong>SagipConnect</strong><p>Centralized emergency communication for Barangay Ambulong.</p><small>For life-threatening emergencies, contact emergency responders directly. Submitting a report does not guarantee immediate rescue.</small></footer>' . ($u ? '</div></div><nav class="mobile-nav" aria-label="Mobile navigation"><a href="' . url(($u['role'] === 'admin' ? 'admin/' : 'resident/') . 'dashboard.php') . '"><span>⌂</span>Home</a><a href="' . url(($u['role'] === 'admin' ? 'admin/' : 'resident/') . 'emergency_requests.php') . '"><span>＋</span>Reports</a><a href="' . url($u['role'] === 'admin' ? 'admin/residents.php' : 'resident/profile.php') . '"><span>○</span>Profile</a></nav>' : '') . '</body></html>';
}
function status_badge(string $s): string
{
    $c = strtolower(str_replace(' ', '-', $s));
    return '<span class="badge ' . e($c) . '">' . e($s) . '</span>';
}
function nav_icon(string $name): string
{
    $paths = ['dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>', 'announcements' => '<path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h8M8 16h5"/>', 'centers' => '<path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01"/>', 'reports' => '<path d="M12 3 2.8 20h18.4L12 3Z"/><path d="M12 9v5M12 17h.01"/>', 'damage' => '<path d="m3 17 6-6 4 4 8-9"/><path d="M15 6h6v6"/>', 'residents' => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6M18 14a5 5 0 0 1 3 5v1"/>', 'notifications' => '<path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>', 'hotlines' => '<path d="M6.6 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-2.6l-4.2-1.1-1.8 2a14.7 14.7 0 0 1-7.3-7.3l2-1.8L8.6 3H6.6Z"/>', 'profile' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'];
    return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $paths[$name] . '</svg>';
}
