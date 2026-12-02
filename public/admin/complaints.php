<?php
require_once dirname(__DIR__, 2) . '/includes/app_init.php';
require_role(ROLE_ADMIN);

$overviewCounts = complaint_admin_counts();
$pendingReviewCount = ($overviewCounts['by_status'][STATUS_SUBMITTED] ?? 0)
    + ($overviewCounts['by_status'][STATUS_UNDER_REVIEW] ?? 0);
$resolvedCount = ($overviewCounts['by_status'][STATUS_RESOLVED] ?? 0)
    + ($overviewCounts['by_status'][STATUS_CLOSED] ?? 0);

$pageTitle   = 'All Complaints';
$layout      = 'app';
$pageScripts = ['js/pages/admin-complaints.js'];
require ICARS_ROOT . '/components/header.php';
?>
<div id="admin-complaints-app" class="complaints-dashboard">
    <div class="complaints-page-heading">
        <div>
            <p class="complaints-eyebrow">Complaint review</p>
            <h1 class="h3 mb-0">All Complaints</h1>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-reset">Reset filters</button>
    </div>

    <section class="complaint-summary-grid" aria-label="Complaint overview">
        <article class="complaint-summary-card summary-total">
            <div><p>Total complaints</p><strong><?= e($overviewCounts['total']) ?></strong><span>All submitted records</span></div>
            <span class="summary-icon" aria-hidden="true">↗</span>
        </article>
        <article class="complaint-summary-card summary-pending">
            <div><p>Pending review</p><strong><?= e($pendingReviewCount) ?></strong><span>Needs attention</span></div>
            <span class="summary-icon" aria-hidden="true">◷</span>
        </article>
        <article class="complaint-summary-card summary-resolved">
            <div><p>Resolved</p><strong><?= e($resolvedCount) ?></strong><span>Resolved or closed</span></div>
            <span class="summary-icon" aria-hidden="true">✓</span>
        </article>
    </section>

    <div class="card complaints-filter-card mb-3"><div class="card-body">
        <form id="filter-form" class="row g-2 complaints-filter-form" autocomplete="off">
            <div class="col-lg-6"><input type="search" class="form-control" id="filter-q" placeholder="Search number, title, location, submitter name or email" maxlength="100"></div>
            <div class="col-lg-3 col-md-6"><select class="form-select" id="filter-status"><option value="">All statuses</option></select></div>
            <div class="col-lg-3 col-md-6"><select class="form-select" id="filter-sort">
                <option value="newest">Newest first</option><option value="oldest">Oldest first</option>
                <option value="updated">Recently updated</option><option value="priority">Highest priority</option></select></div>
            <div class="col-lg-3 col-md-6"><select class="form-select" id="filter-category"><option value="">All categories</option><option value="none">No category</option></select></div>
            <div class="col-lg-3 col-md-6"><select class="form-select" id="filter-priority"><option value="">All priorities</option><option value="none">No priority</option></select></div>
            <div class="col-lg-3 col-md-6"><select class="form-select" id="filter-department"><option value="">All departments</option><option value="none">No department</option></select></div>
            <div class="col-lg-3 col-md-6"><select class="form-select" id="filter-assignee"><option value="">Any assignee</option><option value="none">Unassigned</option></select></div>
        </form>
    </div></div>

    <div class="card complaints-table-card"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr>
                <th>Number</th><th>Complaint</th><th>Category</th><th>Priority</th><th>Department / Assignee</th><th>Status</th><th>Submitted</th>
            </tr></thead>
            <tbody id="complaints-body"><tr><td colspan="7" class="text-center text-muted py-4">Loading…</td></tr></tbody>
        </table>
    </div></div>
    <div class="d-flex justify-content-between align-items-center mt-3 small">
        <span id="complaints-summary" class="text-muted"></span>
        <div class="btn-group">
            <button class="btn btn-outline-secondary btn-sm" id="btn-prev">Previous</button>
            <button class="btn btn-outline-secondary btn-sm" id="btn-next">Next</button>
        </div>
    </div>
</div>
<?php require ICARS_ROOT . '/components/footer.php'; ?>
