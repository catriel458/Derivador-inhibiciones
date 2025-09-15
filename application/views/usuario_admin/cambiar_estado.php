<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white text-center">
                    <h5>
                        <i class="bi bi-<?= $usuario->activo ? 'pause-circle' : 'play-circle' ?>"></i>
                        <?= $usuario->activo ? 'Suspender Usuario' : 'Habilitar Usuario Autorizado' ?>
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Información del usuario -->
                    <div class="bg-light p-3 rounded mb-4">
                        <div class="row mb-2">
                            <div class="col-sm-3"><strong>Logon:</strong></div>
                            <div class="col-sm-9"><?= $usuario->logon ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-3"><strong>Nombre:</strong></div>
                            <div class="col-sm-9"><?= $usuario->nombre ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-3"><strong>Apellido:</strong></div>
                            <div class="col-sm-9"><?= $usuario->apellido ?></div>
                        </div>
                        <div class="row">
                            <div class="col-sm-3"><strong>Estado Actual:</strong></div>
                            <div class="col-sm-9">
                                <?php if ($usuario->activo): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Suspendido</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?= form_open('', ['class' => 'needs-validation', 'novalidate' => '']) ?>
                        <div class="mb-3">
                            <label for="motivo" class="form-label">
                                <strong>Motivo <span class="text-danger">*</span></strong>
                            </label>
                            <textarea name="motivo" id="motivo" class="form-control" rows="4" 
                                      placeholder="Ingrese el motivo de la <?= $usuario->activo ? 'suspensión' : 'habilitación' ?>" 
                                      required></textarea>
                            <div class="invalid-feedback">
                                Por favor ingrese el motivo.
                            </div>
                        </div>

                        <input type="hidden" name="accion" value="<?= $usuario->activo ? 'suspender' : 'habilitar' ?>">

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <button type="submit" class="btn <?= $usuario->activo ? 'btn-warning' : 'btn-success' ?> btn-lg me-md-2">
                                <i class="bi bi-<?= $usuario->activo ? 'pause' : 'play' ?>"></i>
                                <?= $usuario->activo ? 'Suspender Usuario' : 'Habilitar Usuario' ?>
                            </button>
                            <a href="<?= base_url('usuario_admin') ?>" class="btn btn-secondary btn-lg">
                                <i class="bi bi-arrow-left"></i>
                                Cancelar
                            </a>
                        </div>

                        <small class="form-text text-muted mt-3 d-block text-center">
                            <span class="text-danger">*</span> Campos obligatorios
                        </small>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validación de formulario
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>