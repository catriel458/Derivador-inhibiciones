<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white text-center">
                    <h5>
                        <i class="bi bi-person-gear"></i>
                        Modificar Perfil
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Información del usuario -->
                    <div class="bg-light p-3 rounded mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Logon:</strong> <?= $usuario->logon ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Nombre:</strong> <?= $usuario->nombre ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Apellido:</strong> <?= $usuario->apellido ?>
                            </div>
                        </div>
                    </div>

                    <h6><strong>Perfil del Usuario:</strong></h6>

                    <?= form_open('', ['id' => 'form-perfil']) ?>
                        <div class="perfil-tree border rounded p-3" style="max-height: 600px; overflow-y: auto;">
                            <?php if (!empty($sectores)): ?>
                                <?php foreach ($sectores as $sector): ?>
                                    <div class="sector-group mb-4 border rounded">
                                        <div class="sector-header bg-primary text-white p-3 rounded-top">
                                            <h6 class="mb-0 d-flex align-items-center justify-content-between">
                                                <span>
                                                    <i class="bi bi-building"></i> <?= $sector->nombre ?>
                                                </span>
                                                <span class="contador-sector badge bg-light text-dark">0/0</span>
                                            </h6>
                                        </div>
                                        
                                        <div class="sector-content p-3">
                                            <?php if (!empty($sector->tramites)): ?>
                                                <?php foreach ($sector->tramites as $tramite): ?>
                                                    <div class="tramite-group mb-3 border-start border-3 border-secondary ps-3">
                                                        <h6 class="text-secondary mb-2">
                                                            <i class="bi bi-file-text"></i> <?= $tramite->nombre ?>
                                                        </h6>
                                                        
                                                        <?php if (!empty($tramite->roles)): ?>
                                                            <div class="roles-container">
                                                                <?php foreach ($tramite->roles as $rol): ?>
                                                                    <?php 
                                                                        // Simplificado: solo sector y rol (sin trámite específico)
                                                                        $permiso_key = $sector->id . '_0_' . $rol->id;
                                                                        $checked = isset($perfil_actual[$permiso_key]) ? 'checked' : '';
                                                                    ?>
                                                                    <div class="form-check mb-2">
                                                                        <input class="form-check-input permiso-checkbox" 
                                                                               type="checkbox" 
                                                                               name="permisos[]" 
                                                                               value="<?= $permiso_key ?>" 
                                                                               id="permiso_<?= $permiso_key ?>" 
                                                                               <?= $checked ?>>
                                                                        <label class="form-check-label" for="permiso_<?= $permiso_key ?>">
                                                                            <i class="bi bi-person-badge"></i> 
                                                                            <?= $rol->nombre ?>
                                                                            <?php if (!empty($rol->descripcion)): ?>
                                                                                <small class="text-muted d-block"><?= $rol->descripcion ?></small>
                                                                            <?php endif; ?>
                                                                        </label>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <p class="text-muted"><em>No hay roles disponibles para este trámite</em></p>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <p class="text-muted"><em>No hay trámites disponibles para este sector</em></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-inbox"></i><br>
                                    No hay sectores disponibles
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg me-md-2">
                                <i class="bi bi-save"></i>
                                Guardar Cambios
                            </button>
                            <a href="<?= base_url('usuario_admin') ?>" class="btn btn-secondary btn-lg">
                                <i class="bi bi-arrow-left"></i>
                                Cancelar
                            </a>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Actualizar contadores de permisos
    function actualizarContadores() {
        document.querySelectorAll('.sector-group').forEach(function(sector) {
            const checkboxes = sector.querySelectorAll('.permiso-checkbox');
            const checked = sector.querySelectorAll('.permiso-checkbox:checked');
            const contador = sector.querySelector('.contador-sector');
            
            if (contador) {
                contador.textContent = checked.length + '/' + checkboxes.length;
                
                // Cambiar color del badge según el estado
                contador.className = 'contador-sector badge ';
                if (checked.length === 0) {
                    contador.className += 'bg-secondary';
                } else if (checked.length === checkboxes.length) {
                    contador.className += 'bg-success';
                } else {
                    contador.className += 'bg-warning text-dark';
                }
            }
        });
    }
    
    // Inicializar contadores
    actualizarContadores();
    
    // Actualizar contadores cuando cambien los checkboxes
    document.querySelectorAll('.permiso-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', actualizarContadores);
    });
    
    // Funcionalidad para seleccionar/deseleccionar todos los permisos de un sector
    document.querySelectorAll('.sector-header').forEach(function(header) {
        header.addEventListener('dblclick', function() {
            const sector = this.closest('.sector-group');
            const checkboxes = sector.querySelectorAll('.permiso-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = !allChecked;
            });
            
            actualizarContadores();
        });
    });
});
</script>

<style>
.perfil-tree {
    background: linear-gradient(145deg, #f8f9fa, #ffffff);
}

.sector-group {
    transition: all 0.3s ease;
}

.sector-group:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.sector-header {
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.sector-header:hover {
    background-color: #0056b3 !important;
}

.tramite-group {
    background: rgba(0,0,0,0.02);
    border-radius: 6px;
    padding: 15px;
}

.form-check {
    transition: all 0.3s ease;
}

.form-check:hover {
    background-color: rgba(0,123,255,0.1);
    border-radius: 4px;
    padding: 4px 8px;
    margin: -4px -8px 4px -8px;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.contador-sector {
    font-size: 11px;
    min-width: 40px;
}
</style>