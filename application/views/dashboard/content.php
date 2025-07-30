<!-- Dashboard Content -->
<?php if (isset($tramites) && !empty($tramites)): ?>
<div class="row mt-4">
    <div class="col-12">
        <div class="chart-card">
            <h5 class="mb-4">Accesos Rápidos</h5>
            <div class="row">
                <?php foreach ($tramites as $tramite_id => $tramite_name): ?>
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('tramite/show/' . $tramite_id) ?>" class="text-decoration-none">
                            <div class="stat-card text-center">
                                <div class="stat-icon mx-auto">
                                    <i class="bi bi-arrow-right"></i>
                                </div>
                                <h6 class="mb-0"><?= $tramite_name ?></h6>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-file-earmark-plus"></i>
            </div>
            <div class="stat-value">24</div>
            <div class="stat-label">
                <?php foreach ($documentos as $doc): ?>
                <p><?= $doc->name ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<!--   
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-value">156</div>
            <div class="stat-label">Trámites Completados</div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up"></i> +8% vs mes anterior
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-clock"></i>
            </div>
            <div class="stat-value">3.2</div>
            <div class="stat-label">Días Promedio</div>
            <div class="stat-change negative">
                <i class="bi bi-arrow-down"></i> -5% vs mes anterior
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-value">89%</div>
            <div class="stat-label">Satisfacción</div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up"></i> +2% vs mes anterior
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="chart-card">
            <h5 class="mb-4">Actividad de Trámites - Últimos 30 días</h5>
            <div class="chart-placeholder">
                <div>
                    <i class="bi bi-bar-chart-line" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <div>Gráfico de actividad se mostrará aquí</div>
                </div>
            </div>
        </div>
    </div>
</div> -->


