<?php
$isAdmin = ($panelRole === 'admin');
$menus = $isAdmin ? [
    ['id' => 'beranda',   'label' => 'Beranda',      'href' => 'index.php',      'icon' => 'home'],
    ['id' => 'kategori',  'label' => 'Kategori',     'href' => 'kategori.php',   'icon' => 'grid'],
    ['id' => 'barang',    'label' => 'Data Alat',    'href' => 'barang.php',     'icon' => 'box'],
    ['id' => 'masuk',     'label' => 'Barang Masuk', 'href' => 'form_masuk.php', 'icon' => 'plus'],
    ['id' => 'transaksi', 'label' => 'Transaksi',    'href' => 'transaksi.php',  'icon' => 'layers'],
    ['id' => 'laporan',   'label' => 'Laporan',      'href' => 'laporan.php',    'icon' => 'sliders'],
] : [
    ['id' => 'beranda', 'label' => 'Beranda',      'href' => 'index.php',   'icon' => 'home'],
    ['id' => 'katalog', 'label' => 'Katalog Alat', 'href' => 'katalog.php', 'icon' => 'box'],
    ['id' => 'riwayat', 'label' => 'Riwayat Saya', 'href' => 'riwayat.php', 'icon' => 'layers'],
];

$namaUser     = $_SESSION['nama'] ?? ($isAdmin ? 'Koordinator INV' : 'User Mahasiswa');
$usernameUser = $_SESSION['username'] ?? ($isAdmin ? 'admin' : 'user');
$inisialUser  = strtoupper(substr($namaUser, 0, 1));

function renderSidebarIcon($name) {
    $icons = [
        'home'    => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"/></svg>',
        'grid'    => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>',
        'box'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
        'plus'    => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>',
        'layers'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/><polyline points="2 17 12 22 22 17"/></svg>',
        'sliders' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
        'logout'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
    ];
    return $icons[$name] ?? '';
}
?>
<aside id="appSidebar" class="sidebar no-print">
    <button type="button" id="sidebarToggle" class="sidebar-edge-toggle" title="Perkecil / Perluas Sidebar" aria-label="Toggle Sidebar">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
    </button>

    <div class="sidebar-top">
        <div class="sidebar-header">
            <div class="sidebar-brand-wrap">
                <span class="sidebar-logo-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F2AE7E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                        <line x1="12" y1="22.08" x2="12" y2="12"/>
                    </svg>
                </span>
                <div class="sidebar-brand-text">
                    <div class="sidebar-brand">STUDIO INV</div>
                    <div class="sidebar-sub"><?= $isAdmin ? 'Admin Studio' : 'Peminjam'; ?></div>
                </div>
            </div>
        </div>

        <nav class="nav flex-column sidebar-nav" id="sidebarNavList">
            <?php foreach ($menus as $menu): ?>
                <a class="nav-link <?= ($activeMenu === $menu['id']) ? 'active' : ''; ?>"
                    href="<?= aman($menu['href']); ?>"
                    data-tooltip="<?= aman($menu['label']); ?>">
                    <span class="nav-icon"><?= renderSidebarIcon($menu['icon']); ?></span>
                    <span class="sidebar-label"><?= aman($menu['label']); ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

    <div class="sidebar-bottom">
        <nav class="nav flex-column sidebar-nav sidebar-utility-nav">
            <a class="nav-link sidebar-logout-link"
                href="../logout.php"
                data-tooltip="Logout"
                onclick="return confirm('Keluar dari sistem STUDIO INV?');">
                <span class="nav-icon"><?= renderSidebarIcon('logout'); ?></span>
                <span class="sidebar-label">Logout</span>
            </a>
        </nav>

        <div class="sidebar-profile-card" title="<?= aman($namaUser); ?>">
            <div class="sidebar-avatar">
                <?= aman($inisialUser); ?>
                <span class="sidebar-status-dot"></span>
            </div>
            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name"><?= aman($namaUser); ?></div>
                <div class="sidebar-profile-role">@<?= aman($usernameUser); ?> &bull; <?= $isAdmin ? 'Admin' : 'User'; ?></div>
            </div>
            <a href="../logout.php" class="sidebar-profile-more" title="Keluar Sistem"
            onclick="return confirm('Keluar dari sistem STUDIO INV?');">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="5" r="1.8"/>
                    <circle cx="12" cy="12" r="1.8"/>
                    <circle cx="12" cy="19" r="1.8"/>
                </svg>
            </a>
        </div>
    </div>
</aside>
