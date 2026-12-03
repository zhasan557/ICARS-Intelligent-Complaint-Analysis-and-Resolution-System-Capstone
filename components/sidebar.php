<aside class="app-sidebar" id="app-sidebar" aria-label="Primary navigation">
    <div class="sidebar-section-label">Workspace</div>
    <nav class="list-group list-group-flush" aria-label="Workspace">
        <?php foreach (nav_items((string)auth_role()) as $item): ?>
            <a href="<?= e(url($item['path'])) ?>"
               class="list-group-item list-group-item-action<?= nav_is_active($item['path']) ? ' active' : '' ?>">
                <?= nav_icon((string)($item['icon'] ?? 'dashboard')) ?>
                <?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-footer-copy"><span class="sidebar-status-dot" aria-hidden="true"></span><span>Secure workspace</span></div>
        <span class="sidebar-footer-note">Complaint services portal</span>
    </div>
</aside>
