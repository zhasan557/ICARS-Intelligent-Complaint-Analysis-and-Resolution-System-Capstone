<?php
require_once dirname(__DIR__, 2) . '/includes/app_init.php';
require_role(ROLE_STAFF);
$assignedComplaints = complaint_assigned_to_staff((int)auth_id());
$statusCounts = complaint_staff_dashboard_counts((int)auth_id());
$openCount = array_sum(array_diff_key($statusCounts, array_flip([STATUS_RESOLVED, STATUS_CLOSED])));
$resolvedCount = ($statusCounts[STATUS_RESOLVED] ?? 0) + ($statusCounts[STATUS_CLOSED] ?? 0);

$pageTitle   = 'Staff Dashboard';
$layout      = 'app';
$pageScripts = ['js/pages/dashboard.js'];
require ICARS_ROOT . '/components/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">Staff workspace</p><h1 class="h3 mb-1">Staff Dashboard</h1>
    <p class="text-muted mb-0">Welcome back, <?= e(auth_user()['name']) ?>. Here is your current workload.</p></div></div>

<div class="row g-3 mb-4 dashboard-metrics">
    <div class="col-6 col-lg-4"><div class="card metric-card metric-blue h-100"><div class="card-body"><span class="metric-label">Open workload</span><strong class="metric-value"><?= e($openCount) ?></strong><span class="metric-footnote">Assigned to you</span></div></div></div>
    <div class="col-6 col-lg-4"><div class="card metric-card metric-amber h-100"><div class="card-body"><span class="metric-label">In progress</span><strong class="metric-value"><?= e($statusCounts[STATUS_IN_PROGRESS] ?? 0) ?></strong><span class="metric-footnote">Currently being handled</span></div></div></div>
    <div class="col-6 col-lg-4"><div class="card metric-card metric-green h-100"><div class="card-body"><span class="metric-label">Resolved</span><strong class="metric-value"><?= e($resolvedCount) ?></strong><span class="metric-footnote">Resolved or closed</span></div></div></div>
</div>
<div class="d-flex align-items-center gap-2 mb-3 service-health"><span class="small text-muted">System health</span><span class="fw-semibold small" id="health-status">Checking…</span><span class="small text-muted" id="health-detail"></span></div>
<div class="card"><div class="card-body">
    <div class="section-heading"><div><p class="eyebrow">Work queue</p><h2 class="h5 mb-0">My assigned complaints</h2></div><span class="badge text-bg-primary"><?= e(count($assignedComplaints)) ?> open</span></div>
    <?php if (!$assignedComplaints): ?><p class="small text-muted mb-0">No open complaints are assigned to you.</p><?php else: ?>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Reference</th><th>Complaint</th><th>Category</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach($assignedComplaints as $item): ?><tr><td><?= e($item['complaint_no']) ?></td><td><?= e($item['title']) ?></td><td><?= e($item['category']??'—') ?></td><td><?= e($item['status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/complaint.php?id='.(int)$item['id'])) ?>">Review</a></td></tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
</div></div>
<?php require ICARS_ROOT . '/components/footer.php'; ?>
