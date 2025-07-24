<style>
    :root {
        --accent-color: #009AAE;
        --accent-light: #00B8CC;
        --accent-dark: #007A8A;
        --sidebar-width: 280px;
        --header-height: 70px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
    }

    /* Sidebar Styles */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background: linear-gradient(180deg, var(--accent-color) 0%, var(--accent-dark) 100%);
        z-index: 1000;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 4px 0 20px rgba(0, 154, 174, 0.15);
    }

    .sidebar.collapsed {
        width: 80px;
    }

    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .sidebar-header .logo {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .sidebar-header .brand-text {
        color: white;
        font-weight: 600;
        font-size: 1.25rem;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .brand-text {
        opacity: 0;
    }

    .sidebar-nav {
        padding: 1rem 0;
    }

    .nav-item {
        margin: 0.25rem 1rem;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.875rem 1rem;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transform: translateX(5px);
    }

    .nav-link.active {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .nav-link i {
        font-size: 1.25rem;
        margin-right: 1rem;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .nav-link:hover i {
        transform: scale(1.1);
    }

    .nav-link span {
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .nav-link span {
        opacity: 0;
    }

    /* Main Content */
    .main-content {
        margin-left: var(--sidebar-width);
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .main-content.expanded {
        margin-left: 80px;
    }

    /* Header */
    .header {
        background: white;
        height: var(--header-height);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        padding: 0 2rem;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .sidebar-toggle {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: var(--accent-color);
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .sidebar-toggle:hover {
        background: rgba(0, 154, 174, 0.1);
        transform: rotate(180deg);
    }

    .header-title {
        margin-left: 1rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .header-actions {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 1rem;
        background: var(--accent-color);
        color: white;
        border-radius: 25px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .user-menu:hover {
        background: var(--accent-light);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 154, 174, 0.3);
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Content Area */
    .content {
        padding: 2rem;
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Cards */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--accent-color), var(--accent-light));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 154, 174, 0.15);
    }

    .stat-card:hover::before {
        transform: scaleX(1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--accent-color), var(--accent-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .stat-change {
        font-size: 0.85rem;
        font-weight: 600;
    }

    .stat-change.positive {
        color: #28a745;
    }

    .stat-change.negative {
        color: #dc3545;
    }

    /* Chart Card */
    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-top: 2rem;
    }

    .chart-placeholder {
        height: 300px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 50%, #dee2e6 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 1.1rem;
        position: relative;
        overflow: hidden;
    }

    .chart-placeholder::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(0, 154, 174, 0.1), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.show {
            transform: translateX(0);
        }
        
        .main-content {
            margin-left: 0;
        }
        
        .content {
            padding: 1rem;
        }
    }

    /* Loading Animation */
    .loading-bar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--accent-color);
        transform: scaleX(0);
        transform-origin: left;
        animation: loading 2s ease-in-out infinite;
        z-index: 9999;
    }

    @keyframes loading {
        0% { transform: scaleX(0); }
        50% { transform: scaleX(0.7); }
        100% { transform: scaleX(1); }
    }
</style>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="bi bi-speedometer2"></i>
        </div>
        <div class="brand-text">Inhibiciones</div>
        <?php print_r($tramites) ?>
    </div>
    
    <ul class="sidebar-nav list-unstyled">
        <li class="nav-item">
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($current_tramite === null) ? 'active' : '' ?>">
                <i class="bi bi-house"></i>
                <span>Inicio</span>
            </a>
        </li>
        <?php 
        // Debug: Check if tramites variable exists and has data
        if (isset($tramites) && !empty($tramites)): 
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
                <a href="<?= base_url('tramite/show/' . $tramite_id) ?>" class="nav-link <?= ($current_tramite == $tramite_id) ? 'active' : '' ?>">
                    <i class="bi bi-<?= $icon ?>"></i>
                    <span><?php echo $tramite_name; ?></span>
                </a>
            </li>
        <?php 
            endforeach; 
        else: 
        ?>
            <li class="nav-item">
                <div class="nav-link" style="color: rgba(255, 255, 255, 0.6);">
                    <i class="bi bi-info-circle"></i>
                    <span>No tramites available</span>
                </div>
            </li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Main Content -->
<main class="main-content" id="mainContent">
    <!-- Header -->
    <header class="header">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="header-title"><?= $title ?></h1>
        
        <div class="header-actions">
            <div class="dropdown">
                <a href="#" class="user-menu" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <i class="bi bi-person"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.9rem; font-weight: 600;"><?= $nombre ?></div>
                        <div style="font-size: 0.75rem; opacity: 0.8;"><?= $sector ?></div>
                    </div>
                    <i class="bi bi-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Ajustes</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href=" <?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Salir</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <div class="content">
        <?php if ($current_tramite === null): ?>
            <!-- Dashboard Home Content -->
            <!-- Welcome Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="mb-1">Welcome back, <?= $nombre ?>! 👋</h2>
                    <p class="text-muted">Here's what's happening with your dashboard today.</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="stat-value">Documentos</div>
                        <div class="stat-label"></div>
                        <div class="stat-change positive">
                            <i class="bi bi-arrow-up"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <div class="stat-value">Tramites</div>
                        <div class="stat-label"></div>
                        <div class="stat-change positive">
                            <i class="bi bi-arrow-up"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-cart"></i>
                        </div>
                        <div class="stat-value">Sectores</div>
                        <div class="stat-label"></div>
                        <div class="stat-change negative">
                            <i class="bi bi-arrow-down"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="row">
                <div class="col-12">
                    <div class="chart-card">
                        <h4 class="mb-3">Dashboard Overview</h4>
                        <div class="chart-placeholder">
                            <div class="text-center">
                                <i class="bi bi-bar-chart-line display-4 mb-3"></i>
                                <p>Dashboard analytics will be displayed here</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Tramite-specific Content -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="mb-1"><?= $title ?></h2>
                    <p class="text-muted">Gestión de <?= strtolower($title) ?></p>
                </div>
            </div>

            <!-- Tramite Content -->
            <div class="row">
                <div class="col-12">
                    <div class="chart-card">
                        <?php if ($current_tramite === 'solicitud'): ?>
                            <h4 class="mb-3">Nueva Solicitud de Inhibición</h4>
                            <div class="chart-placeholder">
                                <div class="text-center">
                                    <i class="bi bi-file-earmark-plus display-4 mb-3"></i>
                                    <p>Formulario para crear nueva solicitud de inhibición</p>
                                </div>
                            </div>
                        <?php elseif ($current_tramite === 'consulta'): ?>
                            <h4 class="mb-3">Consulta de Estado</h4>
                            <div class="chart-placeholder">
                                <div class="text-center">
                                    <i class="bi bi-search display-4 mb-3"></i>
                                    <p>Buscar y consultar el estado de trámites existentes</p>
                                </div>
                            </div>
                        <?php elseif ($current_tramite === 'reclamo'): ?>
                            <h4 class="mb-3">Gestión de Reclamos</h4>
                            <div class="chart-placeholder">
                                <div class="text-center">
                                    <i class="bi bi-exclamation-triangle display-4 mb-3"></i>
                                    <p>Formulario para presentar reclamos y seguimiento</p>
                                </div>
                            </div>
                        <?php elseif ($current_tramite === 'levantamiento'): ?>
                            <h4 class="mb-3">Levantamiento de Inhibición</h4>
                            <div class="chart-placeholder">
                                <div class="text-center">
                                    <i class="bi bi-arrow-up-circle display-4 mb-3"></i>
                                    <p>Solicitar levantamiento de inhibiciones existentes</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- Custom JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const mainContent = document.getElementById('mainContent');
        const loadingBar = document.getElementById('loadingBar');

        // Hide loading bar after page load
        setTimeout(() => {
            loadingBar.style.display = 'none';
        }, 1500);

        // Sidebar toggle functionality
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Mobile sidebar toggle
        if (window.innerWidth <= 768) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
            });

            // Close sidebar when clicking outside
            document.addEventListener('click', function(e) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            });
        }

        // Add hover effects for nav links (removed preventDefault to allow navigation)
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Add a subtle bounce animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Add hover effect to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.01)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });

        // Animate numbers on load
        const animateValue = (element, start, end, duration) => {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const currentValue = Math.floor(progress * (end - start) + start);
                element.textContent = currentValue.toLocaleString();
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        };

        // Animate stat values
        setTimeout(() => {
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(stat => {
                const text = stat.textContent;
                const number = parseInt(text.replace(/[^0-9]/g, ''));
                if (!isNaN(number)) {
                    stat.textContent = '0';
                    animateValue(stat, 0, number, 2000);
                    
                    // Add back currency symbol or percentage
                    if (text.includes('$')) {
                        const originalText = text;
                        const interval = setInterval(() => {
                            if (stat.textContent === number.toLocaleString()) {
                                stat.textContent = originalText;
                                clearInterval(interval);
                            }
                        }, 100);
                    }
                }
            });
        }, 500);
    });
</script>
