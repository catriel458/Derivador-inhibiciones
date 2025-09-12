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
                <li><a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalSector"><i class="bi bi-arrow-left-right me-2"></i>Cambiar sector</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Salir</a></li>
            </ul>
        </div>
    </div>
</header>

<!-- Modal cambio de sector -->
<div class="modal fade" id="modalSector" tabindex="-1" role="dialog" aria-labelledby="sectorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title fs-5" id="sectorLabel">Cambio de Sector</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="text-muted" style="font-size: 0.9rem;">Seleccione entre los sectores disponibles</h4>
                
                <!-- You can load dynamic content from controller -->
                <?php if(isset($modal_data)): ?>
                    <p><?= $modal_data ?></p>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="saveModal">Cambiar</button>
            </div>
        </div>
    </div>
</div>
