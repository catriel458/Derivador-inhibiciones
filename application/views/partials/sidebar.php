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
        <?php if (isset($tramites) && !empty($tramites)): ?>
            <?php 
            $tramite_icons = array(
                1 => 'file-earmark-plus',    // Assuming tramite_id 1 is solicitud
                2 => 'search',               // Assuming tramite_id 2 is consulta
                3 => 'exclamation-triangle', // Assuming tramite_id 3 is reclamo
                4 => 'arrow-up-circle'       // Assuming tramite_id 4 is levantamiento
            );
            foreach ($tramites as $tramite_id => $tramite_name): 
                $icon = isset($tramite_icons[$tramite_id]) ? $tramite_icons[$tramite_id] : 'file-earmark';
            ?>
                <li class="nav-item">
                    <a href="<?= base_url('tramite/show/' . $tramite_id) ?>" class="nav-link <?= (isset($current_tramite) && $current_tramite == $tramite_id) ? 'active' : '' ?>">
                        <i class="bi bi-<?= $icon ?>"></i>
                        <span><?= $tramite_name ?></span>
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
