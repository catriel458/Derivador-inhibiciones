<style>
    body {
        background-color: #f8f9fa;
        font-family: Arial, sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
    }
    
    .login-container {
        max-width: 400px;
        width: 100%;
        padding: 15px;
    }
    
    .card {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        text-align: center;
        padding: 1.5rem;
    }
    
    .card-header h4 {
        margin-bottom: 0;
    }
    
    .card-body {
        padding: 2rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        width: 100%;
        padding: 0.75rem;
    }
</style>
<div class="login-container">
    <div class="card">
        <div class="card-header">
            <h4>Derivador Inhibiciones</h4>
            <p class="text-muted mb-0">Ingreso del Personal</p>
        </div>
        <div class="card-body">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <?= form_open('auth/login') ?>
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-people"></i></span>
                        </div>
                        <input type="text" class="form-control" id="username" name="username" value="<?= set_value('username') ?>" required>
                    </div>
                    <?= form_error('username', '<small class="text-danger">', '</small>') ?>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        </div>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                </div>

                <div class="form-group">
                    <label for="sector">Sector</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-gear"></i></span>
                        </div>
                        
                        <select class="form-select" id="sector" name="sector" required>
                            <option selected disabled class="disabled">Seleccione un sector</option>
                            <?php foreach ($sectores as $sector): ?>
                                <option value="<?php echo $sector['id'] ?>">
                                    <?php echo $sector['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?= form_error('sector', '<small class="text-danger">', '</small>') ?>
                </div>
                
                <button type="submit" class="btn btn-primary">Ingresar</button>
            <?= form_close() ?>
        </div>
    </div>
</div>
