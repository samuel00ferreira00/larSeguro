<?php
$flash = flash_pull();

if ($flash === null || ($flash['message'] ?? '') === '') {
    return;
}

$type = $flash['type'] ?? 'info';
$classes = [
    'success' => 'alert-success',
    'error' => 'alert-danger',
    'warning' => 'alert-warning',
    'info' => 'alert-primary',
];
$alertClass = $classes[$type] ?? $classes['info'];
?>
    <div class="container pt-4">
        <div class="alert <?= htmlspecialchars($alertClass, ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show shadow-sm" role="alert">
            <?= htmlspecialchars((string) $flash['message'], ENT_QUOTES, 'UTF-8'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    </div>
