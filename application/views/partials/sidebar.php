<!-- Sidebar -->
<style>
/* CSS mínimo para fix del scroll - respetando diseño original */
.sidebar {
    height: 100vh !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
}

.sidebar::-webkit-scrollbar {
    width: 4px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.1);
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.3);
    border-radius: 2px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255,255,255,0.5);
}
</style>

<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="bi bi-speedometer2"></i>
        </div>
        <div class="brand-text">Inhibiciones</div>
    </div>
    
    <ul class="sidebar-nav list-unstyled">
        <li class="nav-item">
            <a href="<?= base_url('user') ?>" class="nav-link <?= (isset($current_page) && $current_page === 'dashboard') ? 'active' : '' ?>">
                <i class="bi bi-house"></i>
                <span>Inicio</span>
            </a>
        </li>
        <?php if (isset($is_distribuidor) && $is_distribuidor): ?>
            <li class="nav-item">
                <a href="<?= base_url('distribuidores') ?>" class="nav-link <?= (isset($current_page) && $current_page === 'distribuidores') ? 'active' : '' ?>">
                    <i class="bi bi-share"></i>
                    <span>Distribuidores</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
    
    <?php if (isset($tramites) && !empty($tramites)): ?>
        <div style="width: 75%; border-top: 2px solid rgba(255, 255, 255, 0.3); margin: 0 auto; border-radius: 1rem;"></div>
        <h4 style="color: rgba(255, 255, 255, 0.4); text-align: center; margin-top: 1rem; margin-bottom:0;">Tramites</h4>
        <ul class="sidebar-nav list-unstyled">
            <?php foreach ($tramites as $tramite): ?>
                <li class="nav-item">
                    <a href="<?= base_url('tramite/show/' . $tramite->id) ?>" class="nav-link <?= (isset($current_tramite) && $current_tramite == $tramite->id) ? 'active' : '' ?>">
                        <span><?= $tramite->nombre ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <ul class="sidebar-nav list-unstyled">
            <li class="nav-item">
                <div class="nav-link" style="color: rgba(255, 255, 255, 0.6);">
                    <i class="bi bi-info-circle"></i>
                    <span>No tenés trámites habilitados para este sector</span>
                </div>
            </li>
        </ul>
    <?php endif; ?>
    
    <?php if ((isset($is_distribuidor) && $is_distribuidor) || (isset($is_admin) && $is_admin)): ?>
    <div style="width: 75%; border-top: 2px solid rgba(255, 255, 255, 0.3); margin: 1rem auto 0; border-radius: 1rem;"></div>
    <h4 style="color: rgba(255, 255, 255, 0.4); text-align: center; margin-top: 1rem; margin-bottom:0;">Administración</h4>
    <ul class="sidebar-nav list-unstyled">
        <?php if (isset($is_distribuidor) && $is_distribuidor): ?>
            <li class="nav-item">
                <a href="<?= base_url('usuario_admin') ?>" class="nav-link <?= (isset($current_page) && $current_page === 'admin_usuarios') ? 'active' : '' ?>">
                    <i class="bi bi-people-fill"></i>
                    <span>Adm. Usuarios</span>
                </a>
            </li>
        <?php endif; ?>
        
        <?php if (isset($is_admin) && $is_admin): ?>
            <li class="nav-item">
                <a href="<?= base_url('admin') ?>" class="nav-link <?= (isset($current_page) && $current_page == 'admin') ? 'active' : '' ?>">
                    <i class="bi bi-gear"></i>
                    <span>Admin</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <?php endif; ?>
</nav>