<?php require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_role('admin');
$cats = ['Typhoon Warning', 'Weather Advisory', 'Evacuation Notice', 'General Information'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $s = $pdo->prepare('DELETE FROM announcements WHERE id=?');
        $s->execute([(int)$_POST['id']]);
        flash('Announcement deleted.');
        go('admin/announcements.php');
    }
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $cat = $_POST['category'] ?? '';
    if ($title && $desc && in_array($cat, $cats, true)) {
        if ($action === 'edit') {
            $s = $pdo->prepare('UPDATE announcements SET title=?,description=?,category=?,is_published=? WHERE id=?');
            $s->execute([$title, $desc, $cat, isset($_POST['published']) ? 1 : 0, (int)$_POST['id']]);
        } else {
            $s = $pdo->prepare('INSERT INTO announcements(title,description,category,created_by,is_published) VALUES(?,?,?,?,?)');
            $s->execute([$title, $desc, $cat, user()['id'], isset($_POST['published']) ? 1 : 0]);
            $users = $pdo->query("SELECT id FROM users WHERE role='resident' AND is_active=1")->fetchAll();
            foreach ($users as $u) notify_user($pdo, (int)$u['id'], 'New announcement', $title, 'announcement', (int)$pdo->lastInsertId());
        }
        flash('Announcement saved.');
    } else flash('Please complete the announcement form.', 'error');
    go('admin/announcements.php');
}
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM announcements WHERE id=?');
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}
$rows = $pdo->query('SELECT a.*,u.first_name,u.last_name FROM announcements a JOIN users u ON u.id=a.created_by ORDER BY a.created_at DESC')->fetchAll();
page_start('Manage Announcements'); ?><div class="page-title">
    <div><span class="eyebrow">CONTENT MANAGEMENT</span>
        <h1>Announcements</h1>
    </div>
</div>
<form method="post" class="card form-card">
    <h2><?= $edit ? 'Edit' : 'Create' ?> announcement</h2><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'edit' : 'create' ?>"><?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?><label>Title<input name="title" required value="<?= e($edit['title'] ?? '') ?>"></label><label>Category<select name="category"><?php foreach ($cats as $c): ?><option <?= ($edit['category'] ?? '') === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></label><label>Description<textarea name="description" rows="4" required><?= e($edit['description'] ?? '') ?></textarea></label><label class="check"><input type="checkbox" name="published" <?= !$edit || $edit['is_published'] ? 'checked' : '' ?>> Publish announcement</label><button class="btn primary">Save Announcement</button><?php if ($edit): ?><a href="<?= url('admin/announcements.php') ?>">Cancel</a><?php endif; ?>
</form>
<section class="section">
    <h2>Existing announcements</h2>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Published</th>
                <th>Date</th>
                <th>Actions</th>
            </tr><?php foreach ($rows as $r): ?><tr>
                    <td><?= e($r['title']) ?></td>
                    <td><?= e($r['category']) ?></td>
                    <td><?= $r['is_published'] ? 'Yes' : 'No' ?></td>
                    <td><?= e($r['created_at']) ?></td>
                    <td><a href="?edit=<?= $r['id'] ?>">Edit</a>
                        <form class="inline" method="post" onsubmit="return confirm('Delete this announcement?')"><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="link danger-text">Delete</button></form>
                    </td>
                </tr><?php endforeach; ?>
        </table>
    </div>
</section><?php page_end(); ?>