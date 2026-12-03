<?php require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db_connect.php';
$ann = $pdo->query("SELECT title,description,category,created_at FROM announcements WHERE is_published=1 ORDER BY created_at DESC LIMIT 4")->fetchAll();
$current_user = user();
$announcements_url = $current_user
    ? url(($current_user['role'] === 'admin' ? 'admin' : 'resident') . '/announcements.php')
    : url('login.php');
page_start('Home'); ?>
<section class="hero">
    <div><span class="eyebrow">BARANGAY AMBULONG · TANAUAN CITY</span>
        <h1>One community.<br>
        <em>One reliable source</em>
        <br>of emergency information.</h1>
        <p>SagipConnect helps residents prepare for typhoons, report emergencies, find evacuation information, and stay informed through a centralized community platform.</p>
        <?php if (!$current_user): ?>
            <div class="actions"><a class="btn primary" href="<?= url('signup.php') ?>">Create Resident Account</a>
                <a class="btn outline" href="<?= url('login.php') ?>">Login</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="hero-panel">
        <div class="alert-icon">!</div>
        <h3>Stay informed. Stay prepared.</h3>
        <p>View verified announcements and share important information with authorized barangay officials.</p>
        <div class="notice-line">Information may be unverified until confirmed by officials.</div>
    </div>
</section>
<section class="section">
    <div class="section-head">
        <div><span class="eyebrow">STAY UPDATED</span>
            <h2>Latest announcements</h2>
        </div><a href="<?= $announcements_url ?>">View all →</a>
    </div>
    <div class="cards"><?php if (!$ann): ?><div class="card">
                <p>No announcements have been published yet.</p>
            </div><?php endif;
                        foreach ($ann as $a): ?><article class="card"><span class="badge blue"><?= e($a['category']) ?></span>
                <h3><?= e($a['title']) ?></h3>
                <p><?= nl2br(e($a['description'])) ?></p><small><?= e($a['created_at']) ?></small>
            </article><?php endforeach; ?></div>
</section>
<section class="section" id="hotlines">
    <div class="section-head">
        <div><span class="eyebrow">IMPORTANT CONTACTS</span>
            <h2>Emergency hotlines</h2>
        </div>
    </div>
    <div class="cards three">
        <div class="card hotline">
            <h3>National Emergency Hotline</h3><strong>911</strong>
            <p>For urgent emergencies.</p>
        </div>
        <div class="card hotline">
            <h3>Barangay Ambulong</h3><strong>Verify locally</strong>
            <p>Contact details should be confirmed with the barangay office before publishing.</p>
        </div>
        <div class="card hotline">
            <h3>Tanauan City DRRMO</h3><strong>Verify locally</strong>
            <p>Use the official city directory for current contact details.</p>
        </div>
    </div>
</section>
<section class="disclaimer"><strong>Important:</strong> SagipConnect centralizes information and reports. It does not replace emergency responders. Submitting a request does not guarantee immediate rescue. In life-threatening situations, contact emergency services directly.</section>
<?php page_end(); ?>
<link rel="preload" href="<?= url('assets/css/home.css') ?>" as="style">