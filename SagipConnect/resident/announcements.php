<?php require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_role('resident');
$rows = $pdo->query('SELECT * FROM announcements WHERE is_published=1 ORDER BY created_at DESC')->fetchAll();
page_start('Announcements'); ?><div class="page-title">
    <div><span class="eyebrow">COMMUNITY UPDATES</span>
        <h1>Announcements</h1>
        <p>Official updates published by barangay officials.</p>
    </div>
</div>
<div class="cards"><?php foreach ($rows as $a): ?><article class="card"><span class="badge blue"><?= e($a['category']) ?></span>
            <h3><?= e($a['title']) ?></h3>
            <p><?= nl2br(e($a['description'])) ?></p><small><?= e($a['created_at']) ?></small>
        </article><?php endforeach;
                    if (!$rows) echo '<div class="card">No announcements available.</div>'; ?></div><?php page_end(); ?>