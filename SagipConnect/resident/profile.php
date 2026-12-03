<?php require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_role('resident');
$id = user()['id'];
$s = $pdo->prepare('SELECT * FROM users WHERE id=?');
$s->execute([$id]);
$me = $s->fetch();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = $_POST['action'] ?? 'profile';
    try {
        if ($action === 'password') {
            $old = $_POST['old_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            if (!password_verify($old, $me['password_hash'])) throw new RuntimeException('Current password is incorrect.');
            if (strlen($new) < 10 || !preg_match('/[A-Za-z]/', $new) || !preg_match('/[0-9]/', $new)) throw new RuntimeException('New password must be at least 10 characters and contain a letter and number.');
            $q = $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?');
            $q->execute([password_hash($new, PASSWORD_DEFAULT), $id]);
            flash('Password changed successfully.');
            go('resident/profile.php');
        } else {
            $first = trim($_POST['first_name'] ?? '');
            $last = trim($_POST['last_name'] ?? '');
            $addr = trim($_POST['address'] ?? '');
            $phone = trim($_POST['contact_number'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            if (!$first || !$last || !$addr || !$phone || !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Please complete all fields with a valid email.');
            $q = $pdo->prepare('SELECT id FROM users WHERE email=? AND id<>?');
            $q->execute([$email, $id]);
            if ($q->fetch()) throw new RuntimeException('Email is already used by another account.');
            $q = $pdo->prepare('UPDATE users SET first_name=?,last_name=?,address=?,contact_number=?,email=? WHERE id=?');
            $q->execute([$first, $last, $addr, $phone, $email, $id]);
            $_SESSION['user']['first_name'] = $first;
            $_SESSION['user']['last_name'] = $last;
            $_SESSION['user']['email'] = $email;
            flash('Profile updated.');
            go('resident/profile.php');
        }
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
    $s->execute([$id]);
    $me = $s->fetch();
}
page_start('My Profile'); ?><div class="page-title">
    <div><span class="eyebrow">ACCOUNT SETTINGS</span>
        <h1>My Profile</h1>
        <p>Update your contact information and password.</p>
    </div>
</div><?php if ($errors): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" class="card form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="profile">
    <div class="form-grid"><label>First Name<input name="first_name" required value="<?= e($me['first_name']) ?>"></label><label>Last Name<input name="last_name" required value="<?= e($me['last_name']) ?>"></label><label class="full">Address<textarea name="address" required><?= e($me['address']) ?></textarea></label><label>Contact Number<input name="contact_number" required value="<?= e($me['contact_number']) ?>"></label><label>Email<input type="email" name="email" required value="<?= e($me['email']) ?>"></label><label>Username<input disabled value="<?= e($me['username']) ?>"></label></div><button class="btn primary">Save Profile</button>
</form>
<form method="post" class="card form-card">
    <h2>Change password</h2><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="password"><label>Current Password<input type="password" name="old_password" required></label><label>New Password<input type="password" name="new_password" minlength="10" required></label><button class="btn outline">Change Password</button>
</form><?php page_end(); ?>