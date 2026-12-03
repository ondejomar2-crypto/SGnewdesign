<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/db_connect.php';
require_role('resident');

$id=user()['id'];
$q=$pdo->prepare('SELECT * FROM emergency_requests WHERE user_id=? ORDER BY created_at DESC LIMIT 5');
$q->execute([$id]);
$requests=$q->fetchAll();
$q=$pdo->prepare('SELECT * FROM damage_reports WHERE user_id=? ORDER BY reported_at DESC LIMIT 5');
$q->execute([$id]);
$damages=$q->fetchAll();
$anns=$pdo->query('SELECT * FROM announcements WHERE is_published=1 ORDER BY created_at DESC LIMIT 3')->fetchAll();
$latestAnnouncement=$anns[0]??null;
$otherAnnouncements=array_slice($anns,1);
$n=$pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');
$n->execute([$id]);
$unread=$n->fetchColumn();
page_start('Resident Dashboard');
?>
<div class="page-title">
    <div>
        <span class="eyebrow">RESIDENT PORTAL</span>
        <h1>Welcome, <?=e(user()['first_name'])?>!</h1>
        <p>Stay informed and keep track of your community reports.</p>
    </div>
</div>
<div class="stats">
    <div class="stat"><small>Unread notifications</small><strong><?=$unread?></strong></div>
    <div class="stat"><small>Emergency requests</small><strong><?=$pdo->query('SELECT COUNT(*) FROM emergency_requests WHERE user_id='.(int)$id)->fetchColumn()?></strong></div>
    <div class="stat"><small>Damage reports</small><strong><?=$pdo->query('SELECT COUNT(*) FROM damage_reports WHERE user_id='.(int)$id)->fetchColumn()?></strong></div>
</div>
<section class="section dashboard-announcements">
    <div class="section-head">
        <div><span class="eyebrow">COMMUNITY UPDATES</span><h2>Latest announcement</h2></div>
        <a href="<?=url('resident/announcements.php')?>">View all announcements <span aria-hidden="true">→</span></a>
    </div>
    <?php if ($latestAnnouncement): ?>
        <article class="card announcement-feature">
            <div class="announcement-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h8M8 16h5"/></svg></div>
            <div class="announcement-copy">
                <span class="badge blue"><?=e($latestAnnouncement['category'])?></span>
                <h3><?=e($latestAnnouncement['title'])?></h3>
                <p><?=nl2br(e($latestAnnouncement['description']))?></p>
                <small><?=e($latestAnnouncement['created_at'])?></small>
            </div>
        </article>
        <?php if ($otherAnnouncements): ?>
            <div class="cards announcement-secondary">
                <?php foreach ($otherAnnouncements as $announcement): ?>
                    <article class="card">
                        <span class="badge blue"><?=e($announcement['category'])?></span>
                        <h3><?=e($announcement['title'])?></h3>
                        <p><?=nl2br(e($announcement['description']))?></p>
                        <small><?=e($announcement['created_at'])?></small>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="card announcement-empty">No announcements have been published yet.</div>
    <?php endif; ?>
</section>
<div class="quicklinks">
    <a class="btn primary" href="<?=url('resident/emergency_requests.php')?>">＋ Submit Emergency Request</a>
    <a class="btn outline" href="<?=url('resident/damage_reports.php')?>">＋ Submit Damage Report</a>
    <a class="btn outline" href="<?=url('resident/notifications.php')?>">Notifications (<?=$unread?>)</a>
</div>
<section class="section">
    <h2>Your recent emergency requests</h2>
    <?php if (!$requests): ?>
        <div class="card">You have not submitted an emergency request.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <tr><th>Type</th><th>Location</th><th>Priority</th><th>Status</th><th>Date</th></tr>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?=e($request['emergency_type'])?></td>
                        <td><?=e($request['location'])?></td>
                        <td><?=e($request['priority'])?></td>
                        <td><?=status_badge($request['status'])?></td>
                        <td><?=e($request['created_at'])?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</section>
<div class="disclaimer">Emergency requests are reviewed by authorized officials. Submission does not guarantee immediate rescue or response.</div>
<?php page_end(); ?>
