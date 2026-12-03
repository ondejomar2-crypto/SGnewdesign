<?php require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db_connect.php';
if (user()) go(user()['role'] === 'admin' ? 'admin/dashboard.php' : 'resident/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $identity = trim($_POST['identity'] ?? '');
    $pw = $_POST['password'] ?? '';
    $s = $pdo->prepare('SELECT id,first_name,last_name,username,email,password_hash,role,is_active FROM users WHERE username=? OR email=? LIMIT 1');
    $s->execute([$identity, $identity]);
    $u = $s->fetch();
    if ($u && (int)$u['is_active'] === 1 && password_verify($pw, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'first_name' => $u['first_name'], 'last_name' => $u['last_name'], 'username' => $u['username'], 'email' => $u['email'], 'role' => $u['role']];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        go($u['role'] === 'admin' ? 'admin/dashboard.php' : 'resident/dashboard.php');
    } else {
        $error = 'Invalid username/email or password, or the account is inactive.';
    }
}
page_start('Login'); ?><section class="login-layout">
    <div class="login-aside">
        <a class="brand login-brand" href="<?= url('index.php') ?>">
            <span class="brandmark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3.2 20 6v5.5c0 5-3.4 8.2-8 9.5-4.6-1.3-8-4.5-8-9.5V6l8-2.8Z"/><path d="M12 7v9M7.5 11.5h9"/></svg></span><span>SagipConnect<small>Barangay Ambulong</small></span></a>
        <div class="login-message"><span class="eyebrow">PREPARE. RESPOND. REPORT.</span><h2>Stronger communities start with staying connected.</h2><p>Get trusted local updates, report emergencies, and find the information you need when it matters.</p><div class="login-art" aria-hidden="true"><span class="art-cross">+</span><span class="art-ring"></span><span class="art-dot"></span></div></div>
        <small class="login-aside-foot">A community safety platform for Barangay Ambulong</small>
    </div>
    <section class="form-wrap narrow login-panel">
        <div class="form-heading"><span class="eyebrow">WELCOME BACK</span>
            <h1>Sign in to your account</h1>
            <p>Access announcements, reports, and emergency information.</p>
        </div><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post" class="card form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>"><label>Username or Email<input name="identity" required autocomplete="username" value="<?= e($_POST['identity'] ?? '') ?>"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn primary wide">Login</button>
            <p class="form-foot">New to SagipConnect? <a href="<?= url('signup.php') ?>">Create an account</a></p>
        </form>
    </section>
</section><?php page_end(); ?>