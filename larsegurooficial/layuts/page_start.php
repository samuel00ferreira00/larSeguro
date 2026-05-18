<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/view_helpers.php';

ensure_session_started();

$pageTitle = $pageTitle ?? 'Lar Seguro';
$bodyClass = $bodyClass ?? '';
$extraHeadContent = $extraHeadContent ?? '';
$guestOnly = $guestOnly ?? false;
$requireAuth = $requireAuth ?? false;
$allowedRoles = $allowedRoles ?? [];

if ($guestOnly) {
    require_guest_access();
}

if ($requireAuth) {
    require_authenticated_access($allowedRoles);
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars(asset('img/security.png'), ENT_QUOTES, 'UTF-8'); ?>">
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<?php if ($extraHeadContent !== ''): ?>
<?= $extraHeadContent ?>
<?php endif; ?>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/style.css'), ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body<?= $bodyClass !== '' ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : ''; ?>>
