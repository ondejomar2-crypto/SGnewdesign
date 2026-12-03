<?php require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db_connect.php';
if (user()) go(user()['role'] === 'admin' ? 'admin/dashboard.php' : 'resident/dashboard.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $f = trim($_POST['first_name'] ?? '');
    $l = trim($_POST['last_name'] ?? '');
    $mi = trim($_POST['middle_initial'] ?? '');
    $dob = $_POST['date_of_birth'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $addr = trim($_POST['address'] ?? '');
    $phone = trim($_POST['contact_number'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $uname = trim($_POST['username'] ?? '');
    $pw = $_POST['password'] ?? '';
    $cp = $_POST['confirm_password'] ?? '';
    foreach (['First name' => $f, 'Last name' => $l, 'Address' => $addr, 'Contact number' => $phone, 'Email' => $email, 'Username' => $uname] as $k => $v) if ($v === '') $errors[] = "$k is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[A-Za-z0-9_.-]{4,60}$/', $uname)) $errors[] = 'Username must be 4–60 characters using letters, numbers, dots, underscores, or hyphens.';
    if (strlen($pw) < 10 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/[0-9]/', $pw)) $errors[] = 'Password must be at least 10 characters and contain a letter and number.';
    if ($pw !== $cp) $errors[] = 'Passwords do not match.';
    if ($dob !== '' && (!DateTime::createFromFormat('!Y-m-d', $dob) || $dob > date('Y-m-d'))) $errors[] = 'Enter a valid date of birth.';
    if (!$errors) {
        $s = $pdo->prepare('SELECT id FROM users WHERE username=? OR email=?');
        $s->execute([$uname, $email]);
        if ($s->fetch()) $errors[] = 'Username or email is already registered.';
    }
    if (!$errors) {
        $s = $pdo->prepare("INSERT INTO users(first_name,last_name,middle_initial,date_of_birth,gender,address,contact_number,email,username,password_hash,role) VALUES(?,?,?,?,?,?,?,?,?,?,'resident')");
        $s->execute([$f, $l, $mi ?: null, $dob ?: null, $gender ?: null, $addr, $phone, $email, $uname, password_hash($pw, PASSWORD_DEFAULT)]);
        flash('Registration successful. You may now log in.');
        go('login.php');
    }
}
page_start('Sign Up'); ?>
<section class="form-wrap">
    <div class="form-heading"><span class="eyebrow">JOIN THE COMMUNITY</span>
        <h1>Create your account</h1>
        <p>Register as a Barangay Ambulong resident to access SagipConnect.</p>
    </div><?php if ($errors): ?><div class="alert error"><b>Please correct these items:</b>
            <ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
        </div><?php endif; ?><form method="post" class="card form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>">
        <div class="form-grid">
            <label>First Name<input name="first_name" required maxlength="80" value="<?= e($_POST['first_name'] ?? '') ?>"></label><label>Last Name<input name="last_name" required maxlength="80" value="<?= e($_POST['last_name'] ?? '') ?>"></label><label>Middle Initial<input name="middle_initial" maxlength="5" value="<?= e($_POST['middle_initial'] ?? '') ?>"></label><label>Date of Birth<input type="date" name="date_of_birth" max="<?= date('Y-m-d') ?>"></label><label>Gender<select name="gender">
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Non-binary</option>
                    <option>Prefer not to say</option>
                </select></label><label>Contact Number<input name="contact_number" required maxlength="30"></label><label class="full">Complete Address<textarea name="address" rows="2" required><?= e($_POST['address'] ?? '') ?></textarea></label><label>Email Address<input type="email" name="email" required maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></label><label>Username<input name="username" required minlength="4" maxlength="60" value="<?= e($_POST['username'] ?? '') ?>"></label><label>Password<input type="password" name="password" required minlength="10" autocomplete="new-password"><small>At least 10 characters, including a letter and number.</small></label><label>Confirm Password<input type="password" name="confirm_password" required minlength="10" autocomplete="new-password"></label>
        </div><button class="btn primary wide">Create Account</button>
        <p class="form-foot">Already registered? <a href="<?= url('login.php') ?>">Login</a></p>
        <p class="muted tiny">New registrations are always assigned the Resident role. Administrator accounts are created separately by an authorized setup process.</p>
    </form>
</section><?php page_end(); ?>