<?php require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $title = trim($_POST['title'] ?? '');
    $msg = trim($_POST['message'] ?? '');
    $target = $_POST['target'] ?? 'all';
    if ($title && $msg) {
        if ($target === 'all') $users = $pdo->query("SELECT id FROM users WHERE role='resident' AND is_active=1")->fetchAll();
        else {
            $s = $pdo->prepare("SELECT id FROM users WHERE id=? AND role='resident' AND is_active=1");
            $s->execute([(int)$target]);
            $users = $s->fetchAll();
        }
        foreach ($users as $u) notify_user($pdo, (int)$u['id'], $title, $msg, 'admin_message');
        flash('Notification sent to ' . count($users) . ' resident(s).');
    }
    go('admin/notifications.php');
}
$users = $pdo->query("SELECT id,first_name,last_name FROM users WHERE role='resident' AND is_active=1 ORDER BY last_name")->fetchAll();
page_start('Send Notifications'); ?><div class="page-title">
    <div><span class="eyebrow">COMMUNITY COMMUNICATION</span>
        <h1>Send Notifications</h1>
        <p>Send an in-platform message to all active residents or one resident.</p>
    </div>
</div>
<form method="post" class="card form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>"><label>Recipients<select name="target">
            <option value="all">All active residents</option><?php foreach ($users as $u): ?><option value="<?= $u['id'] ?>"><?= e($u['first_name'] . ' ' . $u['last_name']) ?></option><?php endforeach; ?>
        </select></label><label>Title<input name="title" maxlength="180" required></label><label>Message<textarea name="message" rows="5" required></textarea></label><button class="btn primary">Send Notification</button></form><?php page_end(); ?>