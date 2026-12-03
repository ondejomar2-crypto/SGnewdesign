<?php
$page_title = $page_title ?? 'SagipConnect';
$user = user();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | SagipConnect</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script defer src="<?= BASE_URL ?>/assets/js/script.js ?>"></script>
</head>

<body>
    <header class="topbar"><a class="brand" href="<?= BASE_URL ?>/index.php"><span class="brandmark" aria-hidden="true"><svg viewBox="0 0 24 24">
                    <path d="M12 3.2 20 6v5.5c0 5-3.4 8.2-8 9.5-4.6-1.3-8-4.5-8-9.5V6l8-2.8Z" />
                    <path d="M12 7v9M7.5 11.5h9" />
                </svg></span><span>SagipConnect<small>Barangay Ambulong</small></span></a>
        <nav><a href="<?= BASE_URL ?>/index.php">Home</a><?php if ($user): ?><a href="<?= BASE_URL ?>/<?= $user['role'] === 'admin' ? 'admin' : 'resident' ?>/dashboard.php">Dashboard</a><a href="<?= BASE_URL ?>/logout.php">Logout</a><?php else: ?><a href="<?= BASE_URL ?>/login.php">Login</a><a class="nav-cta" href="<?= BASE_URL ?>/signup.php">Sign Up</a><?php endif; ?></nav>
    </header>
    <main class="container">