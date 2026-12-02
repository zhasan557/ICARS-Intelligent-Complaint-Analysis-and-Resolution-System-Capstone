<?php
require_once dirname(__DIR__, 2) . '/includes/app_init.php';
require_role(ROLE_ADMIN);

$counts = complaint_admin_counts();
$usersTotal = user_admin_total_count();
$pendingTotal = ($counts['by_status'][STATUS_SUBMITTED] ?? 0) + ($counts['by_status'][STATUS_UNDER_REVIEW] ?? 0);
$resolvedTotal = ($counts['by_status'][STATUS_RESOLVED] ?? 0) + ($counts['by_status'][STATUS_CLOSED] ?? 0);
$recentComplaints = complaint_admin_list(['page' => 1, 'per_page' => 5])['complaints'];

$pageTitle   = 'Admin Dashboard';
$layout      = 'app';
$pageScripts = ['js/pages/dashboard.js', 'js/pages/admin-analytics.js'];
require ICARS_ROOT . '/components/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">Administration</p><h1 class="h3 mb-1">Admin Dashboard</h1>
    <p class="text-muted mb-0">Welcome back, <?= e(auth_user()['name']) ?>. Here’s the current service overview.</p></div></div>

<div class="row g-3 mb-4 dashboard-metrics">
    <div class="col-6 col-xl-3"><a class="metric-link" href="<?= e(url('admin/complaints.php')) ?>"><div class="card metric-card metric-blue h-100"><div class="card-body">
        <span class="metric-label">Total complaints</span><strong class="metric-value"><?= e($counts['total']) ?></strong><span class="metric-footnote">All submitted records</span>
    </div></div></a></div>
    <div class="col-6 col-xl-3"><div class="card metric-card metric-amber h-100"><div class="card-body">
        <span class="metric-label">Awaiting review</span><strong class="metric-value"><?= e($pendingTotal) ?></strong><span class="metric-footnote">Submitted or under review</span>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card metric-card metric-green h-100"><div class="card-body">
        <span class="metric-label">Resolved</span><strong class="metric-value"><?= e($resolvedTotal) ?></strong><span class="metric-footnote">Resolved or closed</span>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card metric-card metric-red h-100"><div class="card-body">
        <span class="metric-label">Critical open</span><strong class="metric-value"><?= e($counts['critical']) ?></strong><span class="metric-footnote">Needs priority attention</span>
    </div></div></div>
    <div class="col-6 col-xl-3"><a class="metric-link" href="<?= e(url('admin/users.php')) ?>"><div class="card metric-card metric-neutral h-100"><div class="card-body">
        <span class="metric-label">Total users</span><strong class="metric-value"><?= e($usersTotal) ?></strong><span class="metric-footnote">Across all account roles</span>
    </div></div></a></div>
    <div class="col-6 col-xl-3"><a class="metric-link" href="<?= e(url('admin/complaints.php?assignee=none')) ?>"><div class="card metric-card metric-neutral h-100"><div class="card-body">
        <span class="metric-label">Unassigned open</span><strong class="metric-value"><?= e($counts['unassigned']) ?></strong><span class="metric-footnote">Awaiting staff assignment</span>
    </div></div></a></div>
</div>

<div class="row g-3">
    <div class="col-lg-8"><div class="card h-100"><div class="card-body">
        <h2 class="h6 text-uppercase text-muted mb-3">Complaints by status</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($counts['by_status'] as $name => $n): ?>
                <a class="text-decoration-none" href="<?= e(url('admin/complaints.php?status=' . urlencode($name))) ?>">
                    <span class="badge <?= e(status_badge_class($name)) ?> fs-6 fw-normal"><?= e($name) ?>: <?= e($n) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <div class="text-muted small">Server &amp; database</div>
        <div class="fw-semibold" id="health-status">Checking…</div>
        <div class="small text-muted" id="health-detail"></div>
    </div></div></div>
</div>

<section class="card mt-4" aria-labelledby="recent-complaints-heading"><div class="card-body">
    <div class="section-heading"><div><p class="eyebrow">Queue snapshot</p><h2 id="recent-complaints-heading" class="h5 mb-0">Recent complaints</h2></div><a href="<?= e(url('admin/complaints.php')) ?>" class="btn btn-outline-secondary btn-sm">View all</a></div>
    <?php if (!$recentComplaints): ?><div class="empty-state"><strong>No complaints yet</strong>New reports will appear here.</div>
    <?php else: ?><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Reference</th><th>Complaint</th><th>Category</th><th>Priority</th><th>Status</th><th>Submitted</th></tr></thead><tbody>
        <?php foreach ($recentComplaints as $item): ?><tr>
            <td class="text-nowrap"><a href="<?= e(url('admin/complaint.php?id=' . (int)$item['id'])) ?>"><?= e($item['complaint_no']) ?></a></td>
            <td><a class="table-primary-link" href="<?= e(url('admin/complaint.php?id=' . (int)$item['id'])) ?>"><?= e($item['title']) ?></a><span class="d-block small text-muted"><?= e($item['submitter']) ?></span></td>
            <td><?= e($item['category'] ?: 'Unclassified') ?></td><td><?= $item['priority'] ? '<span class="badge ' . e(level_badge_class($item['priority'])) . '">' . e($item['priority']) . '</span>' : '<span class="text-muted">—</span>' ?></td>
            <td><span class="badge <?= e(status_badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td><td class="text-nowrap small text-muted"><?= e(format_datetime($item['created_at'])) ?></td>
        </tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
</div></section>

<section id="admin-analytics" class="mt-5" aria-labelledby="analytics-heading">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div><h2 id="analytics-heading" class="h4 mb-1">Complaint analytics</h2>
            <p class="small text-muted mb-0">Volume and resolution metrics use complaints submitted in the selected period. Department workload shows the current open backlog.</p></div>
        <div><label class="form-label small mb-1" for="analytics-period">Reporting period</label>
            <select class="form-select form-select-sm" id="analytics-period"><option value="30">Last 30 days</option><option value="90" selected>Last 90 days</option><option value="365">Last 12 months</option><option value="all">All time</option></select></div>
    </div>
    <div id="analytics-error" class="alert alert-danger d-none" role="alert"></div>
    <div id="analytics-loading" class="small text-muted mb-3" aria-live="polite">Loading analytics…</div>
    <div class="row g-3 mb-3" id="analytics-metrics">
        <?php foreach ([['volume','Complaint volume'],['resolution_rate','Resolution rate'],['average_resolution_hours','Average resolution time'],['resolved','Resolved complaints']] as [$key,$label]): ?>
        <div class="col-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="small text-muted"><?= e($label) ?></div><div class="h3 mb-0" data-metric="<?= e($key) ?>">—</div></div></div></div>
        <?php endforeach; ?>
    </div>
    <div class="row g-3">
        <?php foreach ([['volume-trend','Complaint volume trend'],['recurring-trends','Recurring complaint trends'],['category-distribution','Category distribution'],['priority-distribution','Priority distribution'],['department-workload','Current department workload']] as [$id,$title]): ?>
        <div class="col-lg-6"><div class="card h-100"><div class="card-body"><h3 class="h6 text-uppercase text-muted mb-3"><?= e($title) ?></h3><div id="<?= e($id) ?>" class="analytics-chart" role="img" aria-label="<?= e($title) ?>"></div></div></div></div>
        <?php endforeach; ?>
    </div>
</section>
<?php require ICARS_ROOT . '/components/footer.php'; ?>
