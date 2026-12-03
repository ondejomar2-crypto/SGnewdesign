<?php require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_role('resident');
$id = user()['id'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        $type = trim($_POST['damage_type'] ?? '');
        $loc = trim($_POST['location'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if (!$type || !$loc || !$desc) throw new RuntimeException('Complete all required fields.');
        $img = upload_image();
        $s = $pdo->prepare('INSERT INTO damage_reports(user_id,damage_type,location,description,image_path) VALUES(?,?,?,?,?)');
        $s->execute([$id, $type, $loc, $desc, $img]);
        $rid = (int)$pdo->lastInsertId();
        notify_user($pdo, $id, 'Damage report received', 'Your damage report is awaiting official review.', 'damage_report', $rid);
        flash('Damage report submitted.');
        go('resident/damage_reports.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
$s = $pdo->prepare('SELECT * FROM damage_reports WHERE user_id=? ORDER BY reported_at DESC');
$s->execute([$id]);
$rows = $s->fetchAll();
page_start('Damage Reports'); ?><div class="page-title">
    <div><span class="eyebrow">POST-DISASTER REPORTING</span>
        <h1>Damage Reports</h1>
        <p>Report damage to homes, roads, utilities, and community facilities.</p>
    </div>
</div><?php if ($errors): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data" class="card form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>">
    <div class="form-grid"><label>Type of Damage<input name="damage_type" required placeholder="e.g. Flooded house, damaged road"></label><label>Location<input name="location" required></label><label class="full">Description<textarea name="description" rows="4" required></textarea></label><label>Photo (optional)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, WEBP; max 5 MB.</small></label></div><button class="btn primary">Submit Damage Report</button>
</form>
<section class="section">
    <h2>My reports</h2>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Damage</th>
                <th>Location</th>
                <th>Status</th>
                <th>Date</th>
            </tr><?php foreach ($rows as $r): ?><tr>
                    <td><?= e($r['damage_type']) ?></td>
                    <td><?= e($r['location']) ?></td>
                    <td><?= status_badge($r['status']) ?></td>
                    <td><?= e($r['reported_at']) ?></td>
                </tr><?php endforeach; ?>
        </table>
    </div>
</section><?php page_end(); ?>