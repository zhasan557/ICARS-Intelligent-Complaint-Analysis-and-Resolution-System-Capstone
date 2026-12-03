<?php
require_once dirname(__DIR__, 2) . '/includes/app_init.php';
require_role(ROLE_ADMIN);

$filters = [
    'q' => get_string('q'),
    'category' => get_string('category'),
    'priority' => get_string('priority'),
    'page' => max(1, (int)get_string('page', '1')),
];
$stats = complaint_knowledge_base_stats();
$result = complaint_knowledge_base_list($filters);
$categories = complaint_categories();
$priorities = complaint_levels();
$insight = complaint_knowledge_base_latest_insight();
$suggestion = $insight['suggestion'] ?? [];
$similarCategory = (int)($filters['category'] ?: ($suggestion['category_id'] ?? $insight['category_id'] ?? 0));
$similar = complaint_knowledge_base_similar_cases($similarCategory, (int)($insight['complaint_id'] ?? 0));

$formatDuration = static function (mixed $seconds): string {
    if ($seconds === null || !is_numeric($seconds) || (float)$seconds < 0) return '—';
    $minutes = (int)round((float)$seconds / 60);
    if ($minutes < 60) return $minutes . ' min';
    $hours = intdiv($minutes, 60);
    if ($hours < 24) return $hours . ' hr' . ($minutes % 60 ? ' ' . ($minutes % 60) . ' min' : '');
    $days = intdiv($hours, 24);
    return $days . ' day' . ($days === 1 ? '' : 's') . ($hours % 24 ? ' ' . ($hours % 24) . ' hr' : '');
};
$queryBase = array_filter(['q' => $filters['q'], 'category' => $filters['category'], 'priority' => $filters['priority']], static fn($v) => $v !== '');

$pageTitle = 'Historical Knowledge Base';
$layout = 'app';
require ICARS_ROOT . '/components/header.php';
?>
<div class="knowledge-page">
    <div class="knowledge-heading">
        <div><p class="eyebrow">Resolution intelligence</p><h1>Historical Knowledge Base</h1>
            <p>Learn from resolved complaints to improve future resolutions.</p></div>
        <a class="btn btn-outline-secondary" href="<?= e(url('admin/knowledge-base.php' . ($queryBase ? '?' . http_build_query($queryBase) : ''))) ?>">Refresh</a>
    </div>

    <div class="knowledge-stat-grid">
        <article class="card knowledge-stat"><span class="knowledge-stat-label">Total resolved cases</span><strong class="knowledge-stat-value"><?= $stats['total_cases'] > 0 ? e(number_format($stats['total_cases'])) : '—' ?></strong></article>
        <article class="card knowledge-stat"><span class="knowledge-stat-label">Average feedback rating</span><strong class="knowledge-stat-value"><?= $stats['avg_rating'] !== null ? e(number_format($stats['avg_rating'], 1)) . '<small>/5</small>' : '—' ?></strong><span class="small text-muted">From submitted feedback</span></article>
        <article class="card knowledge-stat"><span class="knowledge-stat-label">Average resolution time</span><strong class="knowledge-stat-value"><?= $stats['avg_seconds'] !== null ? e($formatDuration($stats['avg_seconds'])) : '—' ?></strong><span class="small text-muted">From complaint submission to resolution</span></article>
    </div>

    <section class="card mb-4" aria-label="Search historical complaints"><div class="card-body">
        <form method="get" class="knowledge-toolbar">
            <div><label class="form-label" for="kb-q">Search</label><input class="form-control" id="kb-q" type="search" name="q" value="<?= e($filters['q']) ?>" maxlength="100" placeholder="Title, description or complaint ID"></div>
            <div><label class="form-label" for="kb-category">Category</label><select class="form-select" id="kb-category" name="category"><option value="">All categories</option><?php foreach ($categories as $category): ?><option value="<?= e($category['id']) ?>"<?= (string)$category['id'] === $filters['category'] ? ' selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
            <div><label class="form-label" for="kb-priority">Priority</label><select class="form-select" id="kb-priority" name="priority"><option value="">All priorities</option><?php foreach ($priorities as $priority): ?><option value="<?= e($priority['id']) ?>"<?= (string)$priority['id'] === $filters['priority'] ? ' selected' : '' ?>><?= e($priority['name']) ?></option><?php endforeach; ?></select></div>
            <button class="btn btn-primary" type="submit">Search</button>
            <?php if ($queryBase): ?><a class="btn btn-outline-secondary" href="<?= e(url('admin/knowledge-base.php')) ?>">Clear</a><?php endif; ?>
        </form>
    </div></section>

    <section class="card mb-4" aria-labelledby="historical-cases-heading"><div class="card-body p-0">
        <div class="section-heading knowledge-table-heading"><div><p class="eyebrow">Resolved records</p><h2 id="historical-cases-heading" class="h5 mb-0">Historical complaints</h2></div><span class="small text-muted"><?= e(number_format($result['total'])) ?> cases</span></div>
        <?php if (!$result['cases']): ?><div class="empty-state"><strong>No resolved cases found</strong>Try changing your search or filters, or check back after complaints have been resolved and recorded.</div>
        <?php else: ?><div class="table-responsive knowledge-table-wrap"><table class="table knowledge-table mb-0"><thead><tr><th>Complaint</th><th>Category</th><th>Priority</th><th>Action taken</th><th>Resolution</th><th>Time</th><th>Feedback</th><th>Date</th></tr></thead><tbody>
            <?php foreach ($result['cases'] as $case): ?><tr>
                <td><a class="knowledge-cell-main" href="<?= e(url('admin/complaint.php?id=' . (int)$case['complaint_id'])) ?>"><?= e($case['complaint_no']) ?> · <?= e($case['title']) ?></a><span class="knowledge-cell-sub"><?= e(mb_strimwidth((string)$case['description'], 0, 120, '…')) ?></span></td>
                <td><span class="badge text-bg-info"><?= e($case['category'] ?: 'Unclassified') ?></span></td>
                <td><span class="badge <?= e(level_badge_class($case['priority'])) ?>"><?= e($case['priority'] ?: 'Not set') ?></span></td>
                <td><?= e($case['action_taken'] ?: '—') ?></td><td><?= e($case['resolution'] ?: '—') ?></td>
                <td class="text-nowrap"><?= e($formatDuration($case['resolution_seconds'])) ?></td>
                <td><?php if ($case['rating'] !== null): ?><span class="rating-value" aria-label="<?= e($case['rating']) ?> out of 5">★ <?= e($case['rating']) ?>/5</span><?php if ($case['feedback']): ?><span class="knowledge-cell-sub"><?= e(mb_strimwidth((string)$case['feedback'], 0, 90, '…')) ?></span><?php endif; ?><?php else: ?><span class="text-muted">No rating</span><?php endif; ?></td>
                <td class="text-nowrap small text-muted"><?= e(format_datetime($case['resolved_at'])) ?></td>
            </tr><?php endforeach; ?>
        </tbody></table></div>
        <div class="knowledge-pagination"><span class="pagination-summary">Page <?= e($result['page']) ?> of <?= e($result['pages']) ?></span><div class="d-flex gap-2">
            <?php if ($result['page'] > 1): ?><a class="btn btn-outline-secondary btn-sm" href="<?= e(url('admin/knowledge-base.php?' . http_build_query($queryBase + ['page' => $result['page'] - 1]))) ?>">Previous</a><?php endif; ?>
            <?php if ($result['page'] < $result['pages']): ?><a class="btn btn-outline-secondary btn-sm" href="<?= e(url('admin/knowledge-base.php?' . http_build_query($queryBase + ['page' => $result['page'] + 1]))) ?>">Next</a><?php endif; ?>
        </div></div><?php endif; ?>
    </div></section>

    <section class="knowledge-insight-grid" aria-label="Recommendation insight and similar cases">
        <article class="card knowledge-insight"><div class="card-body">
            <p class="eyebrow">Recommendation insight</p><h2 class="h5">How historical cases can help</h2>
            <?php if ($insight): ?>
                <p class="small text-muted mb-2">Based on recommendation for <?= e($insight['complaint_no']) ?> · <?= e($insight['title']) ?></p>
                <?php if (!empty($suggestion['rationale'])): ?>
                    <?php if (is_array($suggestion['rationale'])): ?><ul class="small text-muted mb-2"><?php foreach ($suggestion['rationale'] as $reason): ?><?php if (is_scalar($reason)): ?><li><?= e($reason) ?></li><?php endif; ?><?php endforeach; ?></ul>
                    <?php elseif (is_scalar($suggestion['rationale'])): ?><p><?= e($suggestion['rationale']) ?></p><?php endif; ?>
                <?php endif; ?>
                <?php if (!empty($suggestion['resolution']) && is_array($suggestion['resolution'])): ?><h3 class="h6 mt-3">Suggested actions</h3><ol><?php foreach ($suggestion['resolution'] as $step): ?><li><?= e($step) ?></li><?php endforeach; ?></ol><?php endif; ?>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <?php if (isset($suggestion['confidence']) && is_numeric($suggestion['confidence']) && (float)$suggestion['confidence'] >= 0 && (float)$suggestion['confidence'] <= 1): ?><span class="badge text-bg-primary">Match confidence <?= e(number_format((float)$suggestion['confidence'] * 100, 0)) ?>%</span><?php endif; ?>
                    <span class="badge text-bg-success">Supported by resolved history</span>
                    <?php if ($similarCategory > 0): ?><span class="badge text-bg-secondary"><?= e($similar['total']) ?> resolved cases in this category</span><?php endif; ?>
                </div>
                <?php if ($similar['cases']): ?><a class="btn btn-outline-primary btn-sm mt-3" href="#similar-cases">View similar cases</a><?php endif; ?>
            <?php else: ?><div class="empty-state compact"><strong>No historical recommendation yet</strong>Recommendations will appear here after the system finds a match with resolved cases.</div><?php endif; ?>
        </div></article>
        <article class="card" id="similar-cases"><div class="card-body">
            <div class="section-heading"><div><p class="eyebrow">Related records</p><h2 class="h5 mb-0">Similar resolved cases</h2></div><?php if ($similarCategory > 0): ?><span class="badge text-bg-secondary"><?= e($similar['total']) ?> cases</span><?php endif; ?></div>
            <?php if (!$similar['cases']): ?><div class="empty-state compact"><strong>No similar resolved cases available</strong>Select a category filter to explore resolved records in that category.</div>
            <?php else: ?><div class="knowledge-case-list"><?php foreach ($similar['cases'] as $case): ?><article class="knowledge-case">
                <h3><a href="<?= e(url('admin/complaint.php?id=' . (int)$case['complaint_id'])) ?>"><?= e($case['complaint_no']) ?> · <?= e($case['title']) ?></a></h3>
                <p class="mb-2"><?= e($case['category'] ?: 'Unclassified') ?> · <?= e($case['priority'] ?: 'Priority not set') ?></p>
                <p><strong>Action:</strong> <?= e($case['action_taken'] ?: '—') ?><br><strong>Resolution:</strong> <?= e($case['resolution'] ?: '—') ?></p>
                <p class="mt-2">Resolved in <?= e($formatDuration($case['resolution_seconds'])) ?> · <?= $case['rating'] !== null ? '★ ' . e($case['rating']) . '/5' : 'No feedback rating' ?></p>
            </article><?php endforeach; ?></div><?php endif; ?>
        </div></article>
    </section>
</div>
<?php require ICARS_ROOT . '/components/footer.php'; ?>
