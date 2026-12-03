<?php
require_once dirname(__DIR__, 2) . '/includes/app_init.php';
require_role(ROLE_USER);

$statusCounts = complaint_user_status_counts((int)auth_id());
$total = array_sum($statusCounts);
$resolvedTotal = ($statusCounts[STATUS_RESOLVED] ?? 0) + ($statusCounts[STATUS_CLOSED] ?? 0);
$activeTotal = max(0, $total - $resolvedTotal);
$recent = complaint_list_for_user((int)auth_id(), ['per_page' => 5])['complaints'];

$pageTitle = 'User Dashboard';
$layout    = 'app';
require ICARS_ROOT . '/components/header.php';
?>
<div class="page-heading">
    <div><p class="eyebrow">Your account</p><h1 class="h3 mb-1">User Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, <?= e(auth_user()['name']) ?>. Here’s the latest on your reports.</p></div>
    <a href="<?= e(url('user/complaint-new.php')) ?>" class="btn btn-primary">Submit a complaint</a>
</div>

<div class="row g-3 mb-4 dashboard-metrics">
    <div class="col-6 col-lg-3"><a class="metric-link" href="<?= e(url('user/complaints.php')) ?>"><div class="card metric-card metric-blue h-100"><div class="card-body">
        <span class="metric-label">All complaints</span><strong class="metric-value"><?= e($total) ?></strong><span class="metric-footnote">View your reports</span>
    </div></div></a></div>
    <div class="col-6 col-lg-3"><a class="metric-link" href="<?= e(url('user/complaints.php')) ?>"><div class="card metric-card metric-amber h-100"><div class="card-body">
        <span class="metric-label">Active</span><strong class="metric-value"><?= e($activeTotal) ?></strong><span class="metric-footnote">Being reviewed or worked on</span>
    </div></div></a></div>
    <div class="col-6 col-lg-3"><a class="metric-link" href="<?= e(url('user/complaints.php?status=Resolved')) ?>"><div class="card metric-card metric-green h-100"><div class="card-body">
        <span class="metric-label">Resolved</span><strong class="metric-value"><?= e($resolvedTotal) ?></strong><span class="metric-footnote">Resolved or closed</span>
    </div></div></a></div>
    <div class="col-6 col-lg-3"><a class="metric-link" href="<?= e(url('user/complaint-new.php')) ?>"><div class="card metric-card metric-neutral h-100"><div class="card-body">
        <span class="metric-label">Quick action</span><span class="metric-action-title">Report an issue</span><span class="metric-footnote">Start a new complaint</span>
    </div></div></a></div>
</div>

<div class="card"><div class="card-body">
    <div class="section-heading"><div><p class="eyebrow">Your activity</p><h2 class="h5 mb-0">Recent complaints</h2></div><a href="<?= e(url('user/complaints.php')) ?>" class="btn btn-outline-secondary btn-sm">View all</a></div>
    <?php if (!$recent): ?>
        <p class="text-muted small mb-0">You have not submitted any complaints yet.</p>
    <?php else: ?>
        <div class="list-group list-group-flush recent-complaints-list">
        <?php foreach ($recent as $r): ?>
            <a class="list-group-item list-group-item-action recent-complaint-item"
               href="<?= e(url('complaints/view.php?id=' . (int)$r['id'])) ?>">
                <span class="recent-complaint-copy">
                    <span class="recent-complaint-meta">
                        <span class="recent-complaint-number"><?= e($r['complaint_no']) ?></span>
                        <span class="recent-complaint-status-label">Status</span>
                        <span class="badge <?= e(status_badge_class($r['status'])) ?> recent-complaint-status"><?= e($r['status']) ?></span>
                    </span>
                    <span class="recent-complaint-title"><?= e($r['title']) ?></span>
                </span>
                <span class="recent-complaint-arrow" aria-hidden="true">→</span>
            </a>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div></div>
<?php require ICARS_ROOT . '/components/footer.php'; ?>
