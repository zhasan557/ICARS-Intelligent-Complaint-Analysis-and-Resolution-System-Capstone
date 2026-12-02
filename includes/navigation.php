<?php
declare(strict_types=1);

/**
 * Sidebar menu per role. Later milestones append items here (no layout changes needed).
 * Each item: ['label' => string, 'path' => relative to public/]
 */
function nav_items(string $role): array
{
    $items = [
        ROLE_USER  => [
            ['label' => 'Dashboard', 'path' => 'user/dashboard.php', 'icon' => 'dashboard'],
            ['label' => 'Submit Complaint', 'path' => 'user/complaint-new.php', 'icon' => 'plus'],
            ['label' => 'My Complaints', 'path' => 'user/complaints.php', 'icon' => 'inbox'],
            ['label' => 'My Profile', 'path' => 'profile.php', 'icon' => 'user'],
        ],
        ROLE_STAFF => [
            ['label' => 'Dashboard', 'path' => 'staff/dashboard.php', 'icon' => 'dashboard'],
            // Next: Assigned Complaints
            ['label' => 'My Profile', 'path' => 'profile.php', 'icon' => 'user'],
        ],
        ROLE_ADMIN => [
            ['label' => 'Dashboard', 'path' => 'admin/dashboard.php', 'icon' => 'dashboard'],
            ['label' => 'Analytics', 'path' => 'admin/dashboard.php#admin-analytics', 'icon' => 'chart'],
            ['label' => 'Complaints', 'path' => 'admin/complaints.php', 'icon' => 'inbox'],
            ['label' => 'Knowledge Base', 'path' => 'admin/knowledge-base.php', 'icon' => 'book'],
            ['label' => 'User Management', 'path' => 'admin/users.php', 'icon' => 'users'],
            ['label' => 'AI Status', 'path' => 'admin/ai-status.php', 'icon' => 'spark'],
            ['label' => 'My Profile', 'path' => 'profile.php', 'icon' => 'user'],
        ],
    ];
    return $items[$role] ?? [];
}

/** Consistent, dependency-free line icons for the role navigation. */
function nav_icon(string $name): string
{
    $paths = [
        'dashboard' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'inbox' => '<path d="M4 5.5h16v13H4z"/><path d="M4 13h4l1.5 2h5L16 13h4"/>',
        'user' => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c.6-3.1 3.1-5 7-5s6.4 1.9 7 5"/>',
        'chart' => '<path d="M4 19.5h16"/><path d="M7 16V10m5 6V5m5 11v-8"/>',
        'users' => '<path d="M16 20v-1.2c0-2.1-1.8-3.8-4-3.8H7c-2.2 0-4 1.7-4 3.8V20"/><circle cx="9.5" cy="8" r="3.2"/><path d="M17 4.9a3.2 3.2 0 0 1 0 6.2M18 15h1c1.1 0 2 .9 2 2v1.5"/>',
        'book' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22z"/><path d="M4 5.5v14A2.5 2.5 0 0 1 6.5 17H20M8 7h8m-8 3h8"/>',
        'spark' => '<path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="m19 15 .8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>',
    ];
    return '<svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? $paths['dashboard']) . '</svg>';
}

function nav_is_active(string $path): bool
{
    $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    $aliases = ['admin/complaints.php' => ['admin/complaint.php'], 'user/complaints.php' => ['complaints/view.php']];   // detail pages keep their list highlighted
    foreach (array_merge([$path], $aliases[$path] ?? []) as $p) {
        if (str_ends_with($script, '/' . ltrim($p, '/'))) { return true; }
    }
    return false;
}
