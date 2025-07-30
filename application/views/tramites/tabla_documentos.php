<!-- Tabla de Documentos -->
<div class="tramite-container">
    <div class="tramite-header">
        <h2>
            <?php if (isset($tramite_info['icon'])): ?>
                <i class="bi bi-<?= $tramite_info['icon'] ?>" style="color: var(--accent-color);"></i>
            <?php endif; ?>
            <?= isset($tramite_info['title']) ? $tramite_info['title'] : $title ?>
        </h2>
        <?php if (isset($tramite_info['description'])): ?>
            <p><?= $tramite_info['description'] ?></p>
        <?php endif; ?>
    </div>

    <!-- Contenedor de la tabla con scroll interno -->
    <div class="documentos-table-container">
        <!-- Filtros predeterminados y botón de acción -->
        <div class="table-header">
            <div class="filtros-container">
                <div class="filtros-buttons">
                    <button class="btn-filtro active" data-estado="todos">Todas</button>
                    <button class="btn-filtro" data-estado="calificar">Calificar</button>
                    <button class="btn-filtro" data-estado="volcar">Volcar</button>
                    <button class="btn-filtro" data-estado="verificar">Verificar</button>
                </div>
            </div>
            <div class="action-container">
                <button id="btnContinuar" class="btn-continuar" style="display: none;">
                    Trabajar seleccionados
                </button>
            </div>
        </div>

        <!-- Tabla scrolleable -->
        <div class="table-scroll-container">
            <table class="documentos-table">
                <thead>
                    <tr>
                        <th class="col-select">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th class="col-archivo">Nombre Archivo</th>
                        <th class="col-acto">Acto</th>
                        <th class="col-estado">Estado</th>
                        <th class="col-trabajado">Trabajado por</th>
                        <th class="col-asignado">Asignado por</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Documento 1 -->
                    <tr class="documento-row" data-estado="calificar">
                        <td class="col-select">
                            <input type="checkbox" class="form-check-input documento-checkbox" data-id="1" checked>
                        </td>
                        <td class="col-archivo">9842701012025</td>
                        <td class="col-acto">20</td>
                        <td class="col-estado">Calificado</td>
                        <td class="col-trabajado">LP2076</td>
                        <td class="col-asignado">admin</td>
                    </tr>
                    
                    <!-- Documento 2 -->
                    <tr class="documento-row" data-estado="volcar">
                        <td class="col-select">
                            <input type="checkbox" class="form-check-input documento-checkbox" data-id="2" checked>
                        </td>
                        <td class="col-archivo">9842701012025</td>
                        <td class="col-acto">57</td>
                        <td class="col-estado">Volcado</td>
                        <td class="col-trabajado">LP1859</td>
                        <td class="col-asignado">admin</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
/* Estilos específicos para la tabla de documentos */
.documentos-table-container {
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-top: 2rem;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 2rem 2rem 1rem 2rem;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.filtros-container h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
}

.filtros-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.btn-filtro {
    padding: 0.5rem 1rem;
    border: 2px solid #e9ecef;
    background: white;
    color: #6c757d;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-filtro:hover {
    border-color: var(--accent-color);
    color: var(--accent-color);
    transform: translateY(-2px);
}

.btn-filtro.active {
    background: var(--accent-color);
    border-color: var(--accent-color);
    color: white;
    box-shadow: 0 4px 15px rgba(0, 154, 174, 0.3);
}

.action-container {
    display: flex;
    align-items: center;
}

.btn-continuar {
    background: var(--accent-color);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

.btn-continuar:hover {
    background: var(--accent-light);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 154, 174, 0.3);
}

.table-scroll-container {
    max-height: 500px;
    overflow-y: auto;
    overflow-x: hidden;
}

/* Scrollbar personalizado */
.table-scroll-container::-webkit-scrollbar {
    width: 8px;
}

.table-scroll-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-scroll-container::-webkit-scrollbar-thumb {
    background: var(--accent-color);
    border-radius: 4px;
    opacity: 0.7;
}

.table-scroll-container::-webkit-scrollbar-thumb:hover {
    background: var(--accent-dark);
    opacity: 1;
}

.documentos-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}

.documentos-table thead {
    background: #f8f9fa;
    position: sticky;
    top: 0;
    z-index: 10;
}

.documentos-table th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
    white-space: nowrap;
}

.documentos-table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f1f1;
    vertical-align: middle;
}

/* Alternancia de colores en filas */
.documentos-table tbody tr:nth-child(even) {
    background: rgba(248, 249, 250, 0.5);
}

.documentos-table tbody tr:nth-child(odd) {
    background: white;
}

.documentos-table tbody tr:hover {
    background: rgba(0, 154, 174, 0.05);
    box-shadow: inset 0 0 0 1px rgba(0, 154, 174, 0.1);
}

/* Columnas específicas */
.col-select {
    width: 60px;
    text-align: center;
}

.col-archivo {
    min-width: 250px;
}

.col-acto {
    min-width: 180px;
}

.col-estado {
    width: 120px;
}

.col-trabajado,
.col-asignado {
    min-width: 150px;
}

.archivo-info {
    display: flex;
    align-items: center;
}

.archivo-info span {
    font-weight: 500;
    color: #2c3e50;
}

/* Badges de estado */
.badge {
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.estado-pendiente {
    background: rgba(255, 193, 7, 0.2);
    color: #856404;
    border: 1px solid rgba(255, 193, 7, 0.3);
}

.estado-proceso {
    background: rgba(0, 154, 174, 0.2);
    color: var(--accent-dark);
    border: 1px solid rgba(0, 154, 174, 0.3);
}

.estado-completado {
    background: rgba(40, 167, 69, 0.2);
    color: #155724;
    border: 1px solid rgba(40, 167, 69, 0.3);
}

/* Checkbox personalizado */
.form-check-input {
    width: 1.2rem;
    height: 1.2rem;
    border: 2px solid #dee2e6;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.form-check-input:checked {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
}

.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 154, 174, 0.25);
}

/* Responsive */
@media (max-width: 768px) {
    .table-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .filtros-buttons {
        justify-content: center;
    }
    
    .action-container {
        justify-content: center;
    }
    
    .documentos-table {
        font-size: 0.8rem;
    }
    
    .documentos-table th,
    .documentos-table td {
        padding: 0.75rem 0.5rem;
    }
    
    .col-archivo {
        min-width: 200px;
    }
    
    .col-acto {
        min-width: 150px;
    }
    
    .col-trabajado,
    .col-asignado {
        min-width: 120px;
    }
}

@media (max-width: 480px) {
    .documentos-table-container {
        margin: 1rem -1rem 0 -1rem;
        border-radius: 0;
    }
    
    .table-header {
        padding: 1rem;
    }
    
    .btn-filtro {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
    }
    
    .btn-continuar {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const documentoCheckboxes = document.querySelectorAll('.documento-checkbox');
    const btnContinuar = document.getElementById('btnContinuar');
    const filtroButtons = document.querySelectorAll('.btn-filtro');
    const documentoRows = document.querySelectorAll('.documento-row');

    // Función para actualizar la visibilidad del botón continuar
    function updateContinuarButton() {
        const checkedBoxes = document.querySelectorAll('.documento-checkbox:checked');
        if (checkedBoxes.length > 0) {
            btnContinuar.style.display = 'flex';
            btnContinuar.style.animation = 'fadeInUp 0.3s ease-out';
        } else {
            btnContinuar.style.display = 'none';
        }
    }

    // Función para actualizar el estado del checkbox "Seleccionar todo"
    function updateSelectAllCheckbox() {
        const visibleCheckboxes = Array.from(documentoCheckboxes).filter(checkbox => {
            const row = checkbox.closest('.documento-row');
            return row.style.display !== 'none';
        });
        
        const checkedVisibleBoxes = visibleCheckboxes.filter(checkbox => checkbox.checked);
        
        if (visibleCheckboxes.length === 0) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        } else if (checkedVisibleBoxes.length === visibleCheckboxes.length) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = true;
        } else if (checkedVisibleBoxes.length > 0) {
            selectAllCheckbox.indeterminate = true;
            selectAllCheckbox.checked = false;
        } else {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        }
    }

    // Event listener para el checkbox "Seleccionar todo"
    selectAllCheckbox.addEventListener('change', function() {
        const visibleCheckboxes = Array.from(documentoCheckboxes).filter(checkbox => {
            const row = checkbox.closest('.documento-row');
            return row.style.display !== 'none';
        });
        
        visibleCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        
        updateContinuarButton();
    });

    // Event listeners para checkboxes individuales
    documentoCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllCheckbox();
            updateContinuarButton();
        });
    });

    // Event listeners para filtros
    filtroButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remover clase active de todos los botones
            filtroButtons.forEach(btn => btn.classList.remove('active'));
            // Agregar clase active al botón clickeado
            this.classList.add('active');
            
            const estadoFiltro = this.getAttribute('data-estado');
            
            // Mostrar/ocultar filas según el filtro
            documentoRows.forEach(row => {
                const estadoRow = row.getAttribute('data-estado');
                
                if (estadoFiltro === 'todos' || estadoRow === estadoFiltro) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                    // Desmarcar checkbox si la fila se oculta
                    const checkbox = row.querySelector('.documento-checkbox');
                    if (checkbox) {
                        checkbox.checked = false;
                    }
                }
            });
            
            // Actualizar estados después del filtrado
            updateSelectAllCheckbox();
            updateContinuarButton();
        });
    });

    // Inicializar estados
    updateSelectAllCheckbox();
    updateContinuarButton();
});
</script>
