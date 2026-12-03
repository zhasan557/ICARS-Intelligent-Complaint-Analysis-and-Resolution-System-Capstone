<?php
/**
 * Page header. Set BEFORE including:
 *   $pageTitle (string)   $layout ('guest' | 'app')   $bodyClass (optional)
 */
$pageTitle = $pageTitle ?? config('app.name');
$layout    = $layout ?? 'guest';
$bodyClass = $bodyClass ?? '';
$user      = auth_user();
$nameParts = $user ? (preg_split('/\s+/', trim((string)$user['name'])) ?: []) : [];
$avatarInitials = $user ? strtoupper(substr($nameParts[0] ?? 'I', 0, 1) . substr($nameParts[1] ?? '', 0, 1)) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="base-url" content="<?= e(base_url()) ?>">
    <meta name="password-min" content="<?= e((int)config('security.password_min_length', 8)) ?>">
    <title><?= e($pageTitle) ?> · <?= e(config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?> layout-<?= e($layout) ?>">

<header class="app-navbar">
    <div class="topbar-inner">
        <?php if ($layout === 'app' && $user): ?>
            <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-controls="app-sidebar" aria-expanded="false" aria-label="Open navigation">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        <?php endif; ?>
        <a class="navbar-brand" href="<?= e(url($user ? auth_dashboard_path() : '')) ?>">
            <span class="brand-mark" aria-hidden="true">IC</span><span><?= e(config('app.name')) ?></span>
        </a>
        <?php if ($layout === 'app' && $user): ?>
            <div class="topbar-page-title" aria-current="page"><?= e($pageTitle) ?></div>
        <?php endif; ?>
        <div class="topbar-actions">
            <?php if ($user): ?>
                <a class="account-link" href="<?= e(url('profile.php')) ?>" aria-label="Profile: <?= e($user['name']) ?>">
                    <span class="user-avatar" aria-hidden="true"><?= e($avatarInitials) ?></span>
                    <span class="account-copy"><strong><?= e($user['name']) ?></strong><span><?= e(ucfirst($user['role'])) ?></span></span>
                </a>
                <form method="post" action="<?= e(url('auth/logout.php')) ?>" class="logout-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            <?php else: ?>
                <a class="btn btn-outline-secondary btn-sm" href="<?= e(url('auth/register.php')) ?>">Create account</a>
                <a class="btn btn-primary btn-sm" href="<?= e(url('auth/login.php')) ?>">Sign in</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php if ($layout === 'app' && $user): ?>
<div class="app-shell" id="app-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <button type="button" class="app-sidebar-backdrop" id="sidebar-backdrop" aria-label="Close navigation" tabindex="-1"></button>
    <main class="app-main">
<?php else: ?>
<main class="container py-5">
<?php endif; ?>

<?php require __DIR__ . '/flash.php'; ?>
