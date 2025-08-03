<!-- Sidebar -->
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
        <?php if (isset($distribuidor) && !empty($distribuidor)): ?>
            <li class="nav-item">
                <a href="<?= base_url('distribuidores') ?>" class="nav-link <?= (isset($current_page) && $current_page === 'distribuidores') ? 'active' : '' ?>">
                    <i class="bi bi-share"></i>
                    <span>Distribuidores</span>
                </a>
            </li>
        <?php endif; ?>
        <br>
        <?= print_r($logon . '  ' . $sector_id); ?>
        <?= print_r($tramites); ?>
        <?php if (isset($tramites) && !empty($tramites)): ?>
            <?php foreach ($tramites as $tramite): ?>
                <li class="nav-item">
                    <a href="<?= base_url('tramite/show/' . $tramite->id) ?>" class="nav-link <?= (isset($current_tramite) && $current_tramite == $tramite->id) ? 'active' : '' ?>">
                        <i class="bi bi-<?= $icon ?>"></i>
                        <span><?= $tramite->nombre ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="nav-item">
                <div class="nav-link" style="color: rgba(255, 255, 255, 0.6);">
                    <i class="bi bi-info-circle"></i>
                    <span>Sin trámites disponibles</span>
                </div>
            </li>
        <?php endif; ?>
    </ul>
</nav>
