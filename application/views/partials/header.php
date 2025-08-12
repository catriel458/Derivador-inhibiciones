<!-- Header -->
<header class="header">
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>
    <!-- <h1 class="header-title"><?= isset($title) ? $title : 'Dashboard' ?></h1> -->
    
    <div class="header-actions">
        <div class="dropdown">
            <a href="#" class="user-menu" data-bs-toggle="dropdown">
                <div class="user-avatar">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <div style="font-size: 0.9rem; font-weight: 600;"><?= $nombre ?></div>
                    <div style="font-size: 0.75rem; opacity: 0.8;"><?= isset($sector) ? $sector : 'Medidas Cautelares' ?></div>
                </div>
                <i class="bi bi-chevron-down"></i>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Ajustes</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Salir</a></li>
            </ul>
        </div>
    </div>
</header>
