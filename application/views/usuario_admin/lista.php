<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-people-fill"></i> Lista de Usuarios</h4>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i>
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle"></i>
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Filtros de búsqueda -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" id="buscar-usuario" class="form-control" 
                                       placeholder="Buscar por logon, apellido o nombre...">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select id="filtro-estado" class="form-control">
                                <option value="">Todos los estados</option>
                                <option value="activo">Solo activos</option>
                                <option value="inactivo">Solo suspendidos</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>LOGON</th>
                                    <th>APELLIDO</th>
                                    <th>NOMBRE</th>
                                    <th>ESTADO</th>
                                    <th>ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($usuarios)): ?>
                                    <?php foreach ($usuarios as $usuario): ?>
                                        <tr class="<?= ($usuario->activo == 1) ? '' : 'table-warning' ?>">
                                            <td><strong><?= $usuario->logon ?></strong></td>
                                            <td><?= $usuario->apellido ?></td>
                                            <td><?= $usuario->nombre ?></td>
                                            <td>
                                                <?php if ($usuario->activo == 1): ?>
                                                    <span class="badge bg-success">Activo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Suspendido</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <!-- Botón principal: Perfil (más visible) -->
                                                <a href="<?= base_url('usuario_admin/configurar_perfil/' . $usuario->logon) ?>" 
                                                   class="btn btn-primary me-2">
                                                    <i class="bi bi-person-gear"></i>
                                                    Configurar Perfil
                                                </a>

                                                <!-- Menú desplegable para acciones sensibles -->
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" 
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-gear"></i>
                                                        Más
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <?php if ($usuario->activo == 1): ?>
                                                            <li>
                                                                <a class="dropdown-item text-warning suspender-usuario" 
                                                                   href="#" 
                                                                   data-logon="<?= $usuario->logon ?>"
                                                                   data-nombre="<?= $usuario->nombre . ' ' . $usuario->apellido ?>">
                                                                    <i class="bi bi-pause-circle"></i>
                                                                    Suspender Usuario
                                                                </a>
                                                            </li>
                                                        <?php else: ?>
                                                            <li>
                                                                <a class="dropdown-item text-success" 
                                                                   href="<?= base_url('usuario_admin/cambiar_estado/' . $usuario->logon) ?>">
                                                                    <i class="bi bi-play-circle"></i>
                                                                    Habilitar Usuario
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox"></i><br>
                                            No se encontraron usuarios
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para suspender -->
<div class="modal fade" id="modalSuspender" tabindex="-1" aria-labelledby="modalSuspenderLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modalSuspenderLabel">
                    <i class="bi bi-exclamation-triangle"></i>
                    Confirmar Suspensión
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <strong>¡Atención!</strong> Está a punto de suspender al usuario:
                </div>
                <div class="text-center mb-3">
                    <h6 id="nombreUsuario" class="text-danger"></h6>
                </div>
                <p>Esta acción deshabilitará temporalmente el acceso del usuario al sistema. ¿Está seguro que desea continuar?</p>
                
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="confirmarSuspension">
                    <label class="form-check-label text-danger" for="confirmarSuspension">
                        <strong>Sí, entiendo que voy a suspender este usuario</strong>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </button>
                <a href="#" id="btnConfirmarSuspension" class="btn btn-warning disabled">
                    <i class="bi bi-pause-circle"></i>
                    Suspender Usuario
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Funcionalidad de búsqueda (igual que antes)
    const buscarInput = document.getElementById('buscar-usuario');
    const filtroEstado = document.getElementById('filtro-estado');
    
    function filtrarTabla() {
        const textoBusqueda = buscarInput.value.toLowerCase();
        const estadoFiltro = filtroEstado.value;
        const filas = document.querySelectorAll('tbody tr');
        
        filas.forEach(function(fila) {
            if (fila.querySelector('td[colspan]')) return;
            
            const logon = fila.cells[0].textContent.toLowerCase();
            const apellido = fila.cells[1].textContent.toLowerCase();
            const nombre = fila.cells[2].textContent.toLowerCase();
            const esActivo = fila.querySelector('.badge').classList.contains('bg-success');
            
            let mostrar = true;
            
            if (textoBusqueda && !logon.includes(textoBusqueda) && 
                !apellido.includes(textoBusqueda) && !nombre.includes(textoBusqueda)) {
                mostrar = false;
            }
            
            if (estadoFiltro === 'activo' && !esActivo) {
                mostrar = false;
            } else if (estadoFiltro === 'inactivo' && esActivo) {
                mostrar = false;
            }
            
            fila.style.display = mostrar ? '' : 'none';
        });
    }
    
    buscarInput.addEventListener('keyup', filtrarTabla);
    filtroEstado.addEventListener('change', filtrarTabla);

    // Funcionalidad del modal de suspensión
    const modalSuspender = new bootstrap.Modal(document.getElementById('modalSuspender'));
    const nombreUsuario = document.getElementById('nombreUsuario');
    const btnConfirmar = document.getElementById('btnConfirmarSuspension');
    const checkboxConfirmar = document.getElementById('confirmarSuspension');

    // Manejar click en "Suspender Usuario"
    document.querySelectorAll('.suspender-usuario').forEach(function(elemento) {
        elemento.addEventListener('click', function(e) {
            e.preventDefault();
            
            const logon = this.dataset.logon;
            const nombre = this.dataset.nombre;
            
            nombreUsuario.textContent = nombre + ' (' + logon + ')';
            btnConfirmar.href = '<?= base_url("usuario_admin/cambiar_estado/") ?>' + logon;
            
            // Reset del checkbox
            checkboxConfirmar.checked = false;
            btnConfirmar.classList.add('disabled');
            
            modalSuspender.show();
        });
    });

    // Habilitar/deshabilitar botón de confirmación
    checkboxConfirmar.addEventListener('change', function() {
        if (this.checked) {
            btnConfirmar.classList.remove('disabled');
        } else {
            btnConfirmar.classList.add('disabled');
        }
    });
});
</script>