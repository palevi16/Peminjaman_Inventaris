<?php
$pageTitle = $pageTitle ?? 'STUDIO INV';
$activeMenu = $activeMenu ?? '';
$panelRole = $_SESSION['role'] ?? 'user';
$roleBadgeText = ($panelRole === 'admin')
    ? (($_SESSION['username'] ?? 'Admin') . ' — Koordinator Inventaris')
    : (($_SESSION['username'] ?? 'User') . ' — Peminjam Aktif');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= aman($pageTitle); ?> - STUDIO INV</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css'); ?>" rel="stylesheet">
    <script>
        if (localStorage.getItem('studioInvSidebarCollapsed') === '1') {
            document.documentElement.classList.add('sidebar-is-collapsed', 'sidebar-no-anim');
        }
    </script>
</head>
<body>
<div class="app-shell">
<?php require_once __DIR__ . '/sidebar.php'; ?>
<div class="content-wrapper">
    <header class="topbar no-print">
        <h1 class="topbar-title"><?= aman($pageTitle); ?></h1>
        <span class="topbar-pill"><?= aman($roleBadgeText); ?></span>
    </header>
    <main class="main-content">
        <?php
        $notifikasi = ambilNotifikasi();
        if ($notifikasi):
            $alertClass = $notifikasi['jenis'] === 'success' ? 'alert-success' : 'alert-danger';
        ?>
            <div class="alert <?= $alertClass; ?> alert-dismissible fade show no-print" role="alert">
                <?= aman($notifikasi['pesan']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
